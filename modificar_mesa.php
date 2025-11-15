
<?php
include("conexion.php");

if (isset($_GET['Id_mesa'])){
    $id = $_GET['Id_mesa'];

    $query = "SELECT * FROM mesa WHERE Id_mesa='$id'";
    $resultado = $conexion ->query($query);

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }
    else{
        echo"Mesa no encontrado.";
        exit;
    }
}
else{
    echo"Id no proporcionado.";
    exit;
}
?>






<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiando Mesa</title>
    <link rel="stylesheet" href="CSS/Decoracion.css">
<head>
<body>
    <center>
    <h1 class="eli">Modificar Mesa</h1>
    </center>
<div class="tbl">
    <form action="Cambiar_mesa.php" method="POST">
<center>
        <input type="hidden" name="id" value=" <?php echo $row['Id_mesa']; ?>">
<p></p>
        <label for="Numero_mesa">Nombre:</label>
<p></p>
        <input type="text" id="Numero_mesa" name="Numero_mesa" class="bloque" value="<?php echo$row['Numero_mesa'];?>">
<p></p>
        <input type="submit" value="Guardar Cambios" class="but">
    </form>
</center>
</div>

</body>
</head>