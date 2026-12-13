<div class="card">
    <div class="card-header">
        <h2>Editar rol</h2>
        <a href="?opc=rol" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="rol[nombre]" value="<?= $modelo->atributo['nombre'] ?>">
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-danger"> <img src='../assets/img/guardar.png'> Guardar</button>
        </div>
          
    </form>  
</div>
