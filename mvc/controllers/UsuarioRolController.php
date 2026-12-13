<?php
require_once __DIR__ .'/../models/UsuarioRol.php';
require_once __DIR__ .'/../models/Usuario.php';
require_once __DIR__ .'/../models/Rol.php';

class UsuarioRolController {

    public static function listar(){
        $modelos = UsuarioRol::buscarTodos();
        include __DIR__ .'/../views/usuarioRol/listar.php';
    }
  
    public static function asignarRol(){
        if( isset($_REQUEST['usuario_rol']) ){
            $modelo = new UsuarioRol();
            $idInsertado = $modelo->guardar();
            if( $idInsertado > 0){
                header('location:index.php?opc=usuarioRol');
            }
            else{
                $mensajeError = 'No se guardó el registro';
                include __DIR__ .'/../views/web/error.php';            }
        }else{
            $usuarios = Usuario::buscarLike();
            $roles = Rol::buscarTodos();
            include __DIR__ .'/../views/usuarioRol/asignarRol.php';
        }
    }

    public static function actualizar($id){
    }

    public static function eliminar($id){
        $modelo = UsuarioRol::buscarId($id); 
        $modelo->eliminar();
        header('location:index.php?opc=usuarioRol');
    }
}

?>