<?php

include ("conexion.php");

$Id=$_REQUEST['Id_menu'];

$query= "DELETE From menu WHERE Id_menu='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
    header ("location: AlimentoMenu.php");
}
else{
    echo "Eliminacion no exitosa algo salio mal papi :(";
}
