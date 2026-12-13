<?php
require_once __DIR__ .'/../models/Usuario.php';

class UsuarioController {

    public static function listar(){
        $modelos = Usuario::buscarTodos();
        include __DIR__ .'/../views/usuario/listar.php';
    }

    public static function guardar(){
        if( isset($_REQUEST['usuario']) ){
            $modelo = new Usuario();
            $idInsertado = $modelo->guardar();
            if( $idInsertado > 0){
                header('location:index.php?opc=usuario');
            }
            else{
                $mensajeError = 'No se guardó el registro';
                include __DIR__ .'/../views/web/error.php';            }
        }else{
            include __DIR__ .'/../views/usuario/guardar.php';
        }
    }

    public static function actualizar($id){
        $modelo = Usuario::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }

        if( isset($_REQUEST['usuario']) ){
            try{                
                $modelo->actualizar();
                header('location:index.php?opc=usuario');
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/usuario/actualizar.php';
        }
    }

    public static function eliminar($id){
        $modelo = Usuario::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }
        try{                
            $modelo->eliminar();
            header('location:index.php?opc=usuario');
        }catch(Exception $e){
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado con un rol';
            include __DIR__ .'/../views/web/error.php'; 
        }
    }
}

?>