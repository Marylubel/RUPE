<?php

require_once __DIR__ . "/../BasedeDatos.php";

class Reporteusu
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::conectar();
    }

    //Obtener mascotas activas del usuario con todos sus detalles
    public function obtenerMascotasUsuario($id_usuario)
    {
        try {
            $sql = "SELECT m.*, s.sexos, r.nom_raza, e.nom_especie
                    FROM mascotas m
                    LEFT JOIN sexos_mascota s ON m.id_sexos = s.id_sexo_masc
                    LEFT JOIN catalogos c ON m.id_catalogos = c.id_catalogo
                    LEFT JOIN razas r ON c.id_razas = r.id_raza
                    LEFT JOIN especies e ON r.id_especie = e.id_especie
                    WHERE m.id_usuario = :id_usuario AND m.estatus = 1
                    ORDER BY m.nombre ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_usuario' => $id_usuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return [];
        }
    }

    //Registrar reporte de extravío y devolver el id_reporte generado (Folio único)
    public function registrarReporteExtravio($id_usuario, $id_mascota, $id_colonia, $calle, $entre_calle, $y_calle, $foto, $fecha, $hora, $comentarios)
    {
        try {
            $sql = "INSERT INTO reportes (
                        tipo_reporte, id_usuario, id_mascota, id_colonia, 
                        calle, entre_calle, y_calle, foto, fecha, hora, 
                        comentarios, estado_reporte, codigo_qr, estatus
                    ) VALUES (
                        'extraviado', :id_usuario, :id_mascota, :id_colonia, 
                        :calle, :entre_calle, :y_calle, :foto, :fecha, :hora, 
                        :comentarios, 'activo', '', 1
                    )";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_usuario'  => $id_usuario,
                ':id_mascota'  => $id_mascota,
                ':id_colonia'  => !empty($id_colonia) ? $id_colonia : null,
                ':calle'       => $calle,
                ':entre_calle' => $entre_calle,
                ':y_calle'     => $y_calle,
                ':foto'        => $foto,
                ':fecha'       => $fecha,
                ':hora'        => $hora,
                ':comentarios' => $comentarios
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
             return false;
        }
    }

    //Guardar la URL del Código QR generada para ese folio
    public function actualizarCodigoQR($id_reporte, $ruta_qr)
    {
        try {
            $sql = "UPDATE reportes SET codigo_qr = :codigo_qr WHERE id_reporte = :id_reporte";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':codigo_qr' => $ruta_qr, ':id_reporte' => $id_reporte]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return false;
        }
    }

    //Obtener los datos completos del reporte tanto de activos y recuperados, excluye eliminados
    public function obtenerDetalleReporte($id_reporte)
    {
        try {
            $sql = "SELECT r.*, 
                           m.nombre AS nombre_mascota, m.edad, m.color, m.tamano, m.peso_aprox, m.sena_particular, m.foto AS foto_mascota,
                           rz.nom_raza, esp.nom_especie, sm.sexos,
                           col.nombre_col AS nombre_colonia, 
                           cp.codigo_postal,
                           alc.id_alcaldia, 
                           alc.alcaldia_mpio AS nombre_municipio,
                           est.id_estado, 
                           est.nombre_edo AS nombre_estado                           
                    FROM reportes r
                    LEFT JOIN mascotas m ON r.id_mascota = m.id_mascota
                    LEFT JOIN catalogos cat ON m.id_catalogos = cat.id_catalogo
                    LEFT JOIN razas rz ON cat.id_razas = rz.id_raza
                    LEFT JOIN especies esp ON rz.id_especie = esp.id_especie
                    LEFT JOIN sexos_mascota sm ON m.id_sexos = sm.id_sexo_masc
                    LEFT JOIN colonias col ON r.id_colonia = col.id_colonia
                    LEFT JOIN codigos_postales cp ON col.id_codigos = cp.id_codigo
                    LEFT JOIN alcaldias alc ON cp.id_alcaldias = alc.id_alcaldia
                    LEFT JOIN estados est ON alc.id_estados = est.id_estado                   
                    WHERE r.id_reporte = :id_reporte 
                    AND r.estatus IN (0, 1)
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_reporte' => $id_reporte]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
             return false;
        }
    }
        //Listar todos los reportes activos del usuario tanto activos como recuperados
    public function obtenerReportesUsuario($id_usuario)
    {
        try {
            $sql = "SELECT r.*, 
                           m.nombre AS nombre_mascota, m.foto AS foto_mascota,
                           rz.nom_raza, esp.nom_especie,
                           col.nombre_col AS nombre_colonia, alc.alcaldia_mpio AS nombre_municipio
                    FROM reportes r
                    LEFT JOIN mascotas m ON r.id_mascota = m.id_mascota
                    LEFT JOIN catalogos cat ON m.id_catalogos = cat.id_catalogo
                    LEFT JOIN razas rz ON cat.id_razas = rz.id_raza
                    LEFT JOIN especies esp ON rz.id_especie = esp.id_especie
                    LEFT JOIN colonias col ON r.id_colonia = col.id_colonia
                    LEFT JOIN codigos_postales cp ON col.id_codigos = cp.id_codigo
                    LEFT JOIN alcaldias alc ON cp.id_alcaldias = alc.id_alcaldia
                    WHERE r.id_usuario = :id_usuario 
                    AND r.tipo_reporte = 'extraviado'
                    AND r.estatus IN (0, 1) 
                    ORDER BY r.estatus DESC, r.fecha DESC, r.hora DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_usuario' => $id_usuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return [];
        }
    }

    // Modificar los datos de un reporte existente activo
    public function modificarReporteExtravio($id_reporte, $id_usuario, $id_mascota, $id_colonia, $calle, $entre_calle, $y_calle, $foto, $fecha, $hora, $comentarios)
    {
        try {
            $sql = "UPDATE reportes SET 
                        id_mascota  = :id_mascota,
                        id_colonia  = :id_colonia,
                        calle       = :calle,
                        entre_calle = :entre_calle,
                        y_calle     = :y_calle,
                        foto        = COALESCE(:foto, foto),
                        fecha       = :fecha,
                        hora        = :hora,
                        comentarios = :comentarios
                    WHERE id_reporte = :id_reporte AND id_usuario = :id_usuario
                    AND estatus = 1 
                    AND COALESCE(estado_reporte, 'activo') = 'activo'";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_mascota'  => $id_mascota,
                ':id_colonia'  => !empty($id_colonia) ? $id_colonia : null,
                ':calle'       => $calle,
                ':entre_calle' => $entre_calle,
                ':y_calle'     => $y_calle,
                ':foto'        => $foto,
                ':fecha'       => $fecha,
                ':hora'        => $hora,
                ':comentarios' => $comentarios,
                ':id_reporte'  => $id_reporte,
                ':id_usuario'  => $id_usuario
            ]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return false;
        }
    }

    //Cambiar estatus entre 'activo' (extraviado) y 'recuperado' (localizado)
    public function cambiarEstadoReporte($id_reporte, $id_usuario, $estado)
    {
        try {
            //normalizar valores permitidos
            $esRecuperado = ($estado === 'recuperado');
            $estatus = $esRecuperado ? 0 : 1;
            $estadoReporte = $esRecuperado ? 'recuperado' :  'activo';

            $sql = "UPDATE reportes SET estatus = :estatus, estado_reporte = :estado_reporte 
                    WHERE id_reporte = :id_reporte AND id_usuario = :id_usuario
                    AND estatus IN (0, 1)"; 
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':estatus'     => $estatus,
                ':estado_reporte' => $estadoReporte,
                ':id_reporte' => $id_reporte,
                ':id_usuario' => $id_usuario
            ]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return false;
        }
    }

    //Eliminar reporte (borrado lógico)
    public function eliminarReporte($id_reporte, $id_usuario)
    {
        try {
            $sql = "UPDATE reportes 
            SET estatus = 2
            WHERE id_reporte = :id_reporte AND id_usuario = :id_usuario";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id_reporte' => $id_reporte, ':id_usuario' => $id_usuario]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return false;
        }
    }
        //Obtener todos los reportes de localización enviados por ciudadanos para un folio específico
    public function obtenerAvisosLocalizacion($id_reporte_padre)
    {
        try {
            $sql = "SELECT id_reporte, nombre_invitado, telefono_invitado, en_resguardo, 
                           calle, foto, fecha, hora, comentarios
                    FROM reportes
                    WHERE id_reporte_padre = :id_reporte_padre 
                      AND tipo_reporte = 'localizado' 
                      AND estatus = 1
                    ORDER BY id_reporte DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_reporte_padre' => $id_reporte_padre]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return [];
        }
    }

    //verificar si ya se tiene un reporte de extravio abierto
    public function reporteActivo ($id_mascota, $id_usuario)
    {
        try {
            $sql = "SELECT id_reporte
            FROM reportes
            WHERE id_mascota = :id_mascota
            AND id_usuario = :id_usuario
            AND tipo_reporte = 'extraviado'
            AND estatus = 1
            AND COALESCE(estado_reporte, 'activo') = 'activo'
            LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_mascota' => $id_mascota,
                ':id_usuario' => $id_usuario
            ]);
            return (bool)$stmt->fetchColumn();
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [REPORTE USUARIO] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../logs/error_log.txt');
            return false;
        }
    }
}
