<?php
include("conexion.php");

$Numero_mesa = $_POST['Numero_mesa'];


$sql = "INSERT INTO mesa (Numero_mesa)VALUES('$Numero_mesa')";

$resultado = $conexion-> query($sql);

if($resultado){
    echo('
        <script>
        alert("Mesa registrado correctamente");
        window.location.href = "Mesa.php";
        </script>
        ');
    }
    else{
        echo('
        <script>
        alert("Error algo salio mal :(");
        window.location.href = "Agregar_mesa.php";
        </script>
        ');
    }

?>