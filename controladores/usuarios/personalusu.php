<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../modelos/personal.php";

class PersonalusuControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Personal();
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
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }

        $this->sinCache();

        //Para validar y se consume el permiso de un solo uso al dar click en atras y adelante
        if (empty($_SESSION['permitir_edicion'])) {
            header("Location: /RUPE/index.php?c=perfilusuario&a=Inicio");
            exit();
        }
        unset($_SESSION['permitir_edicion']);

        $rol = 'usuario';
        // Carga dinámica de estados directo desde la BD para la vista
        $listaEstados = $this->modelo->obtenerEstados() ?? [];

        //Se recuperan los datos del perfil del usuario para mostrarlos en la vista.        
        $perfil = $this->modelo->obtenerDatosPerfil($_SESSION['id_usuario']);

        if ($perfil) {
            $_SESSION['usuario_nombre'] = trim(
                ($perfil['nombre_usuario'] ?? '') . ' ' .
                    ($perfil['ap_paterno'] ?? '') . ' ' .
                    ($perfil['ap_materno'] ?? '')
            );
            $fotoGuardada = !empty($perfil['foto']) 
            ? '/RUPE/' . ltrim(str_replace('/RUPE/', '/', $perfil['foto']), '/')
             : '/RUPE/assets/fotos/avatar-de-perfil.png';
            $_SESSION['usuario_foto'] = $fotoGuardada;
        }
        $listaMunicipios = [];
        $listaColonias = [];

        if (!empty($perfil['id_estado'])) {
            $listaMunicipios = $this->modelo->obtenerMunicipiosPorEstado($perfil['id_estado']) ?? [];
        }
        if (!empty($perfil['alcaldia_mpio'])) {
            $listaColonias = $this->modelo->obtenerColoniasPorAlcaldias($perfil['alcaldia_mpio']) ?? [];
        }

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/personal.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    // Gestiona las respuestas JSON 
    public function procesarPeticionesAjax()
    {
        //limpia cualquier salto de línea, espacio o error antes del servidor
        if (ob_get_length()) ob_clean();
        //Respuestas JSON 
        header('Content-Type: application/json; charset=utf-8');

        //validar sesión activa
        if (!isset($_SESSION['id_usuario'])) {
            echo json_encode([]);
            exit;
        }

        $action = $_GET['action'] ?? '';

        //Obtener municipios, códigos postales y colonias según la selección del usuario
        if ($action === 'getMunicipios') {
            $estado_id = filter_input(INPUT_GET, 'estado_id', FILTER_VALIDATE_INT);
            echo json_encode($this->modelo->obtenerMunicipiosPorEstado($estado_id), JSON_UNESCAPED_UNICODE);
        } elseif ($action === 'getColoniasPorCP') {
            $cp = preg_replace('/[^0-9]/', '', $_GET['cp'] ?? ''); // Elimina cualquier carácter que no sea dígito            
            echo json_encode($this->modelo->obtenerColoniasPorCP($cp), JSON_UNESCAPED_UNICODE);
        } elseif ($action === 'getColoniasPorAlcaldia') {
            $nombre_alcaldia = $_GET['alcaldia_nombre'] ?? $_GET['nombre_alcaldia'] ?? '';
            echo json_encode($this->modelo->obtenerColoniasPorAlcaldias($nombre_alcaldia), JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    public function editar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_usuario = $_SESSION['id_usuario'] ?? null;
            if (!$id_usuario) {
                header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
                exit();
            }

            $this->sinCache();
            //regresa al formulario para su modificación
            $regresarFormulario = function () {
                $_SESSION['permitir_edicion'] = true;
                header("Location: /RUPE/index.php?c=personalusu&a=Inicio");
                exit();
            };

            //se agrega mb_convert_case para convertir lo ingresado en Mayuscula inicial
            //y minuscula en el resto del dato. Con la finalidad de que se vea unificado el ingreso de datos
            $nombre = mb_convert_case(trim($_POST['nombre'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $ap_pat = mb_convert_case(trim($_POST['appaterno'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $ap_mat = mb_convert_case(trim($_POST['apmaterno'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            //Para curp, numero interior y exterior siempre en mayuscula
            $curp = mb_strtoupper(trim($_POST['curp'] ?? ''), 'UTF-8');
            $telefono = $_POST['telefono'] ?? '';
            $ocupacion = $_POST['ocupacion'] ?? '';
            $genero = $_POST['sexo'] ?? '';

            //validar que la edad sea positiva
            $edad = filter_input(
                INPUT_POST,
                'edad',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 18, 'max_range' => 99]]
            ) ?: null;

            $calle = mb_convert_case(trim($_POST['calle'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            if (
                $calle !== '' && (
                    !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.]+$/u', $calle) ||
                    preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{4,}/iu', $calle) ||
                    preg_match('/\.{2,}/', $calle) ||
                    preg_match('/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/u', $calle)
                )
            ) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Calle inválida',
                    'mensaje' => 'Verifica el nombre de la calle',
                    'tipo' => 'warning'
                ];
                $regresarFormulario();
            }

            $numint = mb_strtoupper(trim($_POST['numint'] ?? ''), 'UTF-8');
            $numext = mb_strtoupper(trim($_POST['numext'] ?? ''), 'UTF-8');

            // Recibe los datos de colonia y codigo postal
            $colonia_nombre = $_POST['colonia_nombre'] ?? '';
            $codigo_postal = trim($_POST['codigo_postal'] ?? $_POST['codigo_id'] ?? '');

            //Valida el código postal en el servidor para evitar que se envíen datos incorrectos
            if ($codigo_postal !== '' && !preg_match('/^\d{5}$/', $codigo_postal)) {
                $_SESSION['error_perfil'] = "Código postal inválido";
                $regresarFormulario();
            }

            //Verificar que el usuario tiene perfil            
            $perfilActual = $this->modelo->obtenerDatosPerfil($id_usuario);
            $rutaWebFoto = $perfilActual['foto'] ?? $_SESSION['usuario_foto'] ?? "/RUPE/assets/fotos/avatar-de-perfil.png";

            //validar si subió foto nueva y que sea del tamaño indicado de 2MB
            //$noFotoNueva = empty($_FILES['foto']['name']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK;
            $intentoSubirFoto = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
            if ($intentoSubirFoto && $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['error_perfil'] = "La foto supera los 2MB o no se pudo procesar.";
                $regresarFormulario();
            }
            $noFotoNueva = !$intentoSubirFoto;

            //Verifica si el formulario esta vacio al ingresar datos por primera vez
            $vacio = ($nombre === '' && $ap_pat === '' && $ap_mat === '' && $curp === '' && $telefono === ''
                && $ocupacion === '' && $genero === '' && empty($edad) && $calle === '' && $numint === '' &&
                $numext === '' && $colonia_nombre === '' && $codigo_postal === '' && $noFotoNueva);

            $normalizar = function ($valor) {
                return mb_strtolower(trim((string)$valor), 'UTF-8');
            };

            //Verifica si el perfil tenía datos y si se modificó o no
            $noCambios = false;
            if ($perfilActual && $noFotoNueva) {
                $colActual = $perfilActual['nombre_col'] ?? $perfilActual['nombre_colonia'] ?? '';
                $genActual = $perfilActual['genero'] ?? $perfilActual['sexo'] ?? '';

                $cpRawActual = trim((string)($perfilActual['codigo_postal'] ?? ''));
                $cpActual    = ($cpRawActual !== '' && $cpRawActual !== '00000') ? str_pad($cpRawActual, 5, '0', STR_PAD_LEFT) : '';
                $cpNuevo   = $codigo_postal !== '' ? str_pad($codigo_postal, 5, '0', STR_PAD_LEFT) : '';

                $edadActual = (!empty($perfilActual['edad']) && (int)$perfilActual['edad'] > 0) ? (string)(int)$perfilActual['edad'] : '';
                $edadNueva  = (!empty($edad) && (int)$edad > 0) ? (string)(int)$edad : '';

                $telActual = $perfilActual['num_telefono'] ?? $perfilActual['telefono'] ?? '';

                $noCambios = (
                    $normalizar($perfilActual['nombre_usuario'] ?? '') === $normalizar($nombre) &&
                    $normalizar($perfilActual['ap_paterno'] ?? '')     === $normalizar($ap_pat) &&
                    $normalizar($perfilActual['ap_materno'] ?? '')     === $normalizar($ap_mat) &&
                    $normalizar($perfilActual['curp'] ?? '')           === $normalizar($curp) &&
                    $normalizar($telActual) === $normalizar($telefono) &&
                    $normalizar($perfilActual['ocupacion'] ?? '')      === $normalizar($ocupacion) &&
                    $normalizar($genActual)                            === $normalizar($genero) &&
                    $edadActual                                        === $edadNueva &&
                    $normalizar($perfilActual['calle'] ?? '')          === $normalizar($calle) &&
                    $normalizar($perfilActual['num_interior'] ?? '')   === $normalizar($numint) &&
                    $normalizar($perfilActual['num_exterior'] ?? '')   === $normalizar($numext) &&
                    $normalizar($colActual)                            === $normalizar($colonia_nombre) &&
                    $cpActual                                          === $cpNuevo
                );
            }

            if ($vacio || $noCambios) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Sin cambios',
                    'mensaje' => 'No se actualizo información en tu perfil',
                    'tipo' => 'warning'
                ];
                header("Location: /RUPE/index.php?c=perfilusuario&a=Inicio");
                exit();
            }
            if (!$noFotoNueva) {

                $rutaTemporal = $_FILES['foto']['tmp_name'];
                $tamanoArchivo = $_FILES['foto']['size'];

                if ($tamanoArchivo > 2 * 1024 * 1024) {
                    $_SESSION['error_perfil'] = "La foto supera los 2MB";
                    $regresarFormulario();
                }
                $tipoReal = '';
                if (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);  //respaldo en caso que en el hosting este desactivada la extensión fileinfo de PHP
                    $tipoReal = finfo_file($finfo, $rutaTemporal); //se obtiene el tipo MIME real de la imagen para evitar se suban archivos renombrados como .jpg
                    finfo_close($finfo);
                } else {                                     //**revisar que hace este codigo */
                    $infoImg = @getimagesize($rutaTemporal);
                    $tipoReal = $infoImg['mime'] ?? '';
                }

                $mbPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

                if (!array_key_exists($tipoReal, $mbPermitidos)) {
                    $_SESSION['error_perfil'] = "Formato no válido, solo imagenes JPG o PNG";
                    $regresarFormulario();
                }
                $extensionSegura = $mbPermitidos[$tipoReal];
                $nombreFoto = "user_" . $id_usuario . "_" . time() . "." . $extensionSegura;

                //establece donde se guarda la imagen                
                $directorioUploads = __DIR__ . "/../../uploads/usuarios/";

                if (!is_dir($directorioUploads)) {
                    @mkdir($directorioUploads, 0755, true);
                }
                //para detectar la si la raiz esta en localhost o en el hosting
                $prefijoWeb = (strpos($_SERVER['SCRIPT_NAME'], '/RUPE/') !== false) ? '/RUPE' : '';

                //Se establece la carpeta destino para la foto de perfil del usuario                
                if (move_uploaded_file($rutaTemporal, $directorioUploads . $nombreFoto)) {
                    $rutaWebFoto = $prefijoWeb . "/uploads/usuarios/" . $nombreFoto;
                } else {
                    $_SESSION['error_perfil'] = "Error al subir la foto";
                    $regresarFormulario();
                }
            }
            $resultado = $this->modelo->guardarModificarDatos(
                $id_usuario,
                $nombre,
                $ap_pat,
                $ap_mat,
                $curp,
                $telefono,
                $calle,
                $numint,
                $numext,
                $edad,
                $genero,
                $ocupacion,
                $rutaWebFoto,
                $colonia_nombre,
                $codigo_postal
            );

            if ($resultado) {
                $_SESSION['usuario_nombre'] = trim($nombre . " " . $ap_pat . " " . $ap_mat);
                $_SESSION['usuario_foto'] = $rutaWebFoto;
                $_SESSION['aviso_modal'] = [
                    'titulo' => '¡Guardado!',
                    'mensaje' => 'Tus datos se guardaron corrrectamente',
                    'tipo' => 'success'
                ];
                header("Location: /RUPE/index.php?c=perfilusuario&a=Inicio");
                exit();
            } else {
                $_SESSION['error_perfil'] = "Error al guardar en la base de datos";
                $regresarFormulario();
            }
        }
    }
    public function eliminar()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $id_usuario = $_SESSION['id_usuario'];

        if ($this->modelo->borradoLogicoPerfil($id_usuario)) {

            //se hace un borrado de datos mostrados en el formulario
            unset($_SESSION['usuario_nombre'], $_SESSION['usuario_foto']);
            $_SESSION['aviso_modal'] = [
                'titulo' => 'Datos eliminados',
                'mensaje' => 'Tus datos han sido borrados.',
                'tipo' => 'warning'
            ];
            header("Location: /RUPE/index.php?c=perfilusuario&a=Inicio");
            exit();
        }
    }
}
//se ejecuta cuando se llama directamente al archivo no cuando se llama por index.php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $controlador = new PersonalusuControlador();

    if (isset($_GET['action'])) {
        $controlador->procesarPeticionesAjax();
    } elseif (isset($_GET['accion']) && $_GET['accion'] === 'eliminar') {
        $controlador->eliminar();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controlador->editar();
    } else {
        $controlador->Inicio();
    }
}
