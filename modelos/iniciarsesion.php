<?php

require_once __DIR__ . "/BasedeDatos.php";

class IniciarSesion
{
    private $pdo;
    

    public function __construct()
    { //metodo para ingresar a las tablas de la base de datos
        $this->pdo = BasedeDatos::conectar();        
    }

    public function iniciarSesion($correo, $contrasena)
    {
        try {
            // Se prepara la consulta SQL para verificar el correo y la contraseña
            $sql = "SELECT id_usuario, id_roles, correo_electronico, contrasena, estatus 
            FROM usuarios WHERE correo_electronico = :correo 
            LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':correo', $correo);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            //revisar que existe usuario y contraseña
            if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                //Se valida la contraseña pero se revisa el estatus
                if (isset($usuario['estatus']) && (int)$usuario['estatus'] === 0) {
                    return ['cuenta_inactiva' => true];
                }                
                return $usuario;
            }
            // Credenciales incorrectas
            return false;
        } catch (PDOException $e) {
            // Registrar logs en la carpeta designada para ello
             error_log("[" . date('Y-m-d H:i:s') . "] [INICIAR SESION] " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/error_log.txt');
            return false;
        }
    }
}





    