<?php

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: Index.php");
    exit();
}
include("conexion.php");


$clientes_query= "SELECT Id_cliente, Nombre FROM cliente";
$clientes_resultado = $conexion->query($clientes_query);

$productos_query = "SELECT Id_menu, Categoria, Costo FROM menu";
$productos_resultado= $conexion->query($productos_query);

$mesa_query= "SELECT Id_mesa, Numero_mesa FROM mesa";
$mesa_resultado = $conexion->query($mesa_query);

$personal_query= "SELECT Id_personal, Nombre_p FROM personal";
$personal_resultado = $conexion->query($personal_query);
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width , initial-scale=1.0">
        <title>Agregar Venta</title>
        <link rel="stylesheet" href="CSS/Decoracion.css">
    </head>
    <body>
        <center>
        <h1>Agregar Venta</h1>
        
        <div class="tbl">
        <form action="Insertar_pedido.php" method="post">

            <h2>Cliente</h2>
            <select name="cliente" class="bloque" required>
            <option value="">Seleccione un Cliente </option>
                <?php while ($cliente=$clientes_resultado->fetch_assoc()){?>
                    <option value="<?php echo $cliente['Id_cliente'];?>">
                        <?php echo $cliente['Nombre'];?>
                    </option>
                    <?php } ?>           
                </select>

            <h2>Producto</h2>
            <select name="producto" id="producto" class="bloque" onchange="actualizarPrecio()" required>
            <option value="">Seleccione un produto</option>
                        <?php while ($producto=$productos_resultado->fetch_assoc()){?>
                        <option value="<?php echo $producto['Id_menu']; ?>" data-precio="<?php echo $producto['Costo']; ?>">
                        <?php echo $producto['Categoria']; ?>
                        </option>
                        <?php } ?>
                    </select>
            
            <h2>Mesa</h2>
            <select name="mesa" id="mesa" class="bloque" required>
            <option value="">Seleccione una mesa </option>
                <?php while ($mesa=$mesa_resultado->fetch_assoc()){?>
                    <option value="<?php echo $mesa['Id_mesa'];?>">
                        <?php echo $mesa['Numero_mesa'];?>
                    </option>
                    <?php } ?>           
                </select>

            <h2>Personal</h2>
            <select name="personal" id="personal" class="bloque" required>
            <option value="">Seleccione un personal </option>
                <?php while ($personal=$personal_resultado->fetch_assoc()){?>
                    <option value="<?php echo $personal['Id_personal'];?>">
                        <?php echo $personal['Nombre_p'];?>
                    </option>
                    <?php } ?>           
                </select>

                <h2>Precio</h2>
                <input type="text" id="precio" name="precio" class="bloque" readonly>

                <h2>Cantidad</h2>
                <input type="number" id="Cantidad" name="Cantidad" min="1" class="bloque" onchange="calcularTotal()" required>

                <h2>Total</h2>
                <input type="text" id="Total" name="Total" class="bloque" readonly>
                <p></p>
                <button type="submit" class="but">Agregar Venta</button>
        </div>
    </form>
</center>
    <script>
            function actualizarPrecio(){
                const productoSelect= document.getElementById('producto');
                const precioInput= document.getElementById('precio');
                const selectedOption= productoSelect.options[productoSelect.selectedIndex];
                const precio= selectedOption.getAttribute('data-precio');
                precioInput.value= precio ||'';
                calcularTotal();
            }

            function calcularTotal(){
                const precio = parseFloat(document.getElementById('precio').value) ||0;
                const cantidad =parseInt(document.getElementById('Cantidad').value) ||0;
                const total= precio*cantidad;
                document.getElementById('Total').value = total.toFixed(2);
            }
            </script>
    </body>
</html>