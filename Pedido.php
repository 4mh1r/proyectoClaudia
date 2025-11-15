<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: Index.php");
    exit();
}
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="CSS/Decoracion.css">
    <script type="text/javascript" src="script.js">  </script>
    <title>Pedidos</title>
<head>
<body>
<center>
    <!-- Contenedor de nuestro menu -->
    <div class="menu" id="menu">
        <p class="punto">:)</p> 
        <p class="punto">:V</p> 
        <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
            <a href="menu.php">Inicio</a>
            <a href="AlimentoMenu.php">Menu</a>
            <a href="Cliente.php">Cliente</a>
            <a href="Pedido.php">Pedidos</a>
            <a href="Personal.php">Personal</a>
        </div>
    <!--boton para mostrar y ocultar el menú-->
    <div class="menu-btn" id="menu-btn">&#9776; </div>
    <br>
    <!--Contenido de la pagina-->
        <div class="contenido" id="content" style="padding:20px;">
    <center>
    <h1>Bienvenido al sistema de cafeteria-restaurante</h1>
    <p class="textito">El sistema se basa en el manejo de una cafeteria-restaurante</p>
    <p class="textito">Con mesas, menu, clientes, personal, pedidos, etc</p>
    <p class="textito">:V</p>
    </center>
</div>
<!--codigo js para controlar la visibilidad del menú-->
<script>
    const menu = document.getElementById('menu');//obtiene los elementos del menú
    const menuBtn = document.getElementById('menu-btn');
    const content = document.getElementById('content');
    
    //evento para ir mostrando el menu
    menuBtn.addEventListener('click',()=>{
        menu.classList.toggle('show');
    });
    //evento para ocultar el menu al hace cick dueraa del mismo 
    content.addEventListener('click',() => {
        if(menu.classList.contains('show')){
            menu.classList.remove('show');
        }
    });

</script>


<h1>Pedidos</h1>
    <div clas="table">
        <table id="tabla">
            <thead>
                <tr>
                    <th colspan="9">Pedidos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Id pedido</th>
                    <th>Pedido</th>
                    <th>Mesa</th>
                    <th>Cliente</th>
                    <th>Mesero</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th class="but">Generar</th>
                    <th class="eli">Eliminar</th>
                </tr>
                <?php
                include("conexion.php");

                $query="SELECT menu.*, mesa.*, cliente.*, personal.*, pedidos.* from pedidos
                Inner join menu on pedidos.Id_menu = menu.Id_menu
                Inner join mesa on pedidos.Id_mesa = mesa.Id_mesa
                Inner join cliente on pedidos.Id_cliente = cliente.Id_cliente
                Inner join personal on pedidos.Id_personal = personal.Id_personal";

                $resultado = $conexion -> query($query);
                while ($row = $resultado -> fetch_assoc()){
                ?>
                <tr>
                    <td> <?php echo $row['Id_pedido']; ?> </td> 
                    <td> <?php echo $row['Categoria']; ?> </td>
                    <td> <?php echo $row['Numero_mesa']; ?> </td>
                    <td> <?php echo $row['Nombre']; ?> </td>
                    <td> <?php echo $row['Nombre_p']; ?> </td>
                    <td> <?php echo $row['Cantidad']; ?> </td>
                    <td> <?php echo $row['Total']; ?> </td>
                <td><a href="Factura.php?Id_pedido=<?php echo $row['Id_pedido']; ?>" class="mid">Recibo</a></td>
                <td> <a href="#" onclick="Eliminar_pedido(<?php echo $row['Id_pedido']; ?>)" class="bot">Eliminar</a> </td>

                </tr>
                <?php
                }
                ?>
            <tr>
                <td colspan="9">
                    <a href="Agregar_pedido.php" class="but">Agregar pedido</a>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <p>;V</p>
</center>
</body>
</head>










<!--Este es para barra lateral-->
<style>
    body{
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
}
.punto{
    width: 200px;
    left: -200px;
}
.menu{
    width: 150px;
    height: 100%;
    position: fixed;
    top: 0;
    left:-150px;
    background-color:#333;
    color: white;
    transition:0.3s;
}

.menu a{
    padding: 12px 20px;
    text-decoration: none;
    color: white;
    display: block;
    transition: 0.3s;
}

.menu a:hover{
    background-color: white;
    color: black;
}

.menu-btn{
    position: absolute;
    top: 20px;
    left: 20px;
    font-size: 30px;
    color: #333333;
    cursor: pointer;
    z-index: 1001;
}

.menu.show{
    left: 0;
    background-color:rgb(223, 93, 93);
}

</style>
