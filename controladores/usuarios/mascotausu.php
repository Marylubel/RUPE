<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../modelos/usuarios/mascotausu.php";

class MascotausuControlador
{
    private $modelo;    

    public function __construct()
    {
        $this->modelo = new Mascotausu();        
    }

    public function sinCache()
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

        $listaEspecies = $this->modelo->obtenerEspecies();
        $listaSexos    = $this->modelo->obtenerSexos();

        //Identificando a la mascota por id para su modificación
        $mascota = null;
        if (!empty($_GET['id'])) {
            $id_mascota = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $mascota = $this->modelo->obtenerMascotaPorId($id_mascota, $_SESSION['id_usuario']);
        }

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/mascota.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    public function listar()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $this->sinCache();

        $misMascotas = $this->modelo->obtenerMascotasPorUsuario($_SESSION['id_usuario']);

        require_once __DIR__ . "/../../vistas/inicio/encabezadoingreso.php";
        require_once __DIR__ . "/../../vistas/usuarios/mismascotas.php";
        require_once __DIR__ . "/../../vistas/inicio/pie.php";
    }

    public function eliminar()
    {
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
            exit();
        }
        $id_mascota = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id_mascota && $this->modelo->eliminarMascota($id_mascota, $_SESSION['id_usuario'])) {
            $_SESSION['aviso_modal'] = [
                'titulo' => 'Mascota eliminada',
                'mensaje' => 'La mascota se elimino correctamente.',
                'tipo' => 'warning'
            ];
            
        } else {
            $_SESSION['aviso_modal'] = [
                'titulo' => 'Error',
                'mensaje' => 'No se elimino la mascota correctamente.',
                'tipo' => 'warning'
            ];            
        }
        header("Location: /RUPE/controladores/usuarios/mascotausu.php?accion=listar");
        exit();
    }

    public function procesarAjax()
    {
        header('Content-Type: application/json; charset=utf-8');
        $action = $_GET['action'] ?? '';

        $this->sinCache();

        if ($action === 'getRazas') {
            $id_especie = filter_input(INPUT_GET, 'id_especie', FILTER_VALIDATE_INT);
            echo json_encode($this->modelo->obtenerRazasPorEspecie($id_especie), JSON_UNESCAPED_UNICODE);
        }
        exit();
    }

    public function guardar()
    {
        //En caso de que expire la sesión
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_usuario = $_SESSION['id_usuario'] ?? null;

            if (!$id_usuario) {
                header("Location: /RUPE/index.php?c=iniciarsesion&a=Inicio");
                exit();
            }
            //valida si el archivo supera el tamaño permitido de 2MB
            if (empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
                $_SESSION['error_foto'] = "El tamaño del archivo supera el límite permitido de 2MB.";
                header("Location: /RUPE/controladores/usuarios/mascotausu.php");
                exit();
            }

            $id_mascota      = filter_input(INPUT_POST, 'id_mascota', FILTER_VALIDATE_INT);
            $nombre          = mb_convert_case(trim($_POST['nombre'] ?? ''), MB_CASE_TITLE, 'UTF-8');
            $id_raza         = filter_input(INPUT_POST, 'id_raza', FILTER_VALIDATE_INT);
            $id_sexo         = filter_input(INPUT_POST, 'id_sexos', FILTER_VALIDATE_INT);
            $edad            = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 30]
            ]);
            $color           = $_POST['color'] ?? '';
            $tamano          = $_POST['tamano'] ?? '';
            $peso_aprox      = (isset($_POST['peso_aprox']) && $_POST['peso_aprox'] !== '') ? (float)$_POST['peso_aprox'] : null;
            $sena_particular = trim($_POST['sena_particular'] ?? '');

            $urlRetorno = $id_mascota 
                ? "/RUPE/controladores/usuarios/mascotausu.php?id={$id_mascota}" 
                : "/RUPE/controladores/usuarios/mascotausu.php";

                // Validar los datos para el servidor y evitar inyecciones de código
            $coloresPermitidos = [
                'negro', 'blanco', 'café / chocolate', 'miel / dorado / beige',
                'gris / plata', 'rojizo / canela', 'negro con blanco', 'café con blanco',
                'miel con blanco', 'negro con café (fuego)', 'atigrado', 'tricolor', 'manchado / pinto'
            ];
            $tamanosPermitidos = ['grande', 'mediano', 'pequeño'];

            //valida que no este vacio el campo y contenga unicamente letras y espacios
            if (
                $nombre === '' || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre) ||
                !$id_raza || !$id_sexo || $edad === false || $edad === null ||
                !in_array($color, $coloresPermitidos, true) ||
                !in_array($tamano, $tamanosPermitidos, true)
            ) {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Datos inválidos o incompletos',
                    'mensaje' => 'Verifica que todos los campos esten llenos y sean válidos.',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
            //validar que el mismo usuario no tenga otra mascota activa con el mismo nombre
            if ($this->modelo->existeMascota($id_usuario, $nombre, $id_mascota)) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Nombre duplicado',
                    'mensaje' => "Ya tiene una mascota registrada con el nombre \"{$nombre}\". Ingrese un nombrre diferente.",
                    'tipo' => 'warning'
                    ];
                    header("Location: {$urlRetorno}");
                    exit();
            }
            //extrae palabras que contengan vocales
            preg_match_all('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/u', $sena_particular, $coincidencias);
            $palabrasValidas = array_filter($coincidencias[0] ?? [], function ($p) {
                return preg_match('/[aeiouáéíóúü]/iu', $p);
            });
            
            if (
                $peso_aprox === false || $peso_aprox === null ||
                $sena_particular === '' || mb_strlen($sena_particular, 'UTF-8') >250 ||
                !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()\-]+$/u', $sena_particular) ||
                preg_match('/[.,;:()-]{2,}/', $sena_particular) ||
                preg_match('/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/iu', $sena_particular) || // Al menos un carácter alfanumérico
                preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/u', $sena_particular) ||
                count($palabrasValidas) < 2
            )
            {
                $_SESSION['aviso_modal'] = [
                    'titulo'  => 'Datos inválidos',
                    'mensaje' => 'Verifica el peso y las señas particulares (sin simbolos especiales).',
                    'tipo'    => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }

            //prefijo dinamico unicamente para rutas de fotos
            $prefijoWeb = (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/RUPE/') !== false) ? '/RUPE' : '';
            $rutaWebFoto = "{$prefijoWeb}/assets/fotos/Mascota.jpg";
            
            //conservar la foto vigente si está editando            
            $mascotaVigente = null;
            if ($id_mascota) {
                $mascotaVigente = $this->modelo->obtenerMascotaPorId($id_mascota, $id_usuario);
                if ($mascotaVigente && !empty($mascotaVigente['foto'])) {
                    $rutaWebFoto = $mascotaVigente['foto'];
                }
            }
            //Foto obligatoria cuando es registro nuevo
            $noFoto = !isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE;
            if (!$id_mascota && $noFoto) {
                $_SESSION['error_foto'] = "La foto de la mascota es obligatoria (JPG o PNG, máx. 2MB.";
                header("Location: {$urlRetorno}");
                exit();
                }
            //Verificar si se realizo algun cambio en el formulario de mascota
            if ($id_mascota && $mascotaVigente) {
                $sinCambios = (
                    $noFoto &&
                    trim((string)$mascotaVigente['nombre']) === $nombre &&
                    (int)$mascotaVigente['id_raza'] === (int)$id_raza &&
                    (int)$mascotaVigente['id_sexos'] === (int)$id_sexo &&
                    (int)$mascotaVigente['edad'] === (int)$edad &&
                    trim((string)$mascotaVigente['color']) === $color &&
                    trim((string)$mascotaVigente['tamano']) === $tamano &&
                    abs((float)$mascotaVigente['peso_aprox'] - (float)$peso_aprox) < 0.001 &&
                    trim((string)$mascotaVigente['sena_particular']) === $sena_particular
                );
                if ($sinCambios) {
                    $_SESSION['aviso_modal'] = [
                        'titulo' => 'Sin cambios',
                        'mensaje' => 'No se realizo ninguna modificación',
                        'tipo' => 'info'
                    ];
                    header("Location: /RUPE/controladores/usuarios/mascotausu.php?accion=listar");
                    exit();
                }
            }

            //Validar y subir fotografía si se selecciona archivo
            if (!$noFoto) {            
                if ($_FILES['foto']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['foto']['error'] === UPLOAD_ERR_FORM_SIZE) {
                    $_SESSION['error_foto'] = "La foto supera el tamaño máximo permitido de 2MB.";
                    header("Location: {$urlRetorno}");
                    exit();
                }

                if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                    $_SESSION['error_foto'] = "No se pudo procesar la fotografía seleccionada.";
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $rutaTemporal  = $_FILES['foto']['tmp_name'];
                $tamanoArchivo = $_FILES['foto']['size'];

                if ($tamanoArchivo > 2 * 1024 * 1024) {
                    $_SESSION['error_foto'] = "La foto supera el tamaño máximo permitido de 2MB.";
                    header("Location: {$urlRetorno}");
                    exit();
                }
                $tipoReal = '';
                if (function_exists('finfo_open')) {
                $finfo    = finfo_open(FILEINFO_MIME_TYPE);
                $tipoReal = finfo_file($finfo, $rutaTemporal);
                finfo_close($finfo);
                } else {
                    $infoImg  = @getimagesize($rutaTemporal);
                    $tipoReal = $infoImg['mime'] ?? '';
                }                

                $tiposPermitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png'                    
                ];

                if (!array_key_exists($tipoReal, $tiposPermitidos)) {
                    $_SESSION['error_foto'] = "No se aceptan archivos PDF, Word ni Excel. Solo imágenes JPG, PNG, GIF o WEBP.";
                    header("Location: {$urlRetorno}");
                    exit();
                }

                $extensionSegura   = $tiposPermitidos[$tipoReal];
                $nombreFoto        = "mascota_" . time() . "_" . uniqid() . "." . $extensionSegura;
                $directorioUploads = __DIR__ . "/../../uploads/mascotas/";

                if (!is_dir($directorioUploads)) {
                    mkdir($directorioUploads, 0755, true);
                }

                if (move_uploaded_file($rutaTemporal, $directorioUploads . $nombreFoto)) {
                    $rutaWebFoto = "{$prefijoWeb}/uploads/mascotas/" . $nombreFoto;
                } else {
                    $_SESSION['error_foto'] = "Error interno al guardar la foto de la mascota.";
                    header("Location: {$urlRetorno}");
                    exit();
                }
            }
           
            //para modificar datos de la mascota
            if ($id_mascota) {
                $resultado = $this->modelo->modificarMascota(
                    $id_mascota,
                    $id_usuario,
                    $id_raza,
                    $id_sexo,
                    $nombre,
                    $edad,
                    $color,
                    $rutaWebFoto,
                    $sena_particular,
                    $tamano,
                    $peso_aprox
                );
                $mensaje = "¡Datos actualizados correctamente!";
            } else {
                $resultado = $this->modelo->registrarMascota(
                    $id_usuario,
                    $id_raza,
                    $id_sexo,
                    $nombre,
                    $edad,
                    $color,
                    $rutaWebFoto,
                    $sena_particular,
                    $tamano,
                    $peso_aprox
                );
                $mensaje = "¡Mascota registrada correctamente en RUPE!";
            }
            //se imprime el mensaje dinamicamente
            if ($resultado) {
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Éxito',
                    'mensaje' => $mensaje,
                    'tipo' => 'success'
                ];
                
                header("Location: /RUPE/controladores/usuarios/mascotausu.php?accion=listar");
                exit();
            } else {                
                $_SESSION['aviso_modal'] = [
                    'titulo' => 'Error',
                    'mensaje' => 'Error al procesar datos de la mascota.',
                    'tipo' => 'warning'
                ];
                header("Location: {$urlRetorno}");
                exit();
            }
        }
    }
}
//proteccion para evitar doble ejecución si entra por el index
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $controlador = new MascotausuControlador();

if (isset($_GET['action'])) {
    $controlador->procesarAjax();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'listar') {
    $controlador->listar();
} elseif (isset($_GET['accion']) && $_GET['accion'] === 'eliminar') {
    $controlador->eliminar();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->guardar();
} else {
    $controlador->Inicio();
}
}