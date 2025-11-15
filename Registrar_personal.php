<?php
include("conexion.php");

$Nombre_p = $_POST['Nombre_p'];
$Apellido = $_POST['Apellido'];
$Telefono = $_POST['Telefono'];
$Direccion = $_POST['Direccion'];


$sql = "INSERT INTO personal (Nombre_p, Apellido, Telefono, Direccion)VALUES('$Nombre_p', '$Apellido', '$Telefono', '$Direccion')";

$resultado = $conexion-> query($sql);

if($resultado){
    echo('
        <script>
        alert("Personal registrado correctamente");
        window.location.href = "Personal.php";
        </script>
        ');
    }
    else{
        echo('
        <script>
        alert("Error algo salio mal :(");
        window.location.href = "Agregar_personal.php";
        </script>
        ');
    }

?>