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

        // Si ya tiene sesión activa, redirige directamente a su perfil correspondiente
        if (!empty($_SESSION['id_usuario'])) {
            $esAdmin = !empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador');
            $destino = $esAdmin ? '/RUPE/index.php?c=perfiladministrador&a=Inicio' : '/RUPE/index.php?c=perfilusuario&a=Inicio';
            header("Location: {$destino}");
            exit();
        }

        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }

    public function Validar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo     = isset($_POST['correo']) ? mb_strtolower(trim($_POST['correo']), 'UTF-8') : '';
            $contrasena = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : '';

            if ($correo === '' || $contrasena === '') {
                $this->recargarLogin("Todos los campos son obligatorios.");
                return;
            }

            $usuario = $this->modelo->iniciarSesion($correo, $contrasena);

            if ($usuario && !empty($usuario['cuenta_inactiva'])) {
                $this->recargarLogin("Esta cuenta no está activa. Debes registrarte nuevamente.");
                return;
            }

            if ($usuario) {
                // Regenera el ID de sesión para mayor seguridad al autenticarse
                session_regenerate_id(true);

                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['correo']     = $usuario['correo_electronico'];
                $_SESSION['id_roles']   = $usuario['id_roles'];

                unset(
                    $_SESSION['usuario_nombre'],
                    $_SESSION['usuario_foto'],
                    $_SESSION['admin_nombre'],
                    $_SESSION['admin_foto']
                );

                require_once __DIR__ . "/../modelos/personal.php";
                $modeloPersonal = new Personal();

                if ($usuario['id_roles'] == 1 || $usuario['id_roles'] === 'administrador') {
                    $administrador = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);

                    if ($administrador) {
                        $_SESSION['admin_nombre'] = trim(
                            ($administrador['nombre_usuario'] ?? '') . ' ' .
                            ($administrador['ap_paterno'] ?? '') . ' ' .
                            ($administrador['ap_materno'] ?? '')
                        );
                        $_SESSION['admin_foto'] = !empty($administrador['foto'])
                            ? $administrador['foto']
                            : '/RUPE/assets/fotos/avatar-de-perfil.png';

                        header("Location: /RUPE/index.php?c=perfiladministrador&a=Inicio");
                        exit();
                    } else {
                        // Primer ingreso del administrador: va directo a capturar sus datos personales
                        $_SESSION['permitir_edicion'] = true;
                        header("Location: /RUPE/controladores/administrador/personaladmin.php");
                        exit();
                    }
                } elseif ($usuario['id_roles'] == 2 || $usuario['id_roles'] === 'usuario') {
                    $datosUsuario = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);

                    if ($datosUsuario) {
                        $_SESSION['usuario_nombre'] = trim(
                            ($datosUsuario['nombre_usuario'] ?? '') . ' ' .
                            ($datosUsuario['ap_paterno'] ?? '') . ' ' .
                            ($datosUsuario['ap_materno'] ?? '')
                        );
                        $_SESSION['usuario_foto'] = !empty($datosUsuario['foto'])
                            ? $datosUsuario['foto']
                            : '/RUPE/assets/fotos/avatar-de-perfil.png';
                    }
                    header("Location: /RUPE/index.php?c=perfilusuario&a=Inicio");
                    exit();
                } else {
                    $this->recargarLogin("Error: El rol no es válido.");
                    return;
                }
            } else {
                $this->recargarLogin("El correo o la contraseña son incorrectos.");
            }
        }
    }

    private function recargarLogin($error)
    {
        $this->sinCache();
        require_once __DIR__ . "/../vistas/inicio/encabezado.php";
        require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
        require_once __DIR__ . "/../vistas/inicio/pie.php";
    }
}

    //public function Inicio()
    //{
       // $this->sinCache();
       
        //el usuario no tiene la sesión activa, pero SÍ tiene la cookie de "recordarme"
    //if (!isset($_SESSION['id_usuario']) && isset($_COOKIE['rupe_recordar']) && isset($_COOKIE['rupe_usuario']))
       // {
        // Busca al usuario en la base de datos usando la cookie de correo
       // require_once __DIR__ . "/../modelos/registro.php";        
   // }
       // require_once __DIR__ . "/../vistas/inicio/encabezado.php";
       // require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
       // require_once __DIR__ . "/../vistas/inicio/pie.php";
    //}

   // public function Validar()
    //{
      //  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      //      //limpiar y obtener los valores de las variables de entrada
      //      $correo = isset($_POST['correo']) ? trim($_POST['correo']) : null;
      //      $contrasena = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : null;            

            //validar credenciales
      //      $usuario = $this->modelo->iniciarSesion($correo, $contrasena);

       //     if($usuario && !empty($usuario['cuenta_inactiva'])){
       //         $this->recargarLogin("Esta cuenta no esta activa. Deber registrarse");
       //         return;
       //     }

       //     if ($usuario) {
                //Para inicio de sesión correcto
       //         if (session_status() === PHP_SESSION_NONE) {
       //             session_start();
       //         }

        //        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        //        $_SESSION['correo'] = $usuario['correo_electronico'];
        //        $_SESSION['id_roles'] = $usuario['id_roles'];
                //para limpiar la sesión antes de iniciar nueva
        //        unset($_SESSION['usuario_nombre'], $_SESSION['usuario_foto'], $_SESSION['admin_nombre'], 
        //        $_SESSION['admin_foto']);               
                

        //        if ($usuario['id_roles'] == 1 || $usuario['id_roles'] === 'administrador') {                    
        //            require_once __DIR__ . "/../modelos/personal.php";
        //            $modeloPersonal = new Personal();
        //            $administrador = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);

        //            if($administrador){
                        //Verificar que esten sus datos registrados
        //                $_SESSION['admin_nombre'] = trim($administrador['nombre_usuario'] . '' . $administrador['ap_paterno'] . '' . $administrador['ap_materno']);
        //                $_SESSION['admin_foto'] = !empty($administrador['foto']) ? $administrador['foto'] : '/RUPE/assets/fotos/avatar-de-perfil.png';

        //                header("Location: /RUPE/index.php?c=perfiladministrador&a=Inicio");
        //                exit();
        //            } else{
                        //Si es su primer ingreso va directo al formulario
        //                header("Location: /RUPE/controladores/administrador/personaladmin.php");
        //                exit();
        //            }
                    
        //        } elseif ($usuario['id_roles'] == 2 || $usuario['id_roles'] === 'usuario') {
        //            require_once __DIR__ . "/../modelos/personal.php";
        //            $modeloPersonal = new Personal();
        //            $datosUsuario = $modeloPersonal->obtenerDatosPerfil($usuario['id_usuario']);

        //            if ($datosUsuario) {
        //                $_SESSION['usuario_nombre'] = trim (
        //                    ($datosUsuario['nombre_usuario'] ?? ''). ' ' .
        //                    ($datosUsuario['ap_paterno'] ?? ''). ' ' . 
        //                    ($datosUsuario['ap_materno'] ?? '')
        //                );
        //                $_SESSION['usuario_foto'] = !empty($datosUsuario['foto'])
        //                ? $datosUsuario['foto']
        //                : '/RUPE/assets/fotos/avatar-de-perfil.png';
        //            }
        //            header("Location: index.php?c=perfilusuario&a=Inicio");
        //            exit();
        //        } else {
        //            $this->recargarLogin("Error: El rol no es válido");
        //            return;
        //        }
        //    } else {
        //        $this->recargarLogin("El correo o la contraseña son incorrectos");
        //    }
        //}
    //}   
    
    //private function recargarLogin($error)
   // {
    //    require_once __DIR__ . "/../vistas/inicio/encabezado.php";
    //    require_once __DIR__ . "/../vistas/formularios/iniciarsesion.php";
    //    require_once __DIR__ . "/../vistas/inicio/pie.php";
    //}
//}




