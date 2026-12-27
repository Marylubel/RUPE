<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/../../modelos/usuarios/reportesusu.php";
require_once __DIR__ . "/../../modelos/personal.php";

use chillerlan\QRCode\QRCode; //para creacion de codigo QR 
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Dompdf\Dompdf; //para el uso de formato pdf
use Dompdf\Options;

class ReporteusuControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Reporteusu();
    }
        private function sinCache()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
    }

    public function Inicio()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $this->sinCache();        

        $misMascotas  = $this->modelo->obtenerMascotasUsuario($_SESSION['id_usuario']);        
        $modelosPersonal = new Personal();
        $listaEstados = $modelosPersonal->obtenerEstados() ?? [];

        // Si hay un id, se carga el reporte y sus listas geográficas para editar
        $reporte         = null;
        $listaMunicipios = [];
        $listaColonias   = [];

        if (!empty($_GET['id'])) {
            $id_rep = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id_rep) {
                $reporte = $this->modelo->obtenerDetalleReporte($id_rep);

                $estatusRep = (int)($reporte['estatus_reporte'] ?? $reporte['estatus'] ?? 1);
                $estadoRep = $reporte['estado_actual_reporte'] ?? $reporte['estado_reporte'] ?? 'activo';
                $idDuenoRep = (int)($reporte['id_usuario_reporte'] ?? $reporte['id_usuario'] ?? 0);

                //Bloquear acceso si no existe, no es del usuario o ya fue recuperado/eliminado el reporte
                $recuperado = ($estatusRep !== 1) || ($estadoRep === 'recuperado');
                $noSuReporte = ($idDuenoRep !== (int)$_SESSION['id_usuario']);

                if (!$reporte || $noSuReporte || $recuperado) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Edición no disponible',
                        'mensaje' => 'Este reporte ya fue cerrado como recuperado o no está disponible para edición.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
                    exit();
                }
                if (!empty($reporte['id_estado'])) {
                    $listaMunicipios = $modelosPersonal->obtenerMunicipiosPorEstado($reporte['id_estado']) ?? [];
                }
                if (!empty($reporte['nombre_municipio'])) {
                    $listaColonias = $modelosPersonal->obtenerColoniasPorAlcaldias($reporte['nombre_municipio']) ?? [];
                }
            }
        }

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/reportextravio.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    public function procesarAjax()
    {
        //limpia cualquier salto de línea, espacio o error antes del servidor
        if (ob_get_length()) ob_clean();
        //Respuestas JSON 
        header('Content-Type: application/json; charset=utf-8');

        //validar sesión activa
        if (!isset($_SESSION['id_usuario'])) {
            echo json_encode([]);
            exit;
        }

        $action = $_GET['action'] ?? '';
        $modeloPersonal = new Personal();

        if ($action === 'getMunicipios') {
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
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_usuario  = $_SESSION['id_usuario'] ?? null;
            if (!$id_usuario) {
                header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
                exit();
            }

            $id_reporte_edit = filter_input(INPUT_POST, 'id_reporte', FILTER_VALIDATE_INT);
            $urlRetorno = $id_reporte_edit
                ? "/RUPE/controladores/usuarios/reportesusu.php?id={$id_reporte_edit}"
                : "/RUPE/controladores/usuarios/reportesusu.php";

            //Validar subida de archivo y bloquea archivo que exceda 2MB
            if (empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Archivo demasiado grande',
                    'mensaje' => 'La fotografía supera el límite permitido de 2MB',
                    'tipo' => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            $modeloPersonal = new Personal();
            $codigo_postal = trim($_POST['codigo_postal'] ?? '');
            $estado_id = filter_input(INPUT_POST, 'estado_id', FILTER_VALIDATE_INT);
            $municipio_id = filter_input(INPUT_POST, 'municipio_id', FILTER_VALIDATE_INT);
            $colonia_nombre = trim($_POST['colonia_nombre'] ?? '');

            //Validar que se haya seleccionado cp, estado, municipio y colonia
            if (!preg_match('/^\d{5}$/', $codigo_postal) || !$estado_id || !$municipio_id || $colonia_nombre === '') {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Ubicación incompleta',
                    'mensaje' => 'ingresar Código Postal válido y seleccionar Estado, Municipio y Colonia.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }

            $id_codigo = $modeloPersonal->obtenerIdCodigoPorCP($codigo_postal);
            $id_colonia = $modeloPersonal->obtenerColoniaPorNombre($colonia_nombre, $id_codigo);

            //Validar que la colonia corresponda al codigo postal
            if (!$id_codigo || !$id_colonia) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Ubicación no válida',
                    'mensaje' => 'Selecciona una colonia válida correspondiente al Código Postal ingresado.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }

            $id_mascota  = filter_input(INPUT_POST, 'id_mascota', FILTER_VALIDATE_INT);
            $calle       = mb_convert_case(trim($_POST['calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $entre_calle = mb_convert_case(trim($_POST['entre_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $y_calle     = mb_convert_case(trim($_POST['y_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $fecha       = trim($_POST['fecha'] ?? '');
            $hora        = trim($_POST['hora'] ?? '');
            $comentarios = trim($_POST['comentarios'] ?? '');

            //Cambiar comentarios a tipo oración
            if ($comentarios !== '') {
                $comentarios = mb_strtolower($comentarios, 'UTF-8');
                $comentarios = preg_replace_callback(
                    '/(^\s*|[.!?]\s+)([a-záéíóúñü])/u',
                    fn($m) => $m[1] . mb_strtoupper($m[2], 'UTF-8'),
                    $comentarios
                );
            }

            //validar campos obligatorios y formato de fecha/hora
            if (!$id_mascota || !$id_colonia || $calle === '' || $fecha === '' || $hora === '') {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Datos incompletos',
                    'mensaje' => 'Verifica que todos los campos esten llenos antes de guardar',
                    'tipo' => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            //Validar fecha
            $dtFecha = DateTime::createFromFormat('Y-m-d', $fecha);
            $fechaValida = $dtFecha && $dtFecha->format('Y-m-d') === $fecha;

            //se indica a partir de que fecha serán validos los reportes, inicia el 01 de enero del 2026 hasta la fecha
            if (!$fechaValida || $fecha < '2026-01-01' || $fecha > date('Y-m-d')) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Fecha inválida',
                    'mensaje' => 'La fecha del extravío debe estar entre el 01/01/2026 y el día de hoy',
                    'tipo' => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            //Validar hora
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Hora inválida',
                    'mensaje' => 'Indique una hora válida en formato HH:MM.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }

            if ($fecha === date('Y-m-d') && $hora > date('H:i')) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Hora futura no permitida',
                    'mensaje' => 'Si el extravío ocurrió hoy, la hora no puede ser mayor a la hora actual.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            //Validar calles y comentarios contra símbolos especiales, repeticiones y texto sin sentido
            $validarTextoCalle = function ($txt) {
                return preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.]+$/u', $txt)
                    && !preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $txt)
                    && !preg_match('/\.{2,}/', $txt)
                    && !preg_match('/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/u', $txt);
            };
            $comentariosValidos = true;
            if ($comentarios !== '') {
                preg_match_all('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/u', $comentarios, $coincidencias);
                $palabrasValidas = array_filter($coincidencias[0] ?? [], function ($p) {
                    return preg_match('/[aeiouáéíóúü]/iu', $p);
                });

                $comentariosValidos = !(
                    mb_strlen($comentarios, 'UTF-8') < 8 || mb_strlen($comentarios, 'UTF-8') > 300 ||
                    !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/su', $comentarios) ||
                    preg_match('/[.,;:()-]{2,}/', $comentarios) ||
                    preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $comentarios) ||
                    preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/u', $comentarios) ||
                    preg_match('/^[\d\s.,;:()-]+$/', $comentarios) ||
                    preg_match('/\d{5,}/', $comentarios) ||
                    count($palabrasValidas) < 2
                );
            }

            if (
                !$validarTextoCalle($calle) ||
                ($entre_calle !== '' && !$validarTextoCalle($entre_calle)) ||
                ($y_calle !== '' && !$validarTextoCalle($y_calle)) ||
                !$comentariosValidos
            ) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Datos no válidos',
                    'mensaje' => 'Verifica las calles y los comentarios (sin símbolos especiales, repeticiones ni palabras juntas).',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }

            //Foto opcional específica del momento del extravío 
            $rutaFotoReporte = null;
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 2 * 1024 * 1024) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Fotografía inválida',
                        'mensaje' => 'La fotografía supera el límite de 2MB o no se pudo procesar.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $finfo    = finfo_open(FILEINFO_MIME_TYPE);
                $tipoReal = finfo_file($finfo, $_FILES['foto']['tmp_name']);
                finfo_close($finfo);

                $tiposPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
                if (!array_key_exists($tipoReal, $tiposPermitidos)) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Formato no permitido',
                        'mensaje' => 'Solo se aceptan fotografías en formato JPG o PNG.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $nombreFoto = "extravio_" . time() . "_" . uniqid() . "." . $tiposPermitidos[$tipoReal];
                $directorio = $_SERVER['DOCUMENT_ROOT'] . "/RUPE/uploads/reportes/";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $directorio . $nombreFoto)) {
                    $rutaFotoReporte = "/RUPE/uploads/reportes/" . $nombreFoto;
                }
            }

            //Actualizar o Registrar Reporte
            if ($id_reporte_edit) {
                //evitar se envie un formulario alterado contra un reporte ya recuperado
                $reporteActual = $this->modelo->obtenerDetalleReporte($id_reporte_edit);
                $esRecuperado = (($reporteActual['estado_reporte'] ?? '') === 'recuperado') || ((int)($reporteActual['estatus'] ?? 1) === 0);

                if (!$reporteActual || (int)$reporteActual['id_usuario'] !== (int)$id_usuario || $esRecuperado) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Acción no permitida',
                        'mensaje' => 'No es posible modificar un reporte cerrado o recuperado.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
                    exit();
                }
                $ok = $this->modelo->modificarReporteExtravio(
                    $id_reporte_edit,
                    $id_usuario,
                    $id_mascota,
                    $id_colonia,
                    $calle,
                    $entre_calle,
                    $y_calle,
                    $rutaFotoReporte,
                    $fecha,
                    $hora,
                    $comentarios
                );
                if ($ok) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Reporte actualizado',
                        'mensaje' => 'Los datos del reporte de extravío se actualizaron correctamente.',
                        'tipo'    => 'success'
                    ];
                    header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
                    exit();
                } else {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Error al actualizar',
                        'mensaje' => 'No se pudieron guardar los cambios del reporte',
                        'tipo'    => 'danger'
                    ];
                    header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
                    exit();
                }
            }
            //Evita duplicar reportes activos para la misma mascota                 
            if ($this->modelo->reporteActivo($id_mascota, $id_usuario)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Reporte ya activo',
                    'mensaje' => 'Esta mascota ya cuenta con un reporte de extravío activo. Puedes consultarlo o editarlo en "Mis Reportes".',
                    'tipo'    => 'warning'
                ];
                header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
                exit();
            }
            // Registrar y obtener el id_reporte generado (Folio único)
            $id_reporte = $this->modelo->registrarReporteExtravio(
                $id_usuario,
                $id_mascota,
                $id_colonia,
                $calle,
                $entre_calle,
                $y_calle,
                $rutaFotoReporte,
                $fecha,
                $hora,
                $comentarios
            );

            if ($id_reporte) {
                $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                $host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $urlQR     = "{$protocolo}://{$host}/RUPE/index.php?c=localizacion&a=Inicio&folio={$id_reporte}";

                $dirQR = $_SERVER['DOCUMENT_ROOT'] . "/RUPE/uploads/qr/";
                if (!is_dir($dirQR)) {
                    mkdir($dirQR, 0777, true);
                }
                $nombreArchivoQR = "qr_reporte_" . $id_reporte . ".png";
                $rutaFisicaQR    = $dirQR . $nombreArchivoQR;
                $rutaWebQR       = "/RUPE/uploads/qr/" . $nombreArchivoQR;

                // Constante compatible con chillerlan/php-qrcode v5
                $opcionesQR = new QROptions([
                    'outputInterface'  => QRGdImagePNG::class,
                    'eccLevel'    => EccLevel::H,
                    'scale'       => 6,
                    'imageBase64' => false,
                ]);
                (new QRCode($opcionesQR))->render($urlQR, $rutaFisicaQR);

                // Guarda la ruta de la imagen QR en la base de datos
                $this->modelo->actualizarCodigoQR($id_reporte, $rutaWebQR);

                //Mensaje de confirmación en sesión
                $_SESSION['aviso_modal'] = [
                    'titulo'  => '¡Reporte generado con éxito!',
                    'mensaje' => 'Se ha registrado el reporte de extravío con folio #' . $id_reporte . ' y su código QR.',
                    'tipo'    => 'success'
                ];


                // Redirigir al cartel PDF con la carpeta /usuarios/ y &folio= corregidos
                header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=cartel&folio=" . $id_reporte);
                exit();
            } else {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al registrar',
                    'mensaje' => 'No se pudo generar el reporte de extravío. Intenta nuevamente.',
                    'tipo'    => 'danger'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
        }
    }

    // Vista que genera el Folio, el Código QR y descarga el Cartel en PDF
    public function verCartel()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $this->sinCache();

        $folio = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        //bloquea el acceso si cambia el estatus a mascota recuperada
        $idDuenoRep = (int)($reporte['id_usuario_reporte'] ?? $reporte['id_usuario'] ?? 0);
        $noSuReporte = ($idDuenoRep !== (int)$_SESSION['id_usuario']);
        $esRecuperado = (($reporte['estado_reporte'] ?? '') === 'recuperado') || ((int)($reporte['estatus'] ?? 1) === 0);

        if (!$reporte || $noSuReporte || $esRecuperado) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Acceso no disponible',
                'mensaje' => 'Esta ficha de búsqueda no esta disponible o no pertenece a tu cuenta.',
                'tipo'    => 'warning'
            ];
            header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
            exit();
        }
        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/cartelpdf.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    public function descargarPdf()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $this->sinCache();

        $folio = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        //Bloquea el acceso si no existe, no pertenece al usuario o cambia a recuperada.
        $idDuenoRep = (int)($reporte['id_usuario_reporte'] ?? $reporte['id_usuario'] ?? 0);
        $noSuReporte = ($idDuenoRep !== (int)$_SESSION['id_usuario']);
        $esRecuperado = (($reporte['estado_reporte'] ?? '') === 'recuperado') || ((int)($reporte['estatus'] ?? 1) === 0);

        if (!$reporte || $noSuReporte || $esRecuperado) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Acceso no disponible',
                'mensaje' => 'Esta  ficha de búsqueda no esta disponible o no pertenece al usuario.',
                'tipo'    => 'warning'
            ];
            header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
            exit();
        }

        $folioFormateado = "RUPE-" . str_pad($reporte['id_reporte'], 4, '0', STR_PAD_LEFT);

        //Convertir foto de mascota a Base64 para que Dompdf la incluya
        $rutaWebFoto = !empty($reporte['foto']) ? $reporte['foto'] : (!empty($reporte['foto_mascota']) ? $reporte['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
        $rutaFisicaFoto = $_SERVER['DOCUMENT_ROOT'] . $rutaWebFoto;
        $srcFotoBase64 = '';
        if (file_exists($rutaFisicaFoto)) {
            $ext = pathinfo($rutaFisicaFoto, PATHINFO_EXTENSION);
            $dataFoto = base64_encode(file_get_contents($rutaFisicaFoto));
            $srcFotoBase64 = "data:image/{$ext};base64,{$dataFoto}";
        }

        //Obtener el Código QR en Base64 
        $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $urlQR = "{$protocolo}://{$host}/RUPE/index.php?c=localizacion&a=Inicio&folio={$reporte['id_reporte']}";

        if (!empty($reporte['codigo_qr']) && str_ends_with($reporte['codigo_qr'], '.png') && file_exists($_SERVER['DOCUMENT_ROOT'] . $reporte['codigo_qr'])) {
            $dataQR = base64_encode(file_get_contents($_SERVER['DOCUMENT_ROOT'] . $reporte['codigo_qr']));
            $srcQrBase64 = "data:image/png;base64,{$dataQR}";
        } else {
            $opFallback = new QROptions(['outputType' => 'png', 'scale' => 6, 'imageBase64' => true]);
            $srcQrBase64 = (new QRCode())->render($urlQR);
        }

        //Plantilla optimizada para 1 hoja tamaño carta en Dompdf 
        $nombreMascota = htmlspecialchars($reporte['nombre_mascota'] ?: 'Sin Nombre');
        $especieRaza   = htmlspecialchars(($reporte['nom_especie'] ?? '') . ' - ' . ($reporte['nom_raza'] ?? 'No especificada'));
        $sexoEdad      = htmlspecialchars(($reporte['sexos'] ?? '-') . ' • ' . (!empty($reporte['edad']) ? $reporte['edad'] . ' años' : '-'));
        $color         = htmlspecialchars($reporte['color'] ?? 'No especificado');
        $tamano        = htmlspecialchars($reporte['tamano'] ?? 'No especificado');
        $senas         = htmlspecialchars($reporte['sena_particular'] ?? 'Sin señas registradas');
        $fechaHora     = date('d/m/Y', strtotime($reporte['fecha'])) . ' a las ' . substr($reporte['hora'], 0, 5) . ' hrs.';
        $lugar         = htmlspecialchars(trim(($reporte['calle'] ?? '') . ' ' . (!empty($reporte['entre_calle']) ? '(Entre ' . $reporte['entre_calle'] . ' y ' . $reporte['y_calle'] . ')' : '')) . ', Col. ' . ($reporte['nombre_colonia'] ?? '') . ', ' . ($reporte['nombre_municipio'] ?? '') . ', ' . ($reporte['nombre_estado'] ?? ''));
        $comentarios   = htmlspecialchars($reporte['comentarios'] ?? '');

        $html = "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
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
            .foto-mascota { max-width: 100%; max-height: 280px; width:auto; height: auto; border: 2px solid #212529; border-radius: 6px; }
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
        <div class='cartel'>
            <div class='header'>
                <h1>¡SE BUSCA!</h1>
                <p>MASCOTA EXTRAVIADA • FOLIO: {$folioFormateado}</p>
            </div>

            <table class='principal'>
                <tr>
                    <td class='col-foto'>
                        <img src='{$srcFotoBase64}' class='foto-mascota'>
                    </td>
                    <td class='col-datos'>
                        <h2 class='nombre-mascota'>{$nombreMascota}</h2>
                        <div class='dato-item'><strong>Especie / Raza:</strong><br>{$especieRaza}</div>
                        <div class='dato-item'><strong>Sexo / Edad:</strong> {$sexoEdad}</div>
                        <div class='dato-item'><strong>Color:</strong> {$color}</div>
                        <div class='dato-item'><strong>Tamaño:</strong> {$tamano}</div>
                        <div class='caja-senas'><strong>Señas particulares:</strong><br>{$senas}</div>
                    </td>
                </tr>
            </table>

            <div class='caja-extravio'>
                <h3>Visto por última vez:</h3>
                <div><strong>Fecha y Hora:</strong> {$fechaHora}</div>
                <div style='margin-top:4px;'><strong>Lugar:</strong> {$lugar}</div>
                " . (!empty($comentarios) ? "<div style='margin-top:4px;'><strong>Detalles adicionales:</strong> {$comentarios}</div>" : "") . "
            </div>

            <table class='footer-qr'>
                <tr>
                    <td class='col-texto-qr'>
                        <div style='font-size: 16px; font-weight: bold; color: #dc3545; margin-bottom: 4px;'>¿Lo has visto o lo tienes resguardado?</div>
                        <div style='font-size: 12.5px; color: #495057; line-height: 1.35;'>
                            Escanea el código QR con la cámara de tu celular para ingresar al sistema RUPE, registrar la ubicación donde lo viste y dejar tu teléfono de contacto de forma segura.
                        </div>
                        <div style='font-size: 11.5px; color: #6c757d; margin-top: 6px;'>Sistema RUPE • Folio de seguimiento: <strong>{$folioFormateado}</strong></div>
                    </td>
                    <td class='col-img-qr'>
                        <div class='qr-box'>
                            <img src='{$srcQrBase64}' style='width: 115px; height: 115px;'>
                        </div>
                        <div style='font-size: 10px; font-weight: bold; margin-top: 3px;'>ESCANEA AQUÍ</div>
                    </td>
                </tr>
            </table>
        </div>
    </body>
    </html>";

        //Generar y descargar el archivo PDF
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
    public function listar()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $this->sinCache();

        $misReportes = $this->modelo->obtenerReportesUsuario($_SESSION['id_usuario']) ?? [];

        foreach ($misReportes as &$rep) {
            $rep['avisos'] = $this->modelo->obtenerAvisosLocalizacion($rep['id_reporte']);
        }
        unset($rep);

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/misreportes.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    public function cambiarEstado()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $id_reporte = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $estado     = ($_GET['estado'] ?? '') === 'recuperado' ? 'recuperado' : 'activo';

        if ($id_reporte && $this->modelo->cambiarEstadoReporte($id_reporte, $_SESSION['id_usuario'], $estado)) {
            //$msg = ($estado === 'recuperado') ? '¡Qué alegría! Reporte marcado como LOCALIZADO / RECUPERADO.' : 'El reporte volvió a estado EXTRAVIADO (activo).';
            //echo "<script>alert('{$msg}'); window.location.href='/RUPE/controladores/reportesusu.php?accion=listar';</script>";
            $_SESSION['aviso_modal'] = [
                'titulo'  => ($estado === 'recuperado') ? '¡Mascota recuperada!' : 'Reporte reactivado',
                'mensaje' => ($estado === 'recuperado')
                    ? '¡Qué alegría! El reporte fue marcado como LOCALIZADO / RECUPERADO.'
                    : 'El reporte volvió a estado EXTRAVIADO (activo).',
                'tipo'    => 'success'
            ];
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al actualizar',
                'mensaje' => 'No se pudo actualizar el estado del reporte.',
                'tipo'    => 'warning'
            ];
            //echo "<script>alert('No se pudo actualizar el estado.'); window.history.back();</script>";
        }
        header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
        exit();
    }

    public function eliminar()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $id_reporte = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id_reporte && $this->modelo->eliminarReporte($id_reporte, $_SESSION['id_usuario'])) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Reporte eliminado',
                'mensaje' => 'El reporte de extravío se eliminó correctamente.',
                'tipo'    => 'success'
            ];
            //echo "<script>alert('Reporte eliminado correctamente.'); window.location.href='/RUPE/controladores/reportesusu.php?accion=listar';</script>";
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al eliminar',
                'mensaje' => 'No se pudo eliminar el reporte seleccionado.',
                'tipo'    => 'warning'
            ];
            //echo "<script>alert('No se pudo eliminar el reporte.'); window.history.back();</script>";
        }
        header("Location: /RUPE/controladores/usuarios/reportesusu.php?accion=listar");
        exit();
    }
}
//Protege el bloque de ejecución final para que no se ejecute dos veces
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
$controlador = new ReporteusuControlador();

if (isset($_GET['action'])) {
    $controlador->procesarAjax();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'listar') {
    $controlador->listar();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'estado') {
    $controlador->cambiarEstado();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'eliminar') {
    $controlador->eliminar();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'cartel') {
    $controlador->verCartel();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'pdf') {
    $controlador->descargarPdf();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->guardar();
} else {
    $controlador->Inicio();
}
}
