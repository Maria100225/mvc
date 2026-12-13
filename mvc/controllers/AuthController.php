<?php
require_once __DIR__ . '/../models/Auth.php';

class AuthController {
    public function login(){
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $auth = new Auth();

            if ($auth->login($_POST["email"], $_POST["password"])) {
                header('location:index.php');
            } else {
                $mensajeError ="Las credenciales no son correctas";   
            }
        }
        include __DIR__ . '/../views/web/login.php';
    }

    public function logout(){
        Auth::logout();
        header('location:index.php?opc=auth/login');
    }
}
?>