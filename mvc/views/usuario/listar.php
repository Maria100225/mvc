<h2> Usuarios </h2>

 <?php if(Auth::verificarRol(['admin'])): ?>
    <a href='?opc=usuario/guardar'>
        <button> <img src='../assets/img/nuevo.png'> </button>
    </a> 
<?php endif; ?>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th><img src='../assets/img/ajustes.png'></th>
    </tr>

    <?php foreach($modelos as $registro): ?>
    <tr>
        <td><?= $registro->atributo["id"] ?></td>
        <td><?= $registro->atributo["nombre"] ?></td>
        <td><?= $registro->atributo["email"] ?></td>
        <td>
            <a href="index.php?opc=usuario/actualizar&id=<?= $registro->atributo["id"] ?>" >
                 <button class="btn btn-secondary"> <img src='../assets/img/editar.png'> </button>
            </a>
          
            <button type="button" class="btn btn-secondary"
                onclick="abrirModal(
                    'index.php?opc=usuario/eliminar&id=<?= $registro->atributo['id'] ?>',
                    '<?= $registro->atributo['nombre'] ?>'
                )">
                <img src="../assets/img/eliminar.png" alt="Eliminar">
            </button>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
