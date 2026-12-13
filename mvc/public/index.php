<?php
    session_start();
    require_once __DIR__ . '/../models/Auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/styles-modal.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body>
    <header>
        <nav>    
        <h1>
            <img src='../assets/img/home.png'> Mi app  |
            <!-- Opciones del menú principal-->
            <?= Auth::verificarRol(['admin']) ? "  <a href='?opc=rol'> Rol </a> " : ""; ?>
            
            <?= Auth::verificarRol(['admin']) ? "  <a href='?opc=usuario'> Usuario </a> " : ""; ?>

            <?= Auth::verificarRol(['admin']) ? "  <a href='?opc=cliente'> Clientes </a> " : ""; ?>

            <?= Auth::verificarRol(['admin']) ? "  <a href='?opc=vehiculo'> Vehículos </a> " : ""; ?>

            <?= Auth::verificarRol(['admin']) ? " <a href='?opc=servicio'> Servicios </a> " : ""; ?>

            <?= Auth::verificarRol(['admin']) ?" <a href='?opc=citas'> Citas </a> " : ""; ?>

            <?= Auth::verificarRol(['admin']) ? "  <a href='?opc=usuarioRol'> Permisos </a> " : ""; ?>
        </h1>

        <h2>
            <!-- Inicio de sesión -->
            <?php if( isset($_SESSION['usuario'])): ?>
                    <img src='../assets/img/usuario.png'>
                    <?= "(".$_SESSION['usuario']['nombre'].")"; ?>
                    <a href='?opc=auth/logout'> <img src='../assets/img/logout.png'> Logout</a>
            <?php else: ?> 
                    <a href='?opc=auth/login'><img src='../assets/img/login.png'> Login</a>
            <?php endif; ?>    
            
        </h2>
        </nav>
    </header>
    <content>
        <hr>
            <?php require_once __DIR__ . '/../views/web/routes.php';  ?>
            <br>
        <hr>
    </content>
    <footer>
        <p> Copyright </p> 
    </footer>

    
<div id="modalConfirmacion" class="modal">
    <div class="modal-contenido">

        <h2>Confirmar eliminación</h2>

        <p>
            ¿Está seguro de que desea eliminar
            <strong id="nombreRegistro"></strong>?
        </p>

        <div class="modal-botones">
            <button type="button"
                    class="btn-modal-cancelar"
                    onclick="cerrarModal()">
                Cancelar
            </button>

            <a href="#" id="btnEliminar" class="btn-modal-eliminar">
                Eliminar
            </a>
        </div>

    </div>
</div>

</body>
</html>

<script>    
const modal = document.getElementById('modalConfirmacion');

function abrirModal(url, nombre) {
    document.getElementById('nombreRegistro').textContent = nombre;
    document.getElementById('btnEliminar').href = url;
    modal.style.display = 'flex';
}

function cerrarModal() {
    modal.style.display = 'none';
}

// Cerrar al hacer clic fuera del modal
modal.addEventListener('click', function(event) {
    if (event.target === modal) {
        cerrarModal();
    }
});

// Cerrar con tecla Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
    }
});
</script>    
