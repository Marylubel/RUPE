<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../modelos/localizacion.php";

class LocalizacionControlador
{
    private $modelo;

    public function __construct()
    {
        // Evita que el navegador guarde vistas en caché (útil si el usuario tiene sesión abierta)
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        $this->modelo = new Localizacion();
    }

    // Vista pública que abre al escanear el Código QR
    public function Inicio()
    {
        $folio   = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
        $reporte = $folio ? $this->modelo->obtenerReportePorFolio($folio) : null;

        //Se da la opción de regreso en el muro de localizados, si tiene cuentar regresa al perfil
        //en caso de ingresar sin entrar a la cuenta, lo regresa a la vista de inicio
        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            if ($esAdmin) {
                // 1. Si tiene sesión como Administrador
                require_once __DIR__ . "/../vistas/inicio/encabezadoadmon.php";
            } else {
                // 2. Si tiene sesión como Usuario normal
                require_once __DIR__ . "/../vistas/inicio/encabezadoingreso.php";
            }
        } else {
            // 3. Si es ciudadano invitado sin iniciar sesión
            require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        }

        require_once __DIR__ . "/../vistas/inicio/localizacionqr.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    // Guardar el reporte de localización del ciudadano
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $destino = !empty($_SESSION['id_usuario']) ? '/RUPE2/index.php?c=perfilusuario&a=Inicio' : '/RUPE2/index.php';

            $id_reporte_padre  = filter_input(INPUT_POST, 'id_reporte_padre', FILTER_VALIDATE_INT);
            $urlRetorno = $id_reporte_padre
                ? "/RUPE2/index.php?c=localizacion&a=Inicio&folio={$id_reporte_padre}"
                : "/RUPE2/index.php";

            //Guardar datos capturados en formulario si al validar existe un error
            $_SESSION['form_localizacion_old'] = [
                'en_resguardo' => $_POST['en_resguardo'] ?? '0',
                'calle' => trim($_POST['calle'] ?? ''),
                'nombre_invitado' => trim($_POST['nombre_invitado'] ?? ''),
                'telefono_invitado' => trim($_POST['telefono_invitado'] ?? ''),
                'comentarios' => trim($_POST['comentarios'] ?? '')
            ];

            $reporteOriginal   = $id_reporte_padre ? $this->modelo->obtenerReportePorFolio($id_reporte_padre) : null;

            //Verifica que el reporte exista y siga activo
            $activo = $reporteOriginal
                && ((int)($reporteOriginal['estatus_reporte'] ?? 1) === 1)
                && (($reporteOriginal['estado_reporte'] ?? 'activo') === 'activo');

