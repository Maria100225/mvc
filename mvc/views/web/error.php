<h1 style='color:red'> 
    <img src='../assets/img/error.png'> Ocurrió de Error 
</h1>

<h2>
    <p>
        <?php 
            if(!empty($mensajeError)) 
                echo $mensajeError; 
        ?>
    </p>
</h2>

<input type="button" value="Volver" onclick="history.back()">
