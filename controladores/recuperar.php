<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../modelos/recuperar.php";
if (file_exists(__DIR__ . "/../vendor/autoload.php")) {
    require_once __DIR__ . "/../vendor/autoload.php";
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class RecuperarControlador
{
    private $modelo;

    public function __construct()
    {
        //Evita que Chrome y Edge guarden la vista en el cache y redirige al usuario a inicio de sesión
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: 0");

        $this->modelo = new Recuperar();
    }

    public function Inicio()
    {

        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            $destino = $esAdmin ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio' : '/RUPE2/index.php?c=perfilusuario&a=Inicio';
            header("Location: {$destino}");
            exit();
        }

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/formularios/recuperarcontrasena.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    private function obtenerBaseUrl()
    {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false)
            ? '/RUPE2'
            : '';
    }

    //Recibe correo y envía/genera el código de 6 dígitos
    public function enviarCodigo()
    {
        $base = $this->obtenerBaseUrl();
        $urlRecuperar = "{$base}/index.php?c=recuperar&a=Inicio";

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: {$urlRecuperar}");
            exit();
        }       
        $correo       = mb_strtolower(trim($_POST['correo'] ?? ''), 'UTF-8');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error_recup_correo'] = "Ingresa un correo electrónico válido.";
            header("Location: {$urlRecuperar}");
            exit();
        }

        $codigo = (string)random_int(100000, 999999);

        if (!$this->modelo->generarCodigoRecuperacion($correo, $codigo)) {
            $_SESSION['error_recup_correo'] = "No existe una cuenta activa asociada a este correo electrónico.";
            header("Location: {$urlRecuperar}");
            exit();
        }

        $_SESSION['recup_correo'] = $correo;
        $_SESSION['recup_paso']   = 2;

        // En localhost muestra el código en pantalla para probar sin bandeja de entrada
        //$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        //if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
        if ($base === '/RUPE2') {  
        $_SESSION['codigo_prueba_local'] = $codigo;
            header("Location: {$urlRecuperar}");
            exit();
        }

        // En Hosting (InfinityFree): Envío real por SMTP con PHPMailer
        //$claseMailer = 'PHPMailer\\PHPMailer\\PHPMailer';
        if (class_exists(PHPMailer::class)) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'https://gmail.com';
                //$mail->Host = 'smtp' . '.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'TU_CORREO_GMAIL@gmail.com';      // <-- Coloca tu correo remitente
                $mail->Password   = 'TU_CLAVE_DE_APLICACION_16_LETRAS'; // <-- Contraseña de aplicación de Google
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom('TU_CORREO_GMAIL@gmail.com', 'Sistema RUPE');
                $mail->addAddress($correo);

                $mail->isHTML(true);
                $mail->Subject = 'Código de recuperación de contraseña - RUPE';
                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #dee2e6; border-radius: 8px;'>
                        <h2 style='color: #0F4264;'>Recuperación de Contraseña - RUPE</h2>
                        <p>Usa el siguiente código de verificación para restablecer tu contraseña (válido por <strong>15 minutos</strong>):</p>
                        <div style='font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #387BA7; margin: 15px 0;'>{$codigo}</div>
                        <p style='font-size: 12px; color: #6c757d;'>Si no solicitaste este cambio, ignora este mensaje.</p>
                    </div>";

                $mail->send();
            } catch (\Throwable $e) { //captura los errores que puedan existir por phpmailer o cualquiera de php
                erro_log("Error SMTP RUPE: " . $e->getMessage());
            $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Error al enviar correo',
                    'mensaje' => 'No se pudo enviar el correo de verificación. Intenta más tarde.',
                    'tipo'    => 'warning'
                ];
                unset($_SESSION['recup_paso']);
            }
        }

        header("Location: {$urlRecuperar}");
        exit();
    }

    //Verifica el código y actualiza la nueva contraseña
    public function restablecer()
    {
        $base = $this->obtenerBaseUrl();
        $urlRecuperar = "{$base}/index.php?c=recuperar&aInicio";

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: {$urlRecuperar}");
            exit();
        }

        //$urlRecuperar = "/RUPE2/index.php?c=recuperar&a=Inicio";
        $correo       = mb_strtolower(trim($_SESSION['recup_correo'] ?? $_POST['correo'] ?? ''), 'UTF-8');
        $codigo       = trim($_POST['codigo'] ?? '');
        $nueva        = $_POST['contrasena_nueva'] ?? '';
        $confirmar    = $_POST['contrasena_confirm'] ?? '';

        $_SESSION['recup_paso'] = 2;

        if (!preg_match('/^\d{6}$/', $codigo)) {
            $_SESSION['error_recup_codigo'] = "El código debe ser de 6 dígitos numéricos.";
            header("Location: {$urlRecuperar}");
            exit();
        }

        if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/', $nueva)) {
            $_SESSION['error_recup_nueva'] = "Mínimo 8 caracteres: mayúscula, minúscula, número y símbolo (sin espacios).";
            header("Location: {$urlRecuperar}");
            exit();
        }

        if ($nueva !== $confirmar) {
            $_SESSION['error_recup_confirm'] = "Las contraseñas no coinciden.";
            header("Location: {$urlRecuperar}");
            exit();
        }

        if ($this->modelo->restablecerContrasena($correo, $codigo, $nueva)) {
            unset($_SESSION['recup_correo'], $_SESSION['recup_paso'], $_SESSION['codigo_prueba_local']);
            $_SESSION['aviso_modal'] = [
                'titulo'  => '¡Contraseña restablecida!',
                'mensaje' => 'Tu contraseña se actualizó correctamente. Ya puedes iniciar sesión.',
                'tipo'    => 'success'
            ];
            header("Location: {$base}/index.php?c=iniciarsesion&a=Inicio");
        } else {
            $_SESSION['error_recup_codigo'] = "El código ingresado es incorrecto o ya expiró (15 min).";
            header("Location: {$urlRecuperar}");
        }
        exit();
    }

    // Permite volver a pedir otro correo
    public function reiniciar()
    {
        $base = $this->obtenerBaseUrl();
        unset($_SESSION['recup_correo'], $_SESSION['recup_paso'], $_SESSION['codigo_prueba_local']);
        header("Location: {$base}/index.php?c=recuperar&a=Inicio");
        exit();
    }
}
