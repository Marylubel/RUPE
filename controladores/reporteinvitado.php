<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../modelos/reporteinvitado.php";
require_once __DIR__ . "/../modelos/personal.php";

use chillerlan\QRCode\QRCode; //para creacion de codigo QR 
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Dompdf\Dompdf; //para el uso de formato pdf
use Dompdf\Options;

class ReporteinvitadoControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Reporteinvitado();
    }
    private function sinCache()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
    }
    private function bloquearSiTieneSesion()
    {
        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            $destino = $esAdmin
                ? '/RUPE/index.php?c=perfiladministrador&a=Inicio'
                : '/RUPE/controladores/usuarios/reportesusu.php';

            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Sesión activa detectada',
                'mensaje' => 'Ya cuentas con una sesión iniciada en RUPE. Genera tus reportes desde tu panel de usuario.',
                'tipo'    => 'info'
            ];
            header("Location: {$destino}");
            exit();
        }
    }
    public function Inicio()
    {
        $this->bloquearSiTieneSesion();
        $this->sinCache();

        $listaEspecies = $this->modelo->obtenerEspecies();
        $listaSexos    = $this->modelo->obtenerSexos();
        $modelosPersonal = new Personal();
        $listaEstados = $modelosPersonal->obtenerEstados() ?? [];

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/inicio/reporteinvitado.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    public function procesarAjax()
    {
        //limpia cualquier salto de línea, espacio o error antes del servidor
        if (ob_get_length()) ob_clean();
        //Respuestas JSON 
        header('Content-Type: application/json; charset=utf-8');

        $action = $_GET['action'] ?? '';
        $modeloPersonal = new Personal();

        if ($action === 'getRazas') {
            $id_especie = filter_input(INPUT_GET, 'id_especie', FILTER_VALIDATE_INT);
            echo json_encode($this->modelo->obtenerRazasPorEspecie($id_especie), JSON_UNESCAPED_UNICODE);
        } elseif ($action === 'getMunicipios') {
            $estado_id = filter_input(INPUT_GET, 'estado_id', FILTER_VALIDATE_INT);
            echo json_encode($modeloPersonal->obtenerMunicipiosPorEstado($estado_id), JSON_UNESCAPED_UNICODE);
        } elseif ($action === 'getColoniasPorCP') {
            $cp = preg_replace('/[^0-9]/', '', $_GET['cp'] ?? '');
            echo json_encode($modeloPersonal->obtenerColoniasPorCP($cp), JSON_UNESCAPED_UNICODE);
        } elseif ($action === 'getColoniasPorMunicipio') {
            // En Personal se busca por nombre de alcaldía/municipio en texto
            $nombre_alcaldia = $_GET['alcaldia_nombre'] ?? $_GET['nombre_municipio'] ?? '';
            echo json_encode($modeloPersonal->obtenerColoniasPorAlcaldias($nombre_alcaldia), JSON_UNESCAPED_UNICODE);
        }
        exit();
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /RUPE/index.php?c=reporteinvitado&a=Inicio");
            exit();
        }

        // Bloquea si el usuario ya tiene sesión iniciada (son reportes excluyentes)
        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            $destino = $esAdmin ? '/RUPE/index.php?c=perfiladministrador&a=Inicio' : '/RUPE/controladores/usuarios/reportesusu.php';
            header("Location: {$destino}");
            exit();
        }

        $urlFormulario = "/RUPE/index.php?c=reporteinvitado&a=Inicio";

        // Validar si el archivo supera el límite del servidor (2MB)
        if (empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Archivo demasiado grande',
                'mensaje' => 'La fotografía supera el límite permitido de 2MB.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        //Datos de contacto del invitado (ciudadano)
        $nombre_invitado   = mb_convert_case(trim($_POST['nombre_invitado'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $telefono_invitado = preg_replace('/[^0-9]/', '', $_POST['telefono_invitado'] ?? '');

        // 2. Datos físicos de la mascota
                // 2. Datos físicos de la mascota
        $nombre       = mb_convert_case(trim($_POST['nombre'] ?? $_POST['nombre_mascota'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $id_catalogos = filter_input(INPUT_POST, 'id_catalogos', FILTER_VALIDATE_INT)
            ?: filter_input(INPUT_POST, 'id_raza', FILTER_VALIDATE_INT);
        $id_sexos     = filter_input(INPUT_POST, 'id_sexos', FILTER_VALIDATE_INT);

        // Edad y peso_aprox OPCIONALES
        $edadRaw = trim($_POST['edad'] ?? '');
        $edad    = null;
        if ($edadRaw !== '') {
            $edadVal = filter_var($edadRaw, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 30]
            ]);
            if ($edadVal === false) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Edad no válida',
                    'mensaje' => 'Si ingresas la edad, debe ser un número entero entre 0 y 30 años.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }
            $edad = $edadVal;
        }

        $pesoRaw    = trim($_POST['peso_aprox'] ?? '');
        $peso_aprox = null;
        if ($pesoRaw !== '') {
            $pesoVal = filter_var($pesoRaw, FILTER_VALIDATE_FLOAT);
            if ($pesoVal === false || $pesoVal <= 0 || $pesoVal > 150) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Peso no válido',
                    'mensaje' => 'Si ingresas el peso aproximado, debe ser un valor válido mayor a 0 y menor a 150 kg.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }
            $peso_aprox = round((float)$pesoVal, 2);
        }

        $color           = trim($_POST['color'] ?? '');
        $tamano          = trim($_POST['tamano'] ?? '');
        $sena_particular = trim($_POST['sena_particular'] ?? '');

        $coloresPermitidos = [
            'negro',
            'blanco',
            'café / chocolate',
            'miel / dorado / beige',
            'gris / plata',
            'rojizo / canela',
            'negro con blanco',
            'café con blanco',
            'miel con blanco',
            'negro con café (fuego)',
            'atigrado',
            'tricolor',
            'manchado / pinto'
        ];
        $tamanosPermitidos = ['grande', 'mediano', 'pequeño'];

        // Validar datos obligatorios de mascota (sin exigir edad ni peso_aprox)
        if (
            $nombre === '' || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre) ||
            !$id_catalogos || !$id_sexos ||
            !in_array($color, $coloresPermitidos, true) ||
            !in_array($tamano, $tamanosPermitidos, true)
        ) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Datos inválidos o incompletos',
                'mensaje' => 'Verifica que todos los datos obligatorios de la mascota estén completos y sean válidos.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }


        // 3. Datos del lugar y fecha del extravío
        //$codigo_postal  = preg_replace('/[^0-9]/', '', $_POST['codigo_postal'] ?? '');
        $codigo_postal = trim($_POST['codigo_postal'] ?? '');
        $estado_id      = filter_input(INPUT_POST, 'estado_id', FILTER_VALIDATE_INT);
        $municipio_id   = filter_input(INPUT_POST, 'municipio_id', FILTER_VALIDATE_INT);
        $colonia_nombre = trim($_POST['colonia_nombre'] ?? '');
        $calle          = mb_convert_case(trim($_POST['calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $entre_calle    = mb_convert_case(trim($_POST['entre_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $y_calle        = mb_convert_case(trim($_POST['y_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $fecha          = trim($_POST['fecha'] ?? '');
        $hora           = trim($_POST['hora'] ?? '');
        $comentarios    = trim($_POST['comentarios'] ?? '');

        if ($comentarios !== '') {
            $comentarios = mb_strtolower($comentarios, 'UTF-8');
            $comentarios = preg_replace_callback(
                '/(^\s*|[.!?]\s+)([a-záéíóúñü])/u',
                fn($m) => $m[1] . mb_strtoupper($m[2], 'UTF-8'),
                $comentarios
            );
        }
       
       //Convertir señas particulares a formato de oración
       if ($sena_particular !== '') {
        $sena_particular = mb_strtolower($sena_particular, 'UTF-8');
        $sena_particular = preg_replace_callback(
            '/(^\s*|[.!?]\s*)([a-záéíóúñü])/u',
            fn($m) => $m[1] . mb_strtoupper($m[2], 'UTF-8'),
            $sena_particular
        );
       }

        // Validar señas particulares (mínimo 2 palabras con vocales, máx. 250 caracteres)
        preg_match_all('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/u', $sena_particular, $coincidenciasSenas);
        $palabrasSenas = array_filter($coincidenciasSenas[0] ?? [], fn($p) => preg_match('/[aeiouáéíóúü]/iu', $p));

        if (
            $sena_particular === '' || mb_strlen($sena_particular, 'UTF-8') > 250 ||
            !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()\-]+$/u', $sena_particular) ||
            preg_match('/[.,;:()-]{2,}/', $sena_particular) ||
            preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $sena_particular) ||
            preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/u', $sena_particular) ||
            count($palabrasSenas) < 2
        ) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Señas particulares no válidas',
                'mensaje' => 'Describe las señas particulares con palabras reales (sin símbolos especiales ni repeticiones).',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Validar ubicación SEPOMEX
        $modeloPersonal = new Personal();
        if (!preg_match('/^\d{5}$/', $codigo_postal) || !$estado_id || !$municipio_id || $colonia_nombre === '') {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Ubicación incompleta',
                'mensaje' => 'Ingresa un Código Postal válido y selecciona Estado, Municipio y Colonia.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        $id_codigo  = $modeloPersonal->obtenerIdCodigoPorCP($codigo_postal);
        $id_colonia = $modeloPersonal->obtenerColoniaPorNombre($colonia_nombre, $id_codigo);
        if (!$id_codigo || !$id_colonia) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Ubicación no válida',
                'mensaje' => 'Selecciona una colonia válida correspondiente al Código Postal ingresado.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Validar fecha y hora
        $dtFecha     = DateTime::createFromFormat('Y-m-d', $fecha);
        $fechaValida = $dtFecha && $dtFecha->format('Y-m-d') === $fecha;
        if (!$fechaValida || $fecha < '2026-01-01' || $fecha > date('Y-m-d')) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Fecha inválida',
                'mensaje' => 'La fecha del extravío debe estar entre el 01/01/2026 y el día de hoy.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora) || ($fecha === date('Y-m-d') && $hora > date('H:i'))) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Hora inválida',
                'mensaje' => 'Indique una hora válida (no futura si el extravío ocurrió hoy).',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Validar calles y comentarios
        $validarTextoCalle = function ($txt) {
            return preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.]+$/u', $txt)
                && !preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{3,}/iu', $txt)
                && !preg_match('/\.{2,}/', $txt)
                && !preg_match('/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/u', $txt);
        };

        $comentariosValidos = true;
        if ($comentarios !== '') {
            preg_match_all('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/u', $comentarios, $coincidenciasCom);
            $palabrasCom = array_filter($coincidenciasCom[0] ?? [], fn($p) => preg_match('/[aeiouáéíóúü]/iu', $p));
            $comentariosValidos = !(
                mb_strlen($comentarios, 'UTF-8') < 8 || mb_strlen($comentarios, 'UTF-8') > 300 ||
                !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/su', $comentarios) ||
                preg_match('/[.,;:()-]{2,}/', $comentarios) ||
                preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $comentarios) ||
                preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/u', $comentarios) ||
                preg_match('/^[\d\s.,;:()-]+$/', $comentarios) ||
                preg_match('/\d{5,}/', $comentarios) ||
                count($palabrasCom) < 2
            );
        }

        if (
            $calle === '' || !$validarTextoCalle($calle) ||
            ($entre_calle !== '' && !$validarTextoCalle($entre_calle)) ||
            ($y_calle !== '' && !$validarTextoCalle($y_calle)) ||
            !$comentariosValidos
        ) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Datos de ubicación no válidos',
                'mensaje' => 'Verifica las calles y los comentarios (sin símbolos especiales ni repeticiones).',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Validar datos de contacto del responsable sin cuenta
        $palabrasNombre = array_filter(explode(' ', $nombre_invitado));
        if (
            count($palabrasNombre) < 2 || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre_invitado) ||
            preg_match('/([a-zA-ZáéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $nombre_invitado) ||
            strlen($telefono_invitado) !== 10 ||
            preg_match('/^(\d)\1{9}$/', $telefono_invitado)
        ) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Datos de contacto no válidos',
                'mensaje' => 'Ingresa tu nombre completo (nombre y apellido) y un teléfono real de 10 dígitos.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Validar y subir fotografía obligatoria (JPG o PNG, máx. 2MB)
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Fotografía requerida',
                'mensaje' => 'La fotografía de la mascota es obligatoria (JPG o PNG, máx. 2MB).',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Fotografía inválida',
                'mensaje' => 'La fotografía supera el límite permitido de 2MB o no se pudo procesar.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        $rutaTemporal = $_FILES['foto']['tmp_name'];
        $tipoReal     = '';
        if (function_exists('finfo_open')) {
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $tipoReal = finfo_file($finfo, $rutaTemporal);
            finfo_close($finfo);
        } else {
            $infoImg  = @getimagesize($rutaTemporal);
            $tipoReal = $infoImg['mime'] ?? '';
        }

        $tiposPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!array_key_exists($tipoReal, $tiposPermitidos)) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Formato no permitido',
                'mensaje' => 'Solo se aceptan fotografías en formato JPG o PNG.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        $prefijoWeb        = (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/RUPE/') !== false) ? '/RUPE' : '';
        $nombreFoto        = "invitado_" . time() . "_" . uniqid() . "." . $tiposPermitidos[$tipoReal];
        $directorioUploads = __DIR__ . "/../uploads/reportes/";
        if (!is_dir($directorioUploads)) {
            mkdir($directorioUploads, 0755, true);
        }

        $rutaWebFoto = "{$prefijoWeb}/assets/fotos/Mascota.jpg";
        if (move_uploaded_file($rutaTemporal, $directorioUploads . $nombreFoto)) {
            $rutaWebFoto = "{$prefijoWeb}/uploads/reportes/" . $nombreFoto;
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al subir fotografía',
                'mensaje' => 'No se pudo guardar la fotografía seleccionada.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }

        // Guardar Mascota (id_usuario = NULL) + Reporte en transacción
                $datosMascota = [
            'nombre'          => $nombre,
            'id_catalogos'    => $id_catalogos,
            'id_sexos'        => $id_sexos,
            'edad'            => $edad,
            'color'           => $color,
            'tamano'          => $tamano,
            'peso_aprox'      => $peso_aprox,
            'sena_particular' => $sena_particular,
            'foto'            => $rutaWebFoto
        ];


        $datosReporte = [
            'id_colonia'        => $id_colonia,
            'nombre_invitado'   => $nombre_invitado,
            'telefono_invitado' => $telefono_invitado,
            'calle'             => $calle,
            'entre_calle'       => $entre_calle,
            'y_calle'           => $y_calle,
            'fecha'             => $fecha,
            'hora'              => $hora,
            'comentarios'       => $comentarios
        ];

        $id_reporte = $this->modelo->registrarReporteCompletoInvitado($datosMascota, $datosReporte);

        if ($id_reporte) {
            $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $urlQR     = "{$protocolo}://{$host}{$prefijoWeb}/index.php?c=localizacion&a=Inicio&folio={$id_reporte}";

            $dirQR = __DIR__ . "/../uploads/qr/";
            if (!is_dir($dirQR)) {
                mkdir($dirQR, 0755, true);
            }
            $nombreArchivoQR = "qr_reporte_" . $id_reporte . ".png";
            $rutaFisicaQR    = $dirQR . $nombreArchivoQR;
            $rutaWebQR       = "{$prefijoWeb}/uploads/qr/" . $nombreArchivoQR;

            $opcionesQR = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'eccLevel'        => EccLevel::H,
                'scale'           => 6,
                'imageBase64'     => false,
            ]);
            (new QRCode($opcionesQR))->render($urlQR, $rutaFisicaQR);

            $this->modelo->actualizarCodigoQR($id_reporte, $rutaWebQR);

            $_SESSION['aviso_modal'] = [
                'titulo'  => '¡Reporte generado con éxito!',
                'mensaje' => 'Se ha registrado el reporte de extravío con folio #' . $id_reporte . ' y su código QR.',
                'tipo'    => 'success'
            ];

            header("Location: {$prefijoWeb}/index.php?c=reporteinvitado&a=cartel&folio=" . $id_reporte);
            exit();
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al registrar',
                'mensaje' => 'No se pudo generar el reporte de extravío. Intenta nuevamente.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
            exit();
        }
    }
    // Mostrar el Cartel generado con Folio y Código QR para el invitado
    public function cartel()
    {
        $this->sinCache();

        $folio   = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        // Bloquea si no existe o si ya fue recuperada la mascota
        $esRecuperado = (($reporte['estado_reporte'] ?? '') === 'recuperado') || ((int)($reporte['estatus'] ?? 1) === 0);
        if (!$reporte || $esRecuperado) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Ficha no disponible',
                'mensaje' => 'El reporte solicitado no existe o la mascota ya fue marcada como recuperada.',
                'tipo'    => 'info'
            ];
            header("Location: /RUPE/index.php");
            exit();
        }

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/inicio/cartelinvitado.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }
    // Descarga directa del Cartel en PDF (1 hoja tamaño carta)
    public function pdf()
    {
        $this->sinCache();

        $folio   = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        $esRecuperado = (($reporte['estado_reporte'] ?? '') === 'recuperado') || ((int)($reporte['estatus'] ?? 1) === 0);
        if (!$reporte || $esRecuperado) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Ficha no disponible',
                'mensaje' => 'El reporte solicitado no existe o la mascota ya fue marcada como recuperada.',
                'tipo'    => 'info'
            ];
            header("Location: /RUPE/index.php");
            exit();
        }

        $folioFormateado = "RUPE-" . str_pad($reporte['id_reporte'], 4, '0', STR_PAD_LEFT);

        // Convertir foto de mascota a Base64 para Dompdf
        $rutaWebFoto    = !empty($reporte['foto']) ? $reporte['foto'] : (!empty($reporte['foto_mascota']) ? $reporte['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
        $rutaRelFoto    = ltrim(str_replace('/RUPE/', '/', $rutaWebFoto), '/');
        $rutaFisicaFoto = __DIR__ . "/../" . $rutaRelFoto;
        $srcFotoBase64  = '';
        if (file_exists($rutaFisicaFoto)) {
            $ext           = pathinfo($rutaFisicaFoto, PATHINFO_EXTENSION);
            $dataFoto      = base64_encode(file_get_contents($rutaFisicaFoto));
            $srcFotoBase64 = "data:image/{$ext};base64,{$dataFoto}";
        }

        // Obtener el Código QR en Base64
        $protocolo    = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host         = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $urlQR        = "{$protocolo}://{$host}/RUPE/index.php?c=localizacion&a=Inicio&folio={$reporte['id_reporte']}";
        $rutaRelQR    = !empty($reporte['codigo_qr']) ? ltrim(str_replace('/RUPE/', '/', $reporte['codigo_qr']), '/') : '';
        $rutaFisicaQR = $rutaRelQR !== '' ? (__DIR__ . "/../" . $rutaRelQR) : '';

        if ($rutaFisicaQR !== '' && str_ends_with($rutaFisicaQR, '.png') && file_exists($rutaFisicaQR)) {
            $dataQR      = base64_encode(file_get_contents($rutaFisicaQR));
            $srcQrBase64 = "data:image/png;base64,{$dataQR}";
        } else {
            $srcQrBase64 = (new QRCode())->render($urlQR);
        }

        $nombreMascota     = htmlspecialchars($reporte['nombre_mascota'] ?: 'Sin Nombre');
        $especieRaza       = htmlspecialchars(($reporte['nom_especie'] ?? '') . ' - ' . ($reporte['nom_raza'] ?? 'No especificada'));
        $sexoEdad          = htmlspecialchars(($reporte['sexos'] ?? '-') . ' • ' . (!empty($reporte['edad']) ? $reporte['edad'] . ' años' : '-'));
        $color             = htmlspecialchars($reporte['color'] ?? 'No especificado');
        $tamano            = htmlspecialchars($reporte['tamano'] ?? 'No especificado');
        $senas             = htmlspecialchars($reporte['sena_particular'] ?? 'Sin señas registradas');
        $fechaHora         = date('d/m/Y', strtotime($reporte['fecha'])) . ' a las ' . substr($reporte['hora'], 0, 5) . ' hrs.';
        $lugar             = htmlspecialchars(trim(($reporte['calle'] ?? '') . ' ' . (!empty($reporte['entre_calle']) ? '(Entre ' . $reporte['entre_calle'] . ' y ' . $reporte['y_calle'] . ')' : '')) . ', Col. ' . ($reporte['nombre_colonia'] ?? '') . ', ' . ($reporte['nombre_municipio'] ?? '') . ', ' . ($reporte['nombre_estado'] ?? ''));
        $comentarios       = htmlspecialchars($reporte['comentarios'] ?? '');
        $bloqueComentarios = !empty($comentarios) ? "<div style='margin-top:4px;'><strong>Detalles adicionales:</strong> {$comentarios}</div>" : "";

        $html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: letter portrait; margin: 0.35in; }
        body { font-family: Helvetica, Arial, sans-serif; margin: 0; padding: 0; color: #212529; }
        .cartel { border: 4px solid #dc3545; border-radius: 10px; padding: 18px; }
        .header { background-color: #dc3545; color: #ffffff; text-align: center; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .header h1 { font-size: 38px; margin: 0; letter-spacing: 3px; }
        .header p { font-size: 15px; margin: 4px 0 0 0; font-weight: bold; }
        table.principal { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        td.col-foto { width: 48%; vertical-align: top; text-align: center; padding-right: 14px; }
        td.col-datos { width: 52%; vertical-align: top; }
        .foto-mascota { max-width: 100%; max-height: 280px; width: auto; height: auto; border: 2px solid #212529; border-radius: 6px; }
        .nombre-mascota { font-size: 28px; color: #dc3545; text-transform: uppercase; border-bottom: 2px solid #dee2e6; padding-bottom: 6px; margin: 0 0 10px 0; }
        .dato-item { font-size: 14px; margin-bottom: 7px; line-height: 1.35; }
        .caja-senas { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 8px; font-size: 13px; margin-top: 8px; }
        .caja-extravio { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 12px; margin-bottom: 14px; font-size: 13.5px; line-height: 1.4; }
        .caja-extravio h3 { margin: 0 0 6px 0; font-size: 15px; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; }
        table.footer-qr { width: 100%; border-top: 1px solid #dee2e6; padding-top: 10px; border-collapse: collapse; }
        td.col-texto-qr { width: 72%; vertical-align: middle; padding-right: 10px; }
        td.col-img-qr { width: 28%; vertical-align: middle; text-align: center; }
        .qr-box { border: 1px solid #dee2e6; padding: 5px; display: inline-block; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="cartel">
        <div class="header">
            <h1>¡SE BUSCA!</h1>
            <p>MASCOTA EXTRAVIADA • FOLIO: {$folioFormateado}</p>
        </div>

        <table class="principal">
            <tr>
                <td class="col-foto">
                    <img src="{$srcFotoBase64}" class="foto-mascota">
                </td>
                <td class="col-datos">
                    <h2 class="nombre-mascota">{$nombreMascota}</h2>
                    <div class="dato-item"><strong>Especie / Raza:</strong><br>{$especieRaza}</div>
                    <div class="dato-item"><strong>Sexo / Edad:</strong> {$sexoEdad}</div>
                    <div class="dato-item"><strong>Color:</strong> {$color}</div>
                    <div class="dato-item"><strong>Tamaño:</strong> {$tamano}</div>
                    <div class="caja-senas"><strong>Señas particulares:</strong><br>{$senas}</div>
                </td>
            </tr>
        </table>

        <div class="caja-extravio">
            <h3>Visto por última vez:</h3>
            <div><strong>Fecha y Hora:</strong> {$fechaHora}</div>
            <div style="margin-top:4px;"><strong>Lugar:</strong> {$lugar}</div>
            {$bloqueComentarios}
        </div>

        <table class="footer-qr">
            <tr>
                <td class="col-texto-qr">
                    <div style="font-size: 16px; font-weight: bold; color: #dc3545; margin-bottom: 4px;">¿Lo has visto o lo tienes resguardado?</div>
                    <div style="font-size: 12.5px; color: #495057; line-height: 1.35;">
                        Escanea el código QR con la cámara de tu celular para ingresar al sistema RUPE, registrar la ubicación donde lo viste y dejar tu teléfono de contacto de forma segura.
                    </div>
                    <div style="font-size: 11.5px; color: #6c757d; margin-top: 6px;">Sistema RUPE • Folio de seguimiento: <strong>{$folioFormateado}</strong></div>
                </td>
                <td class="col-img-qr">
                    <div class="qr-box">
                        <img src="{$srcQrBase64}" style="width: 115px; height: 115px;">
                    </div>
                    <div style="font-size: 10px; font-weight: bold; margin-top: 3px;">ESCANEA AQUÍ</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
HTML;

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('letter', 'portrait');
        $dompdf->render();

        $nombreArchivo = "Cartel_{$folioFormateado}_" . preg_replace("/[^a-zA-Z0-9]/", "", $reporte['nombre_mascota'] ?? 'Mascota') . ".pdf";
        $dompdf->stream($nombreArchivo, ["Attachment" => true]);
        exit();
    }
}

// Ejecución directa cuando se llama al archivo sin pasar por index.php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $ctrl = new ReporteinvitadoControlador();

    if (isset($_GET['action'])) {
        $ctrl->procesarAjax();
    } elseif (isset($_GET['a']) && $_GET['a'] === 'cartel') {
        $ctrl->cartel();
    } elseif (isset($_GET['a']) && $_GET['a'] === 'pdf') {
        $ctrl->pdf();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ctrl->guardar();
    } else {
        $ctrl->Inicio();
    }
}
