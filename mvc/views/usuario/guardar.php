<div class="card">
    <div class="card-header">
        <h2>Crear usuario</h2>
        <a href="?opc=usuario" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">

    <div class="form-grid">

            <div class="form-group">
                <label for="usuario[nombre]">Nombre</label>
                <input type="text" name="usuario[nombre]" >
            </div>

            <div class="form-group">
                <label for="usuario[email]">Email</label>
                <input type="text" name="usuario[email]" >
            </div>

            <div class="form-group">
                <label for="usuario[password]">Password</label>
                <input type="password" name="usuario[password]" >
            </div>

    </div>

        <div class="form-actions">
            <button type="submit" > <img src='../assets/img/guardar.png'> Guardar</button>
        </div>
          
    </form>  
</div>