<?php
// variable 'opc' solicitud del usuario: rol/listar (controlador/accion)
$opc = $_REQUEST['opc'] ?? null;
if( $opc === null){
    include __DIR__ .'/../web/home.php';
    return null;
} 

$accion = explode("/",$opc)[1] ?? 'listar';
//Se selecciona el controlador: explode("/",$opc)[0] Primera parte de la solicitud (rol) 
$res = match ( explode("/",$opc)[0] ) {
    'rol' =>  rol($accion),
    'usuario' => usuario($accion),
    'cliente' => cliente($accion),
    'vehiculo' => vehiculo($accion),
    'usuarioRol' => usuarioRol($accion),
    'auth' => auth($accion),
    'web' => web($accion),
};

function rol($accion){
    require_once __DIR__ . '/../../controllers/RolController.php';
    switch ($accion) {
        case 'listar': 
            Auth::verificarRol(['admin']) ? RolController::listar() : null;
            break;
        case 'guardar': 
            Auth::verificarRol(['admin']) ? RolController::guardar() : null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? RolController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? RolController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function usuario($accion){
    require_once __DIR__ . '/../../controllers/UsuarioController.php';
    switch ($accion) {
        case 'listar': 
            Auth::verificarRol(['admin']) ? UsuarioController::listar() : null;
            break;
        case 'guardar': 
            Auth::verificarRol(['admin']) ? UsuarioController::guardar() : null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? UsuarioController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? UsuarioController::eliminar($_REQUEST['id']) : null;
            break;
    }    
}

function cliente($accion){
    require_once __DIR__ . '/../../controllers/ClienteController.php';
    switch ($accion) {
        case 'listar':
            Auth::verificarRol(['admin']) ? ClienteController::listar() : null;
            break;
        case 'guardar':
            Auth::verificarRol(['admin']) ? ClienteController::guardar() : null;
            break;
        case 'actualizar':
            Auth::verificarRol(['admin']) ? ClienteController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar':
            Auth::verificarRol(['admin']) ? ClienteController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function vehiculo($accion){
    require_once __DIR__ . '/../../controllers/VehiculoController.php';
    switch ($accion) {
        case 'listar':
            Auth::verificarRol(['admin']) ? VehiculoController::listar() : null;
            break;
        case 'guardar':
            Auth::verificarRol(['admin']) ? VehiculoController::guardar() : null;
            break;
        case 'actualizar':
            Auth::verificarRol(['admin']) ? VehiculoController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar':
            Auth::verificarRol(['admin']) ? VehiculoController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function usuarioRol($accion){
    require_once __DIR__ . '/../../controllers/UsuarioRolController.php';
    switch ($accion) {
        case 'listar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::listar() : null;
            break;
        case 'asignarRol': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::asignarRol() : null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function auth($accion){
    require_once __DIR__ . '/../../controllers/AuthController.php';
    $authController = new AuthController();

    switch ($accion) {
        case 'login':
            $authController->login();
            break;
    
        case 'logout':
            $authController->logout();
            break;

        case 'login':
            $authController->login();
            break;
    }
}

function web($accion){
    switch ($accion) {
        case 'error':
            include __DIR__ .'/../web/error.php';
            break;
    }
}
?>

