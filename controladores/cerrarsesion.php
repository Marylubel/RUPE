<?php

class CerrarsesionControlador
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function Inicio()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        //Se borran las variables de sesión (id_usuario, correo, rol, nombres y fotos)
        $_SESSION = array();

        //Borrar la cookie de sesión del navegador activa
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        //Eliminar la sesión en el servidor
        session_destroy();

        //Enviar a la pantalla principal
        header("Location: /RUPE/index.php");
        exit();
    }
}

// Para que funcione llamándolo directamente (sin pasar por index.php)
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $controlador = new CerrarsesionControlador();
    $controlador->Inicio();
}
