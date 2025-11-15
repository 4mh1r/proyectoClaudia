<?php
include("conexion.php");

$producto = $_POST['producto'];
$mesa = $_POST['mesa'];
$cliente = $_POST['cliente'];
$mesero = $_POST['personal'];
$cantidad = $_POST['Cantidad'];
$total = $_POST['Total'];


$sql = "INSERT INTO pedidos (Id_menu, Id_mesa, Id_cliente, Id_personal, Cantidad, Total) VALUES ('$producto', '$mesa', '$cliente', '$mesero', '$cantidad', '$total')";

if ($conexion->query($sql) === TRUE ){
    echo '
        <script> 
        alert("Pedido agregada correctamente");
        window.location.href = "Pedido.php";
        </script>
        ';
}
else{
    echo '
        <script>
        alert("Error al agregar el pedido: ' . $conexion->error . '");
        window.location.href = "agregar_pedido.php";
        </script>
        ';
}
?>