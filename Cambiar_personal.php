<?php
include("conexion.php");

$id= $_POST['id'];
$Nombre_p = $_POST['Nombre_p'];
$Apellido = $_POST['Apellido'];
$Telefono = $_POST['Telefono'];
$Direccion = $_POST['Direccion'];

$sql = "UPDATE personal SET Nombre_p='$Nombre_p', Apellido='$Apellido', Telefono='$Telefono', Direccion='$Direccion'
Where Id_personal='$id'";

if ($conexion->query($sql) === TRUE){
    echo '
        <script>
        alert("Datos actualizados correctamente");
        window.location.href = "Personal.php";
        </script>
        ';
    }
    else{
        echo('
        <script>
        alert("Error al actualizar al personal");
        window.location.href = "modificar_personal.php";
        </script>
        ');
    }

?>