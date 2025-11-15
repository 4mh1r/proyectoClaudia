<?php

include ("conexion.php");

$Id=$_REQUEST['Id_pedido'];

$query= "DELETE From pedidos WHERE Id_pedido='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
    header ("location: Pedido.php");
}
else{
    echo "Eliminacion no exitosa algo fallo papi :(";
}
