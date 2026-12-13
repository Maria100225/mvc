<?php
require_once __DIR__ . '/../config/BD.php';

class Auth extends BD {
    public function __construct(){
        parent::__construct();
    }

    public function login(string $email,string $password){
        $query = "SELECT * FROM usuario WHERE email = ?";
        $usuarioExistente = $this->select( $query, [$email] );

        if ( $usuarioExistente && 
             password_verify($password, $usuarioExistente[0]['password'])
        ) {
            // Obtener roles del usuario
            $sql = "SELECT rol.nombre 
                    FROM usuario_rol JOIN rol 
                    ON usuario_rol.rol_id = rol.id
                    WHERE usuario_rol.usuario_id = ?";

            $rol = $this->select( $sql, [$usuarioExistente[0]['id']] );
           
            $_SESSION["usuario"] = [
                "nombre" => $usuarioExistente[0]["nombre"],
                "rol" => $rol[0]["nombre"],
            ];

            return true;
        }
        return false;
    }

    public static function logout(){
        session_unset();
        session_destroy();
    }

    public static function verificarRol(array $rol){
        if (
            !isset($_SESSION["usuario"]) ||
            !in_array($_SESSION["usuario"]["rol"],$rol)
            ) 
            return false;
        return true;    
    }
}
?>