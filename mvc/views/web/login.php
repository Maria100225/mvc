<h2>Iniciar sesión</h2>

<p style='color:red'>
        <?php 
            if(!empty($mensajeError)) 
                echo $mensajeError; 
        ?>
</p>

<form method="POST">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Entrar</button>
</form>
