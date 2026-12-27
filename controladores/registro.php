<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../modelos/registro.php";

class RegistroControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Registro();
    }

    public function Inicio()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/formularios/registrousu.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    public function RegistrarUsuario()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $urlRegistro          = "/RUPE/index.php?c=registro&a=Inicio";
            $correo               = isset($_POST['correo']) ? mb_strtolower(trim($_POST['correo']), 'UTF-8') : '';
            $contrasena           = $_POST['contrasena'] ?? '';
            $confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';
            $rol                  = isset($_POST['rol']) ? trim($_POST['rol']) : 'usuario';
            $captcha              = isset($_POST['g-recaptcha-response']) ? trim($_POST['g-recaptcha-response']) : '';

            // 1. Validar campos vacíos
            if ($correo === '' || $contrasena === '' || $confirmar_contrasena === '') {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Campos requeridos',
                    'mensaje' => 'Todos los campos son obligatorios.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRegistro}");
                exit();
            }

            // 2. Validar correo electrónico
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Correo no válido',
                    'mensaje' => 'Ingresa un correo electrónico válido.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRegistro}");
                exit();
            }

            // 3. Validar captcha (omite en localhost y usa cURL en hosting)
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
                $captchavalido = true;
            } else {
                if ($captcha === '') {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Verificación requerida',
                        'mensaje' => 'Favor de marcar la casilla "No soy un robot".',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRegistro}");
                    exit();
                }

                $llave = "6LdFjk8uAAAAAOoUQAAf3_h7ISCxyPnwop4gnLtg";
                $url   = "https://google.com" . "/recaptcha/api/siteverify";
                $datos = http_build_query([
                    'secret'   => $llave,
                    'response' => $captcha
                ]);

                if (function_exists('curl_init')) {
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $datos);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                    $respuesta = curl_exec($ch);
                    curl_close($ch);
                } else {
                    $respuesta = @file_get_contents($url . '?' . $datos);
                }

                $datosrespuesta = json_decode($respuesta, true);
                $captchavalido  = !empty($datosrespuesta['success']);
            }

            if (!$captchavalido) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Verificación inválida',
                    'mensaje' => 'No se pudo validar el captcha. Intenta de nuevo.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRegistro}");
                exit();
            }
            
            // Mínimo 8 caracteres, al menos una letra, un número y un símbolo, sin espacios
            if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/', $contrasena)) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Contraseña no válida',
                    'mensaje' => 'La contraseña debe tener mínimo 8 caracteres e incluir al menos una letra, un número y un símbolo (sin espacios).',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRegistro}");
                exit();
            }

            if ($contrasena !== $confirmar_contrasena) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error de confirmación',
                    'mensaje' => 'Las contraseñas no coinciden.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRegistro}");
                exit();
            }

            $id_roles = '2'; // Rol usuario por defecto

            // 5. Validar rol administrador
            if ($rol === 'administrador') {
                $confirmacion_admin         = trim($_POST['contrasena_admin'] ?? '');
                $CONTRASENA_ADMIN_REQUERIDA = "Responsable2026";

                if ($confirmacion_admin !== $CONTRASENA_ADMIN_REQUERIDA) {
                    $_SESSION['aviso_modal'] = [
                        'titulo'  => 'Clave de administrador incorrecta',
                        'mensaje' => 'La contraseña de confirmación para el rol Administrador es incorrecta.',
                        'tipo'    => 'warning'
                    ];
                    header("Location: {$urlRegistro}");
                    exit();
                }
                $id_roles = '1';
            }

            $contrasenaencriptada = password_hash($contrasena, PASSWORD_DEFAULT);
            $resultado = $this->modelo->registrarUsuario($id_roles, $correo, $contrasenaencriptada);

            if ($resultado === 'ok') {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => '¡Registro correcto!',
                    'mensaje' => 'Tu cuenta fue creada exitosamente. Ya puedes iniciar sesión.',
                    'tipo'    => 'success'
                ];
                header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            } elseif ($resultado === 'duplicado') {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Correo ya registrado',
                    'mensaje' => 'Este correo ya se encuentra registrado en RUPE.',
                    'tipo'    => 'warning'
                ];
                header("Location: /RUPE/index.php?c=registro&a=Inicio");
            } else {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al registrar',
                    'mensaje' => 'Ocurrió un error al registrar el usuario. Intenta nuevamente.',
                    'tipo'    => 'warning'
                ];
                header("Location: /RUPE/index.php?c=registro&a=Inicio");
            }
            exit();
        }
    }
    public function verificarCorreo()
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $correo = isset($_POST['correo']) ? mb_strtolower(trim($_POST['correo']), 'UTF-8') : '';
        $existe = ($correo !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL))
            ? $this->modelo->correoRegistrado($correo)
            : false;

        echo json_encode([
            'existe'  => $existe,
            'mensaje' => $existe ? 'Este correo electrónico ya se encuentra registrado en RUPE.' : ''
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
}


