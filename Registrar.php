<?php
include("Conexion.php");
$nombre = $_POST['nombre'];
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "INSERT INTO usuarios (Nombre,Clave,Usuarios)VALUES('$nombre', '$clave', '$usuario')";

$resultado = $conexion-> query($sql);

if($resultado){
    echo('
        <script>
        alert("Usuario registrado correctamente");
        window.location.href = "Index.php";
        </script>
        ');
    }
    else{
        echo('
        <script>
        alert("Error");
        window.location.href = "Registrar.php";
        </script>
        ');
    }

?>