            if (!$activo) {
                unset($_SESSION['form_localizacion_old']);
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Reporte cerrado',
                    'mensaje' => 'Folio de extravío no válido, la mascota ha sido recuperada',
                    'tipo' => 'warning'
                ];
                header("Location: {$destino}");
                exit();
            }

            $en_resguardo = (isset($_POST['en_resguardo']) && $_POST['en_resguardo'] === '1') ? 1 : 0;
            $comentariosRaw = preg_replace('/\s{2,}/', ' ', trim($_POST['comentarios'] ?? ''));
            $comentarios = '';

            if ($comentariosRaw !== '') {
                $comentariosValidos = mb_strlen($comentariosRaw, 'UTF-8') >= 5
                    && mb_strlen($comentariosRaw, 'UTF-8') <= 300
                    && preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:¡!¿?()-]+$/u', $comentariosRaw)
                    && !preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ.,;:¡!¿?()-])\1{3,}/iu', $comentariosRaw)
                    && !preg_match('/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{20,}/u', $comentariosRaw)
                    && preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]*[aeiouáéíóúüAEIOUÁÉÍÓÚÜ][a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]+/u', $comentariosRaw);

                if (!$comentariosValidos) {
                    $_SESSION['aviso_modal'] = [
                        'titulo' => 'Comentarios no válidos',
                        'mensaje' => 'Favor de escribir palabras reales, separadas por espacios',
                        'tipo' => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }
                //Convertir comentarios a tipo oración si escribio algo            
                $comentarios = mb_strtolower($comentariosRaw, 'UTF-8');
                $comentarios = preg_replace_callback(
                    '/(^\s*|[.!?]\s+)([a-záéíóúñü])/u',
                    fn($m) => $m[1] . mb_strtoupper($m[2], 'UTF-8'),
                    $comentarios
                );
            }

            //validar calle y referencias
            $callePrimero = preg_replace('/\s{2,}/', ' ', trim($_POST['calle'] ?? ''));
            $calleValida = $callePrimero !== ''
                && mb_strlen($callePrimero, 'UTF-8') >= 5
                && preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,#]+$/u', $callePrimero)
                && !preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ.,#])\1{4,}/iu', $callePrimero)
                && !preg_match('/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/u', $callePrimero)
                && preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]*[aeiouáéíóúüAEIOUÁÉÍÓÚÜ][a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]+/u', $callePrimero);

            if (!$calleValida) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Ubicación no válida',
                    'mensaje' => 'Indicar la calle y referencias reales donde se vio o se resguarda a la mascota',
                    'tipo' => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            $calle             = mb_convert_case(trim($_POST['calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');


            //Datos personales en caso de que la mascota la tengan en resguardo
            $nombre_invitado = null;
            $telefono_invitado = null;

            if ($en_resguardo === 1) {
                $nombrePrimero = preg_replace('/\s{2,}/', ' ', trim($_POST['nombre_invitado'] ?? ''));
                $telefono_invitado = preg_replace('/[^0-9]/', '', $_POST['telefono_invitado'] ?? '');
                $palabrasNombre = array_filter(explode(' ', $nombrePrimero));

                $nombreValido = count($palabrasNombre) >= 2
                    && preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombrePrimero)
                    && !preg_match('/([a-zA-ZáéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $nombrePrimero)
                    && !preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{16,}/u', $nombrePrimero);

                if (!$nombreValido || strlen($telefono_invitado) !== 10 || preg_match('/^(\d)\1{9}$/', $telefono_invitado)) {
                    $_SESSION['aviso_modal'] = [
                        'titulo' => 'Datos de contacto no válidos',
                        'mensaje' => 'Ingrese su nombre completo y un teléfono de contacto real',
                        'tipo' => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }
                $nombre_invitado   = mb_convert_case(trim($_POST['nombre_invitado'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            }

            // Subir fotografía de evidencia, acepta hasta 8MB y los optimiza el servidor
            //$rutaFoto = null;
            //$existeFoto = isset($_FILES['foto'])
            //   && is_uploaded_file($_FILES['foto']['tmp_name'])
            //   && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;

            ///if ($existeFoto) {
            //  if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 8 * 1024 * 1024) {
            //      $_SESSION['aviso_modal'] = [
            //          'titulo'  => 'Fotografía no válida',
            //          'mensaje' => 'La fotografía supera el límite permitido de 8MB o no se pudo procesar.',
            //          'tipo'    => 'warning'
            //      ];
            //      header("Location: {$urlRetorno}");
            //      exit();
            //   }

            //   $infoImg  = @getimagesize($_FILES['foto']['tmp_name']);
            //   $tipoReal = $infoImg ? ($infoImg['mime'] ?? '') : '';

            //    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
            //   if (!in_array($tipoReal, $tiposPermitidos, true)) {
            //       $_SESSION['aviso_modal'] = [
            //           'titulo'  => 'Formato no permitido',
            //           'mensaje' => 'Solo se aceptan fotografías en formato JPG, PNG o WebP.',
            //           'tipo'    => 'warning'
            //      ];
            //      header("Location: {$urlRetorno}");
            //       exit();
            //  }

            //   $nombreFoto = "avistamiento_" . time() . "_" . uniqid() . ".jpg";
            //   $directorio = __DIR__ . "/../uploads/reportes/";
            //   if (!is_dir($directorio)) {
            //       mkdir($directorio, 0777, true);
            //    }
            //   $rutaDestino = $directorio . $nombreFoto;

            // Redimensionar y comprimir a JPEG en el servidor
            //   $imgOrigen = match ($tipoReal) {
            //      'image/jpeg' => @imagecreatefromjpeg($_FILES['foto']['tmp_name']),
            //      'image/png'  => @imagecreatefrompng($_FILES['foto']['tmp_name']),
            //      'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($_FILES['foto']['tmp_name']) : false,
            //      default      => false
            //  };

            //   if ($imgOrigen) {
            //       $ancho = imagesx($imgOrigen);
            //       if ($ancho > 1024) {
            //           $imgEscalada = imagescale($imgOrigen, 1024);
            //           if ($imgEscalada) {
            //               imagedestroy($imgOrigen);
            //               $imgOrigen = $imgEscalada;
            //           }
            //       }
            //       imagejpeg($imgOrigen, $rutaDestino, 80);
            //       imagedestroy($imgOrigen);
            //       $rutaFoto = "/RUPE/uploads/reportes/" . $nombreFoto;
            //   } elseif (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaDestino)) {
            //       $rutaFoto = "/RUPE/uploads/reportes/" . $nombreFoto;
            //   }
            // }
            // Subir fotografía de evidencia, acepta hasta 8MB y los optimiza el servidor
            $rutaFoto = null;

            // Si POST llegó completamente vacío porque el archivo superó post_max_size del servidor
            if (empty($_POST) && empty($_FILES) && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Archivo demasiado pesado',
                    'mensaje' => 'La fotografía excede el límite máximo permitido por el servidor.',
                    'tipo'    => 'warning'
                ];
                header("Location: /RUPE2/index.php");
                exit();
            }

            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($_FILES['foto']['tmp_name']) || $_FILES['foto']['size'] > 8 * 1024 * 1024) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Fotografía no válida',
                        'mensaje' => 'La fotografía supera el límite permitido (revisa upload_max_filesize en PHP o que pese menos de 8MB).',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $infoImg  = @getimagesize($_FILES['foto']['tmp_name']);
                $tipoReal = $infoImg ? ($infoImg['mime'] ?? '') : '';

                $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
                if (!in_array($tipoReal, $tiposPermitidos, true)) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Formato no permitido',
                        'mensaje' => 'Solo se aceptan fotografías en formato JPG, PNG o WebP.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $nombreFoto = "avistamiento_" . time() . "_" . uniqid() . ".jpg";
                $directorio = __DIR__ . "/../uploads/reportes/";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }
                $rutaDestino = $directorio . $nombreFoto;

                $imgOrigen = match ($tipoReal) {
                    'image/jpeg' => @imagecreatefromjpeg($_FILES['foto']['tmp_name']),
                    'image/png'  => @imagecreatefrompng($_FILES['foto']['tmp_name']),
                    'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($_FILES['foto']['tmp_name']) : false,
                    default      => false
                };

                if ($imgOrigen) {
                    $ancho = imagesx($imgOrigen);
                    if ($ancho > 1024) {
                        $imgEscalada = imagescale($imgOrigen, 1024);
                        if ($imgEscalada) {
                            imagedestroy($imgOrigen);
                            $imgOrigen = $imgEscalada;
                        }
                    }
                    imagejpeg($imgOrigen, $rutaDestino, 80);
                    imagedestroy($imgOrigen);
                    $rutaFoto = "/RUPE2/uploads/reportes/" . $nombreFoto;
                } elseif (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaDestino)) {
                    $rutaFoto = "/RUPE2/uploads/reportes/" . $nombreFoto;
                }
            }


            $guardado = $this->modelo->registrarLocalizacionInvitado(
                $id_reporte_padre,
                $reporteOriginal['id_mascota'],
                $reporteOriginal['id_colonia'],
                $nombre_invitado,
                $telefono_invitado,
                $calle,
                $en_resguardo,
                $rutaFoto,
                $comentarios
            );

            if ($guardado) {
                unset($_SESSION['form_localizacion_old']);
                $_SESSION['aviso_modal'] = [
                    'titulo'  => '¡Gracias por ayudar!',
                    'mensaje' => $en_resguardo === 1
                        ? 'Tu reporte de resguardo y datos de contacto fueron enviados al dueño de la mascota.'
                        : 'Tu reporte de avistamiento fue registrado para ayudar en la búsqueda de la mascota.',
                    'tipo'    => 'success'
                ];
                header("Location: /RUPE2/index.php?c=localizacion&a=muro");
            } else {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al guardar',
                    'mensaje' => 'Ocurrió un error al registrar el reporte. Intenta nuevamente.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
            }
            exit();
        }
    }

    // Vista pública de todas las mascotas localizadas
    public function muro()
    {
        $localizadas = $this->modelo->obtenerMascotasLocalizadas();

        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            if ($esAdmin) {
                require_once __DIR__ . "/../vistas/inicio/encabezadoadmon.php";
            } else {
                require_once __DIR__ . "/../vistas/inicio/encabezadoingreso.php";
            }
        } else {
            require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        }
        require_once __DIR__ . "/../vistas/inicio/mascotaslocalizadas.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    // Endpoint AJAX para validar folio y desbloquear teléfono/dirección
    public function verificarFolio()
    {
        header('Content-Type: application/json; charset=utf-8');
        $id_avistamiento = filter_input(INPUT_POST, 'id_avistamiento', FILTER_VALIDATE_INT);
        $folio           = trim($_POST['folio'] ?? '');

        $datos = ($id_avistamiento && $folio !== '')
            ? $this->modelo->validarFolioParaContacto($id_avistamiento, $folio)
            : null;

        if ($datos) {
            echo json_encode(['ok' => true, 'datos' => $datos], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['ok' => false, 'mensaje' => 'El folio ingresado no corresponde a un reporte de extravío activo en RUPE.'], JSON_UNESCAPED_UNICODE);
        }
        exit();
    }
    // Endpoint AJAX para que el dueño confirme que ya recuperó a su mascota desde el muro
    public function confirmarRecuperacion()
    {
        header('Content-Type: application/json; charset=utf-8');
        $id_avistamiento = filter_input(INPUT_POST, 'id_avistamiento', FILTER_VALIDATE_INT);
        $folio           = trim($_POST['folio'] ?? '');

        if ($id_avistamiento && $folio !== '' && $this->modelo->confirmarRecuperacionPorFolio($id_avistamiento, $folio)) {
            echo json_encode(['ok' => true, 'mensaje' => '¡Felicidades! Se ha registrado que recuperaste a tu mascota y el reporte ha sido cerrado.'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['ok' => false, 'mensaje' => 'No se pudo confirmar la recuperación. Verifica tu folio e intenta de nuevo.'], JSON_UNESCAPED_UNICODE);
        }
        exit();
    }
}

// Permite ejecutar guardar si el formulario va directo a controladores/localizacion
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $ctrl = new LocalizacionControlador();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ctrl->guardar();
    } else {
        $ctrl->Inicio();
    }
}
