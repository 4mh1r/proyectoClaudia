<?php
include("conexion.php");

$Categoria = $_POST['Categoria'];
$Costo = $_POST['Costo'];


$sql = "INSERT INTO menu (Categoria, Costo)VALUES('$Categoria', '$Costo')";

$resultado = $conexion-> query($sql);

if($resultado){
    echo('
        <script>
        alert("Paltillo/Bebida/Postre registrado correctamente");
        window.location.href = "AlimentoMenu.php";
        </script>
        ');
    }
    else{
        echo('
        <script>
        alert("Error algo salio mal :(");
        window.location.href = "Agregar_platillo.php";
        </script>
        ');
    }

?>