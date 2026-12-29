<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../modelos/iniciarsesion.php";

class IniciarSesionControlador
{
    private $modelo;

    public function __construct()
    {
        //metodo que se ejecuta al instanciar la clase
        $this->modelo = new IniciarSesion();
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
        $this->sinCache();
                
        //Si tiene sesion activa, dirige al perfil correspondiente
    if (!empty($_SESSION['id_usuario'])) {
        $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
        $destino = $esAdmin ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio': '/RUPE2/index.php?c=perfilusuario&a=Inicio';
        header("Location: {$destino}");
        exit();
    }           
        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    private function recargarLogin($mensajeError)
    {
        $_SESSION['error_login'] = $mensajeError;
        header("Location: /RUPE2/index.php?c=iniciarsesion&a=Inicio");
        exit();
    }

    public function Validar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //limpiar y obtener los valores de las variables de entrada
            $correo = isset($_POST['correo']) ? mb_strtolower(trim($_POST['correo']), 'UTF-8') : '';
            $contrasena = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : '';

            if ($correo === '' || $contrasena === '') {
                $this->recargarLogin("Todos los campos son obligatorios");
                return;
            }
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $this->recargarLogin("El formato del correo electrónico no es válido");
                return;
            }
            //validar credenciales
            $usuario = $this->modelo->iniciarSesion($correo, $contrasena);

            if($usuario && !empty($usuario['cuenta_inactiva'])){
                $this->recargarLogin("Esta cuenta no esta activa. Debe registrarse");
                return;
            }

            if ($usuario) {
                //Para inicio de sesión correcto a traves de regenerar el ID de sesión para mayor seguridad
                session_regenerate_id(true);
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['correo'] = $usuario['correo_electronico'];
                $_SESSION['id_roles'] = $usuario['id_roles'];
                //para limpiar la sesión antes de iniciar nueva
                unset($_SESSION['usuario_nombre'], $_SESSION['usuario_foto'], $_SESSION['admin_nombre'], 
                $_SESSION['admin_foto']);

                //if ($usuario['id_roles'] == 1 || $usuario['id_roles'] === 'administrador') {                    
                    require_once __DIR__ . "/../modelos/personal.php";

                    $modeloPersonal = new Personal();

                    if ($usuario['id_roles'] == 1 || $usuario['id_roles'] === 'administrador') {                        
                    $administrador = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);
                    if($administrador){
                        //Verificar que esten sus datos registrados
                        $_SESSION['admin_nombre'] = trim(
                            ($administrador['nombre_usuario'] ?? '') . ' ' .
                            ($administrador['ap_paterno'] ?? '') . ' ' .
                            ($administrador['ap_materno'] ?? '')
                        );
                        $_SESSION['admin_foto'] = !empty($administrador['foto']) ? $administrador['foto'] : '/RUPE2/assets/fotos/avatar-de-perfil.png';

                        header("Location: /RUPE2/index.php?c=perfiladministrador&a=Inicio");
                        exit();
                    } else{
                        //Primer registro del administrador va directo a formulario de su perfil
                        $_SESSION['permitir_edicion'] = true;                        
                        header("Location: /RUPE2/controladores/administrador/personaladmin.php");
                        exit();
                    }
                    
                } elseif ($usuario['id_roles'] == 2 || $usuario['id_roles'] === 'usuario') {
                    //require_once __DIR__ . "/../modelos/personal.php";
                    //$modeloPersonal = new Personal();
                    $datosUsuario = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);

                    if ($datosUsuario) {
                        $_SESSION['usuario_nombre'] = trim (
                            ($datosUsuario['nombre_usuario'] ?? ''). ' ' .
                            ($datosUsuario['ap_paterno'] ?? ''). ' ' . 
                            ($datosUsuario['ap_materno'] ?? '')
                        );
                        $_SESSION['usuario_foto'] = !empty($datosUsuario['foto'])
                        ? $datosUsuario['foto']
                        : '/RUPE2/assets/fotos/avatar-de-perfil.png';
                    }
                    header("Location: /RUPE2/index.php?c=perfilusuario&a=Inicio");
                    exit();
                } else {
                    $this->recargarLogin("Error: El rol no es válido");
                    return;
                }
            } else {
                $this->recargarLogin("El correo o la contraseña son incorrectos");
            }
        }
    }   
    
    //private function recargarLogin($error)
    //{
      //  $this->sinCache();

        //require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        //require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
        //require_once __DIR__ . "/../vistas/inicio/pie.php";
    //}
}




