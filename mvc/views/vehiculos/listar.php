<h2> Vehículos </h2>

<?php if (Auth::verificarRol(['admin'])): ?>
    <a href='?opc=vehiculo/guardar'>
        <button> <img src='../assets/img/nuevo.png'> </button>
    </a>
<?php endif; ?>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Año</th>
        <th>Placas</th>
        <th>Cliente (ID)</th>
        <th><img src='../assets/img/ajustes.png'></th>
    </tr>

    <?php foreach ($modelos as $registro): ?>
    <tr>
        <td><?= $registro->atributo["id"] ?></td>
        <td><?= $registro->atributo["marca"] ?></td>
        <td><?= $registro->atributo["modelo"] ?></td>
        <td><?= $registro->atributo["anio"] ?></td>
        <td><?= $registro->atributo["placas"] ?></td>
        <td><?= $registro->atributo["cliente_id"] ?></td>
        <td>
            <a href="index.php?opc=vehiculo/actualizar&id=<?= $registro->atributo["id"] ?>">
                <button class="btn btn-secondary"> <img src='../assets/img/editar.png'> </button>
            </a>

            <button type="button" class="btn btn-secondary"
                onclick="abrirModal(
                    'index.php?opc=vehiculo/eliminar&id=<?= $registro->atributo['id'] ?>',
                    '<?= $registro->atributo['marca'] ?> <?= $registro->atributo['modelo'] ?>'
                )">
                <img src="../assets/img/eliminar.png" alt="Eliminar">
            </button>
        </td>
    </tr>
    <?php endforeach; ?>
</table>