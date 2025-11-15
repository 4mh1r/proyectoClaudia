
<?php
include("conexion.php");

if (isset($_GET['Id_menu'])){
    $id = $_GET['Id_menu'];

    $query = "SELECT * FROM menu WHERE Id_menu='$id'";
    $resultado = $conexion ->query($query);

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }
    else{
        echo"Platillo/Bebida/Postre no encontrado.";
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
    <title>Cambiando menusito</title>
    <link rel="stylesheet" href="CSS/Decoracion.css">
<head>
<body>
    <center>
    <h1 class="eli">Modificar menu</h1>
    </center>
<div class="tbl">
    <form action="Cambiar_platillo.php" method="POST">
<center>
        <input type="hidden" name="id" value=" <?php echo $row['Id_menu']; ?>">
<p></p>
        <label for="Categoria">Producto:</label>
<p></p>
        <input type="text" id="Categoria" name="Categoria" class="bloque" value="<?php echo$row['Categoria'];?>">
<p></p>
        <label for="Costo">Precio:</label>
<p></p>
        <input type="text" id="Costo" name="Costo" class="bloque" value="<?php echo$row['Costo'];?>">
<p></p>
        <input type="submit" value="Guardar Cambios" class="but">
    </form>
</center>
</div>

</body>
</head>