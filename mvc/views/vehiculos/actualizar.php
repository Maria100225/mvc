<div class="card">
    <div class="card-header">
        <h2>Editar vehículo</h2>
        <a href="?opc=vehiculo" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label for="vehiculos[marca]">Marca</label>
                <input type="text" name="vehiculos[marca]" value="<?= $modelo->atributo['marca'] ?>">
            </div>

            <div class="form-group">
                <label for="vehiculos[modelo]">Modelo</label>
                <input type="text" name="vehiculos[modelo]" value="<?= $modelo->atributo['modelo'] ?>">
            </div>

            <div class="form-group">
                <label for="vehiculos[anio]">Año</label>
                <input type="number" name="vehiculos[anio]" value="<?= $modelo->atributo['anio'] ?>">
            </div>

            <div class="form-group">
                <label for="vehiculos[placas]">Placas</label>
                <input type="text" name="vehiculos[placas]" value="<?= $modelo->atributo['placas'] ?>">
            </div>

            <div class="form-group">
                <label for="vehiculos[cliente_id]">Cliente</label>
                <select name="vehiculos[cliente_id]">
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?= $cliente->atributo['id'] ?>"
                            <?= $cliente->atributo['id'] == $modelo->atributo['cliente_id'] ? 'selected' : '' ?>>
                            <?= $cliente->atributo['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <input type="hidden" name="id" value="<?= $modelo->atributo['id'] ?>">
        </div>

        <div class="form-actions">
            <button type="submit"> <img src='../assets/img/guardar.png'> Guardar</button>
        </div>

    </form>
</div>