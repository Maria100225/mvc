<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {

    public static function listar() {
        $modelos = Cliente::buscarTodos();
        include __DIR__ . '/../views/clientes/listar.php';
    }

    public static function guardar() {
        if (isset($_REQUEST['clientes'])) {
            $modelo = new Cliente();
            $idInsertado = $modelo->guardar();
            if ($idInsertado > 0) {
                header('location:index.php?opc=cliente');
            } else {
                $mensajeError = 'No se guardó el registro';
                include __DIR__ . '/../views/web/error.php';
            }
        } else {
            include __DIR__ . '/../views/clientes/guardar.php';
        }
    }

    public static function actualizar($id) {
        $modelo = Cliente::buscarId($id);
        if ($modelo === null) {
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }

        if (isset($_REQUEST['clientes'])) {
            try {
                $modelo->actualizar();
                header('location:index.php?opc=cliente');
            } catch (Exception $e) {
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ . '/../views/web/error.php';
            }
        } else {
            include __DIR__ . '/../views/clientes/actualizar.php';
        }
    }

    public static function eliminar($id) {
        $modelo = Cliente::buscarId($id);
        if ($modelo === null) {
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }
        try {
            $modelo->eliminar();
            header('location:index.php?opc=cliente');
        } catch (Exception $e) {
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado con un vehículo';
            include __DIR__ . '/../views/web/error.php';
        }
    }
}
?>