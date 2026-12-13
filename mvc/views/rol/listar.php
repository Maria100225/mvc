<h2> Roles </h2>

 <?php if(Auth::verificarRol(['admin'])): ?>
    <a href='?opc=rol/guardar'>
        <button> <img src='../assets/img/nuevo.png'> </button>
    </a> 
<?php endif; ?>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th><img src='../assets/img/ajustes.png'></th>
    </tr>

    <?php foreach($modelos as $m): ?>
    <tr>
        <td><?= $m->atributo["id"] ?></td>
        <td><?= $m->atributo["nombre"] ?></td>
        <td>
            <a href="index.php?opc=rol/actualizar&id=<?= $m->atributo['id'] ?>" >
                 <button class="btn btn-secondary"> <img src='../assets/img/editar.png'> </button>
            </a>
            <button type="button" class="btn btn-secondary"
                onclick="abrirModal(
                    'index.php?opc=rol/eliminar&id=<?= $m->atributo['id'] ?>',
                    '<?= $m->atributo['nombre'] ?>'
                )">
                <img src="../assets/img/eliminar.png" alt="Eliminar">
            </button>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

