<?php

require_once __DIR__ . "/BasedeDatos.php";

class Localizacion
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::conectar();
    }

    // 1. Obtener los datos básicos de la mascota del reporte escaneado (sin exponer datos privados del dueño)
    public function obtenerReportePorFolio($id_reporte)
    {
        try {
            $sql = "SELECT r.id_reporte, r.id_mascota, r.id_colonia, r.estado_reporte, r.estatus AS estatus_reporte, 
            r.foto AS foto_reporte, m.nombre AS nombre_mascota, m.color, m.tamano, m.sena_particular, m.foto AS foto_mascota,
                           rz.nom_raza, esp.nom_especie, sm.sexos, col.nombre_col AS nombre_colonia, alc.alcaldia_mpio AS nombre_municipio
                    FROM reportes r
                    LEFT JOIN mascotas m ON r.id_mascota = m.id_mascota
                    LEFT JOIN catalogos cat ON m.id_catalogos = cat.id_catalogo
                    LEFT JOIN razas rz ON cat.id_razas = rz.id_raza
                    LEFT JOIN especies esp ON rz.id_especie = esp.id_especie
                    LEFT JOIN sexos_mascota sm ON m.id_sexos = sm.id_sexo_masc
                    LEFT JOIN colonias col ON r.id_colonia = col.id_colonia
                    LEFT JOIN codigos_postales cp ON col.id_codigos = cp.id_codigo
                    LEFT JOIN alcaldias alc ON cp.id_alcaldias = alc.id_alcaldia
                    WHERE r.id_reporte = :id_reporte AND r.tipo_reporte = 'extraviado' AND r.estatus IN (0, 1)
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_reporte' => $id_reporte]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] [LOCALIZACION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return null;
        }
    }

    //Registra la ficha de localización enviada por el ciudadano invitado
    public function registrarLocalizacionInvitado($id_reporte_padre, $id_mascota, $id_colonia, $nombre_invitado, $telefono_invitado, $calle, $en_resguardo, $foto, $comentarios)
    {
        try {
            $sql = "INSERT INTO reportes (
                        tipo_reporte, id_reporte_padre, id_usuario, id_mascota, id_colonia,
                        nombre_invitado, telefono_invitado, en_resguardo,
                        calle, foto, fecha, hora, comentarios, estado_reporte, codigo_qr, estatus
                    ) VALUES (
                        'localizado', :id_reporte_padre, NULL, :id_mascota, :id_colonia,
                        :nombre_invitado, :telefono_invitado, :en_resguardo,
                        :calle, :foto, :fecha, :hora, :comentarios, 'activo', '', 1
                    )";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_reporte_padre'  => !empty($id_reporte_padre) ? $id_reporte_padre : null,
                ':id_mascota'        => !empty($id_mascota) ? $id_mascota : null,
                ':id_colonia'        => !empty($id_colonia) ? $id_colonia : null,
                ':nombre_invitado'   => !empty($nombre_invitado) ? $nombre_invitado : null,
                ':telefono_invitado' => !empty($telefono_invitado) ? $telefono_invitado : null,
                ':en_resguardo'      => (int)$en_resguardo,
                ':calle'             => $calle,
                ':foto'              => $foto,
                ':fecha'             => date('Y-m-d'),
                ':hora'              => date('H:i:s'),
                ':comentarios'       => $comentarios
            ]);
        } catch (PDOException $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] [LOCALIZACION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return false; //se utiliza en metodos para guardar, actualizar o eliminar para que el controlador entra al "else" y muestre la alerta de error
        }
    }
    // 3. Listar todas las mascotas reportadas como localizadas en el muro público
    public function obtenerMascotasLocalizadas()
    {
        try {
            $sql = "SELECT r.id_reporte, r.id_reporte_padre, r.calle, r.en_resguardo, 
                           r.foto AS foto_avistamiento, r.fecha, r.hora, r.comentarios,
                           rp.estado_reporte AS estado_padre,
                           rp.foto AS foto_reporte_padre,
                           m.nombre AS nombre_mascota, m.color, m.tamano, m.sena_particular, m.foto AS foto_mascota,
                           rz.nom_raza, esp.nom_especie, sm.sexos,
                           col.nombre_col AS nombre_colonia, alc.alcaldia_mpio AS nombre_municipio
                    FROM reportes r
                    LEFT JOIN reportes rp ON r.id_reporte_padre = rp.id_reporte
                    LEFT JOIN mascotas m ON r.id_mascota = m.id_mascota
                    LEFT JOIN catalogos cat ON m.id_catalogos = cat.id_catalogo
                    LEFT JOIN razas rz ON cat.id_razas = rz.id_raza
                    LEFT JOIN especies esp ON rz.id_especie = esp.id_especie
                    LEFT JOIN sexos_mascota sm ON m.id_sexos = sm.id_sexo_masc
                    LEFT JOIN colonias col ON r.id_colonia = col.id_colonia
                    LEFT JOIN codigos_postales cp ON col.id_codigos = cp.id_codigo
                    LEFT JOIN alcaldias alc ON cp.id_alcaldias = alc.id_alcaldia
                    WHERE r.tipo_reporte = 'localizado' 
                    AND r.estatus = 1    -- con ello se limita a que las tarjetas a verse sean solo las de resguardo
                    AND r.en_resguardo = 1  -- y se ocultan las que sean de avistamiento
                    AND COALESCE(r.estado_reporte, 'activo') = 'activo'                    
                    GROUP BY r.id_reporte 
                    ORDER BY r.id_reporte DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] [LOCALIZACION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return []; // este se utiliza para metodos que devuelven varias filas lo que permite recibir un arreglo vacío y no marca error
        }
    }
    //Valida el folio ingresado por el dueño para revelar teléfono y datos exactos de contacto
    public function validarFolioParaContacto($id_avistamiento, $folio_ingresado)
    {
        try {
            // Extraer solo los dígitos (por si el dueño escribe "RUPE-0003" o solo "3")
            $numeroFolio = (int) preg_replace('/[^0-9]/', '', $folio_ingresado);
            if ($numeroFolio <= 0) {
                return null; //este se usa cuando solo se busca un registro
            }

            // Verifica que el folio exista como reporte de extravío activo, 
            //se agrega COALESCE para evitar confirmar dos veces un reporte cerrado
            $sqlCheck = "SELECT id_reporte FROM reportes 
                         WHERE id_reporte = :folio 
                         AND tipo_reporte = 'extraviado' 
                         AND estatus = 1
                         AND COALESCE(estado_reporte, 'activo') = 'activo' 
                         LIMIT 1";
            $stmtCheck = $this->pdo->prepare($sqlCheck);
            $stmtCheck->execute([':folio' => $numeroFolio]);

            if (!$stmtCheck->fetchColumn()) {
                return null;
            }

            // Devuelve los datos privados de contacto del ciudadano que localizó a la mascota
            $sql = "SELECT r.id_reporte, r.nombre_invitado, r.telefono_invitado, r.calle, r.en_resguardo, r.comentarios, r.fecha, r.hora,
                           col.nombre_col AS nombre_colonia, alc.alcaldia_mpio AS nombre_municipio
                    FROM reportes r
                    LEFT JOIN colonias col ON r.id_colonia = col.id_colonia
                    LEFT JOIN codigos_postales cp ON col.id_codigos = cp.id_codigo
                    LEFT JOIN alcaldias alc ON cp.id_alcaldias = alc.id_alcaldia
                    WHERE r.id_reporte = :id_avistamiento 
                    AND r.tipo_reporte = 'localizado' 
                    AND r.estatus = 1
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_avistamiento' => $id_avistamiento]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] [LOCALIZACION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return null;
        }
    }
    //Marca como recuperado tanto el folio del dueño como vincula el avistamiento
    public function confirmarRecuperacionPorFolio($id_avistamiento, $folio_ingresado)
    {
        try {
            $numeroFolio = (int) preg_replace('/[^0-9]/', '', $folio_ingresado);
            if ($numeroFolio <= 0 || !$id_avistamiento) {
                return false;
            }

            //Verificar que el folio exista como reporte de extravío activo
            //se agregar COALESCE para evitar se confirme dos vecer un reporte cerrado
            $sqlCheck = "SELECT id_reporte FROM reportes 
                         WHERE id_reporte = :folio 
                         AND tipo_reporte = 'extraviado' 
                         AND estatus = 1 
                         AND COALESCE(estado_reporte, 'activo') = 'activo' 
                         LIMIT 1";
            $stmtCheck = $this->pdo->prepare($sqlCheck);
            $stmtCheck->execute([':folio' => $numeroFolio]);
            if (!$stmtCheck->fetchColumn()) {
                return false;
            }

            //Actualizar el reporte original del dueño a 'recuperado'
            $sqlPadre = "UPDATE reportes 
            SET estatus = 0, 
            estado_reporte = 'recuperado' 
                         WHERE id_reporte = :folio AND tipo_reporte = 'extraviado'";
            $stmtPadre = $this->pdo->prepare($sqlPadre);
            $stmtPadre->execute([':folio' => $numeroFolio]);

            //Vincula el avistamiento al reporte del dueño para que en el muro salga 'RECUPERADA'
            $sqlHijo = "UPDATE reportes 
                        SET id_reporte_padre = :folio, 
                            estado_reporte = 'recuperado',
                            estatus = 0 
                        WHERE id_reporte = :id_avistamiento 
                        AND tipo_reporte = 'localizado'";
            $stmtHijo = $this->pdo->prepare($sqlHijo);
            return $stmtHijo->execute([
                ':folio'           => $numeroFolio,
                ':id_avistamiento' => $id_avistamiento
            ]);
        } catch (PDOException $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] [LOCALIZACION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return false;
        }
    }
}
