<?php

require_once __DIR__ . "/BasedeDatos.php";

class Recuperar
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::conectar();
    }

    // 1. Verifica que el correo exista y tenga cuenta activa, y guarda el código temporal (15 min)
    public function generarCodigoRecuperacion($correo, $codigo)
    {
        try {
            $sql = "SELECT id_usuario FROM usuarios WHERE correo_electronico = :correo AND estatus = 1 LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':correo' => $correo]);
            $id_usuario = $stmt->fetchColumn();

            if (!$id_usuario) {
                return false;
            }

            // Guarda el código con vigencia de 15 minutos desde la hora actual de MySQL
            $sqlUpd = "UPDATE usuarios 
                       SET codigo_recuperacion = :codigo, 
                           codigo_expira = DATE_ADD(NOW(), INTERVAL 15 MINUTE) 
                       WHERE id_usuario = :id";
            $stmtUpd = $this->pdo->prepare($sqlUpd);
            return $stmtUpd->execute([
                ':codigo' => $codigo,
                ':id'     => $id_usuario
            ]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [RECUPERAR CONTRASENA] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return false;
        }
    }

    // 2. Valida que el código ingresado coincida y no haya expirado, y actualiza la contraseña
    public function restablecerContrasena($correo, $codigo, $nuevaContrasena)
    {
        try {
            $sql = "SELECT id_usuario 
                    FROM usuarios 
                    WHERE correo_electronico = :correo 
                      AND codigo_recuperacion = :codigo 
                      AND codigo_expira >= NOW() 
                      AND estatus = 1 
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':correo' => $correo,
                ':codigo' => $codigo
            ]);
            $id_usuario = $stmt->fetchColumn();

            if (!$id_usuario) {
                return false;
            }

            $hashNuevo = password_hash($nuevaContrasena, PASSWORD_DEFAULT);

            // Actualiza contraseña y limpia el código de un solo uso
            $sqlUpd = "UPDATE usuarios 
                       SET contrasena = :contrasena, 
                           codigo_recuperacion = NULL, 
                           codigo_expira = NULL 
                       WHERE id_usuario = :id";
            $stmtUpd = $this->pdo->prepare($sqlUpd);
            return $stmtUpd->execute([
                ':contrasena' => $hashNuevo,
                ':id'         => $id_usuario
            ]);
        } catch (PDOException $e) {
             error_log("[" . date('Y-m-d H:i:s') . "] [RECUPERAR CONTRASENA] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return false;
        }
    }
}
