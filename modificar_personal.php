
<?php
include("conexion.php");

if (isset($_GET['Id_personal'])){
        $id = $_GET['Id_personal'];

    $query = "SELECT * FROM personal WHERE Id_personal='$id'";
    $resultado = $conexion ->query($query);

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }
    else{
        echo"Personal no encontrado.";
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
    <title>Cambiando personal</title>
    <link rel="stylesheet" href="CSS/Decoracion.css">
<head>
<body>
    <center>
    <h1 class="eli">Modificar personal</h1>
    </center>
<div class="tbl">
    <form action="Cambiar_personal.php" method="POST">
<center>
        <input type="hidden" name="id" value=" <?php echo $row['Id_personal']; ?>">
<p></p>
        <label for="Nombre_p">Nombre:</label>
<p></p>
        <input type="text" id="Nombre_p" name="Nombre_p" class="bloque" value="<?php echo$row['Nombre_p'];?>">
<p></p>
        <label for="Apellido">Apellido:</label>
<p></p>
        <input type="text" id="Apellido" name="Apellido" class="bloque" value="<?php echo$row['Apellido'];?>">
<p></p>
        <label for="Telefono">Telefono:</label>
<p></p>
        <input type="text" id="Telefono" name="Telefono" class="bloque" value="<?php echo$row['Telefono'];?>">
<p></p>
        <label for="Direccion">Direccion:</label>
<p></p>
        <input type="text" id="Direccion" name="Direccion" class="bloque" value="<?php echo$row['Direccion'];?>">
<p></p>
        <input type="submit" value="Guardar Cambios" class="but">
    </form>
</center>
</div>

</body>
</head>