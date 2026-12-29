<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../modelos/usuarios/cuentasusu.php";

class CuentasusuControlador
{
    private $modelo;    

    public function __construct()
    {
        // 1. Evitar caché del navegador en vistas privadas
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: 0");

        // 2. Verificar que exista sesión activa; si ya cerró sesión, expulsar al inicio
        if (empty($_SESSION['id_usuario'])) {
            header("Location: /RUPE2/index.php?c=iniciarsesion");
            exit();
        }
        
        $this->modelo = new Cuentausu();
    }

    private function Admin()
    {
        return !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
    }

    //AJAX para verificar si la contraseña actual es correcta
    public function verificarActual() {
        //limpiar espacios o saltos de linea
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        if (!isset($_SESSION['id_usuario'])) {
            echo json_encode(['ok' => false, 'mensaje' => 'Sesión no válida']);
            exit();
        }
        $actual = $_POST['contrasena_actual'] ?? '';
        $valida = ($actual !== '') && $this->modelo->verificarContrasenaActual($_SESSION['id_usuario'], $actual);

        echo json_encode([
            'ok' => $valida,
            'mensaje' => $valida ? '' : 'La contraseña ingresada no es la actual'
        ], JSON_UNESCAPED_UNICODE);
        exit();        
    }

    // Mostrar formulario de cambio de contraseña
    public function Inicio()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE2/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        // Evita caché del navegador al usar el botón Atrás
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        //Encabezado dinámico de acuerdo al rol
        if ($this->Admin()) {
            require_once __DIR__ . "/../../vistas/inicio/encabezadoadmon.php";
        } else {
            require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        }
        require_once __DIR__ . "/../../vistas/usuarios/cambiarcontrasena.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    // Procesar cambio de contraseña
    public function guardarContrasena()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE2/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $urlFormulario      = "/RUPE2/index.php?c=cuentasusu&a=Inicio";
        $id_usuario         = $_SESSION['id_usuario'];
        $contrasena_actual  = $_POST['contrasena_actual'] ?? '';
        $contrasena_nueva   = $_POST['contrasena_nueva'] ?? '';
        $contrasena_confirm = $_POST['contrasena_confirm'] ?? '';

        //validar que no este vacío el campo de la contraseña actual
        if (trim($contrasena_actual) === '') {
            $_SESSION['error_contrasena_actual'] = 'Ingresa tu contraseña actual';
            header("Location: {$urlFormulario}");
            exit();
        }
        //validar la contraseña actual
        if (!$this->modelo->verificarContrasenaActual($id_usuario, $contrasena_actual)) {
            $_SESSION['error_contrasena_actual'] = 'La contraseña actual ingresada es incorrecta.';
            header("Location: {$urlFormulario}");
            exit();
        }
        // Mínimo 8 caracteres, al menos una letra, un número y un símbolo, sin espacios
        if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/', $contrasena_nueva)) {            
            $_SESSION['error_contrasena_nueva'] = 'Debe tener mínimo 8 caracteres e incluir al menos una letra mayúscula, un número y un símbolo, sin espacios';
            header("Location: {$urlFormulario}");
            exit();
        }

        if ($contrasena_nueva === $contrasena_actual) {            
            $_SESSION['error_contrasena_nueva'] = 'La nueva contraseña debe ser diferente a la actual';
            header("Location: {$urlFormulario}");
            exit();
        }

        if ($contrasena_nueva !== $contrasena_confirm) {            
            $_SESSION['error_contrasena_confirm'] = 'Las contraseñas no coinciden';
            header("Location: {$urlFormulario}");
            exit();
        }
       
        if ($this->modelo->actualizarContrasena($id_usuario, $contrasena_nueva)) {
            $destino = $this->Admin()
                ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio'
                : '/RUPE2/index.php?c=perfilusuario&a=Inicio';

            $_SESSION['aviso_modal'] = [
                'titulo'  => '¡Contraseña actualizada!',
                'mensaje' => 'Tu contraseña se modificó correctamente.',
                'tipo'    => 'success'
            ];
            header("Location: {$destino}");
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al actualizar',
                'mensaje' => 'Ocurrió un error al guardar la nueva contraseña. Intenta nuevamente.',
                'tipo'    => 'warning'
            ];
            header("Location: {$urlFormulario}");
        }
        exit();
    }        

    // Borrado lógico de cuenta y cierre automático de sesión
    public function eliminarCuenta()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE2/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $id_usuario = $_SESSION['id_usuario'];

        if ($this->modelo->eliminarCuentaLogica($id_usuario)) {
            // Destruir sesión completamente
            $_SESSION = [];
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
            session_destroy();

             // Iniciar sesión temporal para mostrar el modal de despedida en el inicio
            session_start();
            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Cuenta dada de baja',
                'mensaje' => 'Tu cuenta ha sido dada de baja correctamente.',
                'tipo'    => 'success'
            ];
            header("Location: /RUPE2/index.php");
        } else {
            $destino = $this->Admin()
                ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio'
                : '/RUPE2/index.php?c=perfilusuario&a=Inicio';

            $_SESSION['aviso_modal'] = [
                'titulo'  => 'Error al dar de baja',
                'mensaje' => 'No se pudo dar de baja la cuenta. Intenta más tarde.',
                'tipo'    => 'warning'
            ];
            header("Location: {$destino}");
        }
        exit();
    }
}

if (basename($_SERVER['SCRIPT_FILENAME']) === 'cuentasusu.php') {
    $controlador = new CuentasusuControlador();

    if (isset($_GET['accion']) && $_GET['accion'] === 'eliminar') {
        $controlador->eliminarCuenta();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controlador->guardarContrasena();
    } else {
        $controlador->Inicio();
    }
}

