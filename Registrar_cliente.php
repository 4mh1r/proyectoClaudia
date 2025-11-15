<?php
include("conexion.php");

$Nombre = $_POST['Nombre'];
$RFC = $_POST['RFC'];


$sql = "INSERT INTO cliente (Nombre, RFC)VALUES('$Nombre', '$RFC')";

$resultado = $conexion-> query($sql);

if($resultado){
    echo('
        <script>
        alert("Cliente registrado correctamente");
        window.location.href = "Cliente.php";
        </script>
        ');
    }
    else{
        echo('
        <script>
        alert("Error algo salio mal :(");
        window.location.href = "Agregar_cliente.php";
        </script>
        ');
    }

?>