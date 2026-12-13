<h2> Permiso asignado a los usuarios </h2>

 <?php if(Auth::verificarRol(['admin'])): ?>
    <a href='?opc=usuarioRol/asignarRol'>
        <button> <img src='../assets/img/nuevo.png'> </button>
    </a> 
<?php endif; ?>

<br><br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Rol</th>
        <th><img src='../assets/img/ajustes.png'></th>
    </tr>

    <?php foreach($modelos as $registro): ?>
    <tr>
        <td><?= $registro->atributo["id"] ?></td>
        <td><?= $registro->atributo["usuario"]->atributo["nombre"] ?></td>
        <td><?= $registro->atributo["usuario"]->atributo["email"] ?></td>
        <td><?= $registro->atributo["rol"]->atributo["nombre"] ?></td>
        <td>
            
            <a href="index.php?opc=usuarioRol/actualizar&id=<?= $registro->atributo["usuario"]->atributo["nombre"] ?>" >
                 <button> <img src='../assets/img/editar.png'> </button>
            </a>

            <a href="index.php?opc=usuarioRol/eliminar&id=<?= $registro->atributo["id"] ?>" 
               onclick="return confirm('¿Seguro?')" >
               <button> <img src='../assets/img/eliminar.png'> </button>
            </a>

        </td>
    </tr>
    <?php endforeach; ?>
</table>
