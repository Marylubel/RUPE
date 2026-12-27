<?php
if (session_status() === PHP_SESSION_NONE) {
        session_start();
}

require_once __DIR__ . "/../../modelos/perfil.php";

class PerfilusuarioControlador {
    private $modelo;
    
    public function __construct() { 
        
        $this->modelo = new Perfil();
    }

    public function Inicio() {
        
         //Para evitar regresar a la sesión
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        //Validar sesión y rol
        if (!isset($_SESSION['id_usuario']) || ($_SESSION['id_roles'] != 2 && $_SESSION['id_roles'] !== 'usuario')) {
            header("Location: index.php?c=IniciarSesion&a=Inicio");
            exit();
        }
        //Permiso para entrar al formulario de edición
        $_SESSION['permitir_edicion'] = true;      

        $correo = $_SESSION['correo'];
        $perfil = $this->modelo->obtenerPerfil($correo);

        if ($perfil) { //Se agrega _DIR_ para asegurar se encuentre la dirección
            require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php"; 
            require_once __DIR__ . "/../../vistas/perfil/usuario.php"; // Vista exclusiva de Usuario
            require_once __DIR__ . "/../../vistas/inicio/pie.php";
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error de perfil',
                'mensaje' => 'No se pudo cargar la información de tu perfil. Inicia sesión nuevamente.',
                'tipo'    => 'warning'
            ];
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
    }
}
