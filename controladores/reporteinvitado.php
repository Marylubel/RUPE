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
        //Evita que con el botón "Atrás" muestre datos tras cerrar sesión)
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        $this->modelo = new Reporteinvitado();
    }

    // Mostrar el formulario público de extravío sin cuenta
    public function Inicio()
    {
        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            $destino = $esAdmin ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio' : '/RUPE2/index.php?c=perfilusuario&a=Inicio';
            header("Location: {$destino}");
            exit();
        }
        
        $listaEspecies   = $this->modelo->obtenerEspecies();
        $listaSexos      = $this->modelo->obtenerSexos();
        $modelosPersonal = new Personal();
        $listaEstados    = $modelosPersonal->obtenerEstados() ?? [];

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/inicio/reporteinvitado.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    // Endpoints AJAX para razas y ubicación SEPOMEX
    public function procesarAjax()
    {
        header('Content-Type: application/json; charset=utf-8');
        $action = $_GET['action'] ?? '';
        $modelosPersonal = new Personal();

        if ($action === 'getRazas' && isset($_GET['especie_id'])) {
            $id_especie = filter_input(INPUT_GET, 'especie_id', FILTER_VALIDATE_INT);
            echo json_encode($id_especie ? $this->modelo->obtenerRazasPorEspecie($id_especie) : [], JSON_UNESCAPED_UNICODE);
            exit();
        }
        if ($action === 'getMunicipios' && isset($_GET['estado_id'])) {
            $id_estado = filter_input(INPUT_GET, 'estado_id', FILTER_VALIDATE_INT);
            echo json_encode($id_estado ? ($modelosPersonal->obtenerMunicipiosPorEstado($id_estado) ?? []) : [], JSON_UNESCAPED_UNICODE);
            exit();
        }
        if ($action === 'getColoniasPorMunicipio' && isset($_GET['alcaldia_nombre'])) {
            $nombre = trim($_GET['alcaldia_nombre']);
            echo json_encode($nombre !== '' ? ($modelosPersonal->obtenerColoniasPorAlcaldias($nombre) ?? []) : [], JSON_UNESCAPED_UNICODE);
            exit();
        }
        if ($action === 'getColoniasPorCP' && isset($_GET['cp'])) {
            $cp = preg_replace('/[^0-9]/', '', $_GET['cp']);
            echo json_encode(strlen($cp) === 5 ? ($modelosPersonal->obtenerColoniasPorCP($cp) ?? []) : [], JSON_UNESCAPED_UNICODE);
            exit();
        }
        echo json_encode([]);
        exit();
    }

    // Guardar el reporte completo del invitado
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $urlFormulario = "/RUPE2/index.php?c=reporteinvitado&a=Inicio";

            // 1. Datos del dueño sin cuenta
            $nombre_invitado   = mb_convert_case(trim($_POST['nombre_invitado'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $telefono_invitado = preg_replace('/[^0-9]/', '', $_POST['telefono_invitado'] ?? '');

            // 2. Datos de la mascota
            $nombre_mascota  = mb_convert_case(trim($_POST['nombre_mascota'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $id_catalogos    = filter_input(INPUT_POST, 'id_catalogos', FILTER_VALIDATE_INT);
            $id_sexos        = filter_input(INPUT_POST, 'id_sexos', FILTER_VALIDATE_INT);
            $edad            = trim($_POST['edad'] ?? '');
            $color           = mb_convert_case(trim($_POST['color'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $tamano          = trim($_POST['tamano'] ?? '');
            $peso_aprox      = trim($_POST['peso_aprox'] ?? '');
            $sena_particular = trim($_POST['sena_particular'] ?? '');

            // 3. Datos de extravío
            $fecha          = trim($_POST['fecha'] ?? '');
            $hora           = trim($_POST['hora'] ?? '');
            $cp             = preg_replace('/[^0-9]/', '', $_POST['codigo_postal'] ?? '');
            $colonia_nombre = trim($_POST['colonia_nombre'] ?? '');
            $calle          = mb_convert_case(trim($_POST['calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $entre_calle    = mb_convert_case(trim($_POST['entre_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $y_calle        = mb_convert_case(trim($_POST['y_calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $comentarios    = trim($_POST['comentarios'] ?? '');


            //Validaciones en el servidor
            $palabrasResp     = array_filter(explode(' ', preg_replace('/\s{2,}/', ' ', $nombre_invitado)));
            $nombreRespValido = count($palabrasResp) >= 2 && preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre_invitado);
            $telValido        = strlen($telefono_invitado) === 10 && !preg_match('/^(\d)\1{9}$/', $telefono_invitado);
            $mascotaValida    = mb_strlen($nombre_mascota, 'UTF-8') >= 2 && preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre_mascota);

            if (
                !$nombreRespValido || !$telValido || !$mascotaValida ||
                !$id_catalogos || !$id_sexos || empty($color) || empty($tamano) ||
                mb_strlen($sena_particular, 'UTF-8') < 5 ||
                empty($fecha) || empty($hora) || mb_strlen($calle, 'UTF-8') < 4
            ) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Datos incompletos o no válidos',
                    'mensaje' => 'Verifica que todos los campos obligatorios contengan información válida (nombre completo, teléfono a 10 dígitos, datos de la mascota y ubicación).',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }

            // Resolver id_colonia desde SEPOMEX
            $id_colonia = null;
            if ($cp !== '' && $colonia_nombre !== '') {
                $id_colonia = $this->modelo->obtenerIdColonia($cp, $colonia_nombre);
            }

            // Subir fotografía de la mascota
            $rutaFoto = "/RUPE2/assets/fotos/Mascota.jpg";

            // Subir fotografía obligatoria de la mascota (solo JPG/PNG real, máx. 2MB)
            if (empty($_FILES['foto']['name']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Fotografía no válida',
                    'mensaje' => 'Debes subir una fotografía en formato JPG o PNG que pese máximo 2MB.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }

            $infoImg  = @getimagesize($_FILES['foto']['tmp_name']);
            $tipoReal = $infoImg ? ($infoImg['mime'] ?? '') : '';
            if (!in_array($tipoReal, ['image/jpeg', 'image/png'], true)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Formato no permitido',
                    'mensaje' => 'Solo se aceptan fotografías reales en formato JPG o PNG.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }

            $ext        = ($tipoReal === 'image/png') ? 'png' : 'jpg';
            $nombreFoto = "invitado_" . time() . "_" . uniqid() . "." . $ext;
            $directorio = $_SERVER['DOCUMENT_ROOT'] . "/RUPE2/uploads/reportes/";
            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $directorio . $nombreFoto)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al subir imagen',
                    'mensaje' => 'No se pudo guardar la fotografía en el servidor. Intenta nuevamente.',
                    'tipo'    => 'danger'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }
            $rutaFoto = "/RUPE2/uploads/reportes/" . $nombreFoto;

            $datosMascota = [
                'nombre'          => $nombre_mascota,
                'id_catalogos'    => $id_catalogos,
                'id_sexos'        => $id_sexos,
                'edad'            => $edad,
                'color'           => $color,
                'tamano'          => $tamano,
                'peso_aprox'      => $peso_aprox,
                'sena_particular' => $sena_particular,
                'foto'            => $rutaFoto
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
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $urlQR = "{$protocolo}://{$host}/RUPE2/index.php?c=localizacion&a=Inicio&folio={$id_reporte}";

                try {
                    $dirQR = $_SERVER['DOCUMENT_ROOT'] . "/RUPE2/uploads/qr/";
                    if (!is_dir($dirQR)) {
                        mkdir($dirQR, 0755, true);
                    }
                    $nombreArchivoQR = "qr_reporte_" . $id_reporte . ".png";
                    $rutaFisicaQR    = $dirQR . $nombreArchivoQR;
                    $rutaWebQR       = "/RUPE2/uploads/qr/" . $nombreArchivoQR;

                    // Constante compatible con chillerlan/php-qrcode v5
                    $opcionesQR = new QROptions([
                        'outputInterface'  => QRGdImagePNG::class,
                        'eccLevel'    => EccLevel::H,
                        'scale'       => 6,
                        'imageBase64' => false,
                    ]);
                    (new QRCode($opcionesQR))->render($urlQR, $rutaFisicaQR);
                    $this->modelo->actualizarCodigoQR($id_reporte, $rutaWebQR);
                } catch (Throwable $e) {
                    error_log("Error QR invitado: " . $e->getMessage());
                }

                $folioFormateado = "RUPE-" . str_pad($id_reporte, 4, '0', STR_PAD_LEFT);
                $_SESSION['aviso_modal'] = [
                    'titulo'  => '¡Reporte generado con éxito!',
                    'mensaje' => "Tu reporte de extravío quedó registrado con el folio {$folioFormateado}. Ya puedes descargar o compartir el cartel con código QR.",
                    'tipo'    => 'success'
                ];
                if (ob_get_length()) ob_end_clean();
                header("Location: /RUPE2/index.php?c=reporteinvitado&a=cartel&folio=" . $id_reporte);
                exit();
            } else {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al guardar',
                    'mensaje' => 'Ocurrió un problema al guardar el reporte. Intenta nuevamente.',
                    'tipo'    => 'danger'
                ];
                header("Location: {$urlFormulario}");
                exit();
            }
        }
    }

        // Buscar cartel existente mediante folio ingresado por el invitado
    public function buscarCartel()
    {
        $folioTexto  = trim($_GET['folio'] ?? '');
        $numeroFolio = (int) preg_replace('/[^0-9]/', '', $folioTexto);

        $reporte = $numeroFolio > 0 ? $this->modelo->obtenerDetalleReporte($numeroFolio) : null;

        // Validar que exista, sea reporte de extravío y pertenezca a invitado (id_usuario IS NULL)
        if ($reporte && ($reporte['tipo_reporte'] ?? '') === 'extraviado' && empty($reporte['id_usuario'])) {
            header("Location: /RUPE2/index.php?c=reporteinvitado&a=cartel&folio=" . $numeroFolio);
            exit();
        }

        $_SESSION['aviso_modal'] = [
            'titulo'  => 'Folio no encontrado',
            'mensaje' => 'El folio ingresado no corresponde a un reporte activo sin cuenta o la mascota ya fue marcada como recuperada.',
            'tipo'    => 'warning'
        ];
        header("Location: /RUPE2/index.php");
        exit();
    }


    // Mostrar el Cartel generado con Folio y Código QR para el invitado
    public function cartel()
    {
        $folio   = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        if (!$reporte) {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Reporte no encontrado',
                'mensaje' => 'El folio solicitado no existe o ya no está disponible.',
                'tipo'    => 'warning'
            ];
            header("Location: /RUPE2/index.php");
            exit();
        }
        $avisosSeguimiento = $this->modelo->obtenerSeguimientoPorFolio($folio);

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/inicio/cartelinvitado.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    // Descarga directa del Cartel en PDF (1 hoja tamaño carta)
    public function pdf()
    {
        $folio   = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerDetalleReporte($folio) : null;

        if (!$reporte) {
            header("Location: /RUPE2/index.php");
            exit();
        }

        $folioFormateado = "RUPE-" . str_pad($reporte['id_reporte'], 4, '0', STR_PAD_LEFT);

        $rutaWebFoto = !empty($reporte['foto']) ? $reporte['foto'] : (!empty($reporte['foto_mascota']) ? $reporte['foto_mascota'] : '/RUPE2/assets/fotos/Mascota.jpg');
        $rutaFisicaFoto = $_SERVER['DOCUMENT_ROOT'] . $rutaWebFoto;
        $srcFotoBase64 = '';
        if (file_exists($rutaFisicaFoto)) {
            $ext = pathinfo($rutaFisicaFoto, PATHINFO_EXTENSION);
            $dataFoto = base64_encode(file_get_contents($rutaFisicaFoto));
            $srcFotoBase64 = "data:image/{$ext};base64,{$dataFoto}";
        }

        $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $urlQR = "{$protocolo}://{$host}/RUPE2/index.php?c=localizacion&a=Inicio&folio={$reporte['id_reporte']}";

        if (!empty($reporte['codigo_qr']) && str_ends_with($reporte['codigo_qr'], '.png') && file_exists($_SERVER['DOCUMENT_ROOT'] . $reporte['codigo_qr'])) {
            $dataQR = base64_encode(file_get_contents($_SERVER['DOCUMENT_ROOT'] . $reporte['codigo_qr']));
            $srcQrBase64 = "data:image/png;base64,{$dataQR}";
        } else {
            $opFallback = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'eccLevel'        => EccLevel::H,
                'scale'           => 6,
                'imageBase64'     => true,
            ]);
            $srcQrBase64 = (new QRCode($opFallback))->render($urlQR);
        }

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

        //limpiar cualquier salto de linea o espacio en blanco
        if (ob_get_length()) ob_end_clean();
        $nombreArchivo = "Cartel_{$folioFormateado}_" . preg_replace("/[^a-zA-Z0-9]/", "", $reporte['nombre_mascota'] ?? 'Mascota') . ".pdf";
        $dompdf->stream($nombreArchivo, ["Attachment" => true]);
        exit();
    }
}

if (basename($_SERVER['SCRIPT_FILENAME']) === 'reporteinvitado.php') {
    $nombreClase = 'ReporteinvitadoControlador';
    $ctrl = new $nombreClase();

    if (isset($_GET['action'])) {
        $ctrl->procesarAjax();
    } elseif (isset($_GET['a']) && $_GET['a'] === 'buscarCartel') {
        $ctrl->buscarCartel();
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
