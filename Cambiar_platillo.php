<?php
include("conexion.php");

$id= $_POST['id'];
$Categoria = $_POST['Categoria'];
$Costo = $_POST['Costo'];

$sql = "UPDATE menu SET Categoria='$Categoria', Costo='$Costo'
Where Id_menu='$id'";

if ($conexion->query($sql) === TRUE){
    echo '
        <script>
        alert("Datos actualizados correctamente");
        window.location.href = "AlimentoMenu.php";
        </script>
        ';
    }
    else{
        echo('
        <script>
        alert("Error al actualizar el platillo-bebida-postre");
        window.location.href = "modificar_menu.php";
        </script>
        ');
    }

?>