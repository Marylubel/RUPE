<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../modelos/localizacion.php";

class LocalizadosusuControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Localizacion();
    }

    private function sinCache()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
    }

    // Muro exclusivo de mascotas localizadas de usuarios con cuenta (id_usuario IS NOT NULL)
    public function Inicio()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $this->sinCache();

        $localizadas = $this->modelo->obtenerMascotasLocalizadasUsuarios();

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/localizadosusu.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }
}

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $ctrl = new LocalizadosusuControlador();
    $ctrl->Inicio();
}
