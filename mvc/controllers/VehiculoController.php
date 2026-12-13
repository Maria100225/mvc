<?php
require_once __DIR__ . '/../models/Vehiculo.php';
require_once __DIR__ . '/../models/Cliente.php';

class VehiculoController {

    public static function listar() {
        $modelos = Vehiculo::buscarTodos();
        include __DIR__ . '/../views/vehiculos/listar.php';
    }

    public static function guardar() {
        if (isset($_REQUEST['vehiculos'])) {
            $modelo = new Vehiculo();
            $idInsertado = $modelo->guardar();
            if ($idInsertado > 0) {
                header('location:index.php?opc=vehiculo');
            } else {
                $mensajeError = 'No se guardó el registro';
                include __DIR__ . '/../views/web/error.php';
            }
        } else {
            $clientes = Cliente::buscarTodos();
            include __DIR__ . '/../views/vehiculos/guardar.php';
        }
    }

    public static function actualizar($id) {
        $modelo = Vehiculo::buscarId($id);
        if ($modelo === null) {
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }

        if (isset($_REQUEST['vehiculos'])) {
            try {
                $modelo->actualizar();
                header('location:index.php?opc=vehiculo');
            } catch (Exception $e) {
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ . '/../views/web/error.php';
            }
        } else {
            $clientes = Cliente::buscarTodos();
            include __DIR__ . '/../views/vehiculos/actualizar.php';
        }
    }

    public static function eliminar($id) {
        $modelo = Vehiculo::buscarId($id);
        if ($modelo === null) {
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }
        try {
            $modelo->eliminar();
            header('location:index.php?opc=vehiculo');
        } catch (Exception $e) {
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado con una cita u orden de trabajo';
            include __DIR__ . '/../views/web/error.php';
        }
    }
}
?>