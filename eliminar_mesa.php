<?php

include ("conexion.php");

$Id=$_REQUEST['Id_mesa'];

$query= "DELETE From mesa WHERE Id_mesa='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
    header ("location: Mesa.php");
}
else{
    echo "Eliminacion no exitosa algo salio mal papi :(";
}
