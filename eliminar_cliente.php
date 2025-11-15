<?php

include ("conexion.php");

$Id=$_REQUEST['Id_cliente'];

$query= "DELETE From cliente WHERE Id_cliente='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
    header ("location: Cliente.php");
}
else{
    echo "Eliminacion no exitosa algo salio mal papi :(";
}
