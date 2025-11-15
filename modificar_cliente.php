
<?php
include("conexion.php");

if (isset($_GET['Id_cliente'])){
    $id = $_GET['Id_cliente'];

    $query = "SELECT * FROM cliente WHERE Id_cliente='$id'";
    $resultado = $conexion ->query($query);

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }
    else{
        echo"Cliente no encontrado.";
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
    <title>Cambiando cliente</title>
    <link rel="stylesheet" href="CSS/Decoracion.css">
<head>
<body>
    <center>
    <h1 class="eli">Modificar cliente</h1>
    </center>
<div class="tbl">
    <form action="Cambiar_cliente.php" method="POST">
<center>
        <input type="hidden" name="id" value=" <?php echo $row['Id_cliente']; ?>">
<p></p>
        <label for="Nombre">Nombre:</label>
<p></p>
        <input type="text" id="Nombre" name="Nombre" class="bloque" value="<?php echo$row['Nombre'];?>">
<p></p>
        <label for="RFC">RFC:</label>
<p></p>
        <input type="text" id="RFC" name="RFC" class="bloque" value="<?php echo$row['RFC'];?>">
<p></p>
        <input type="submit" value="Guardar Cambios" class="but">
    </form>
</center>
</div>
</body>
</head>