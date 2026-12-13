<h2>Asignar rol rol</h2>

<form method="POST">
    Nombre: <input type="text" name="usuario[nombre]" ><br><br>
    Correo: <input type="text" name="usuario[email]" ><br><br>
    <button type="submit">Buscar usuario</button>
</form>

<form method="POST">

    <h3> Usuarios </h2> 
    <select name='usuario_rol[usuario_id]'>
      <?php foreach($usuarios as $usuario) :?>
        <option value='<?= $usuario->atributo['id']; ?>'>
            <?= $usuario->atributo['nombre']; ?>
        </option>
      <?php endforeach; ?>
    </select>

    <h3> Roles </h2> 
    <select name='usuario_rol[rol_id]'>
      <?php foreach($roles as $rol) :?>
        <option value='<?= $rol->atributo['id']; ?>'>
            <?= $rol->atributo['nombre']; ?>
        </option>
      <?php endforeach; ?>
    </select>
        <br>        <br>

    <button type="submit"><img src='../assets/img/guardar.png'></button>
</form>
