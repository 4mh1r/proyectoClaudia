<?php
include("conexion.php");

$id= $_POST['id'];
$Nombre = $_POST['Nombre'];
$RFC = $_POST['RFC'];

$sql = "UPDATE cliente SET Nombre='$Nombre', RFC='$RFC'
Where Id_cliente='$id'";

if ($conexion->query($sql) === TRUE){
    echo '
        <script>
        alert("Datos actualizados correctamente");
        window.location.href = "Cliente.php";
        </script>
        ';
    }
    else{
        echo('
        <script>
        alert("Error al actualizar al cliente");
        window.location.href = "modificar_cliente.php";
        </script>
        ');
    }

?>