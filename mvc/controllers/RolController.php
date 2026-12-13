<?php
require_once __DIR__ .'/../models/Rol.php';

class RolController {
    public static function listar(){
        $modelos = Rol::buscarTodos();
        include __DIR__ .'/../views/rol/listar.php';
    }

    public static function guardar(){
        if( isset($_REQUEST['rol']) ){
            try{
                (new Rol())->guardar();
                header('location:index.php?opc=rol');
            }catch(Exception $e){
                $mensajeError = 'No se guardó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/rol/guardar.php';
        }
    }

    public static function actualizar($id){
        $modelo = Rol::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }

        if( isset($_REQUEST['rol']) ){
            try{                
                if( $modelo->actualizar() > 0){
                    header('location:index.php?opc=rol');
                }
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/rol/actualizar.php';
        }
    }

    public static function eliminar($id){
        $modelo = Rol::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }
        try{                
            $modelo->eliminar();
            header('location:index.php?opc=rol');
        }catch(Exception $e){
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado a usuarios';
            include __DIR__ .'/../views/web/error.php'; 
        }
    }
}

?>