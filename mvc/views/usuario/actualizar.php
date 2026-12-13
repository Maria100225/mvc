
<div class="card">
    <div class="card-header">
        <h2>Editar usuario</h2>
        <a href="?opc=usuario" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label for="usuario[nombre]">Nombre</label>
                <input type="text" name="usuario[nombre]" value="<?= $modelo->atributo['nombre'] ?>">
            </div>

            <div class="form-group">
                <label for="usuario[email]">Email</label>
                <input type="text" name="usuario[email]" value="<?= $modelo->atributo['email'] ?>">
            </div>

            <input type="hidden" name="id" value="<?= $modelo->atributo['id'] ?>">
        </div>

        <div class="form-actions">
            <button type="submit" > <img src='../assets/img/guardar.png'> Guardar</button>
        </div>
          
    </form>  
</div>