<?php

include ("conexion.php");

$Id=$_REQUEST['Id_personal'];

$query= "DELETE From personal WHERE Id_personal='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
    header ("location: Personal.php");
}
else{
    echo "Eliminacion no exitosa algo salio mal papi :(";
}
