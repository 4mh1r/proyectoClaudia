<?php
include("conexion.php");

$id= $_POST['id'];
$Numero_mesa = $_POST['Numero_mesa'];

$sql = "UPDATE mesa SET Numero_mesa='$Numero_mesa'
Where Id_mesa='$id'";

if ($conexion->query($sql) === TRUE){
    echo '
        <script>
        alert("Datos actualizados correctamente");
        window.location.href = "Mesa.php";
        </script>
        ';
    }
    else{
        echo('
        <script>
        alert("Error al actualizar la mesa");
        window.location.href = "modificar_mesa.php";
        </script>
        ');
    }

?>