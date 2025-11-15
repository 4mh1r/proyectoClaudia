<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: Index.php");
    exit();
}
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Personal</title>
    <link rel="stylesheet" href="CSS/Decoracion.css">
    <script type="text/javascript" src="script.js">  </script>
<head>
<body>
<center>
    <!-- Contenedor de nuestro menu -->
    <div class="menu" id="menu">
        <p class="punto">:)</p> 
        <p class="punto">:V</p> 
        <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
            <a href="Cliente.php">Cliente</a>
            <a href="AlimentoMenu.php">Menu</a>
            <a href="Mesa.php">Mesas</a>
            <a href="Pedido.php">Pedidos</a>
            <a href="Menu.php">Inicio</a>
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


<h1>Personal</h1>
    <div clas="table">
        <table id="tabla">
            <thead>
                <tr>
                    <th colspan="7">Personal :V</th>
                </tr>
            </thead>
            <tbody>
                <tr> 
                    <th>Id personal</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th class="mod">Modificar</th>
                    <th class="eli">Eliminar</th>
                </tr>
                <?php
                include("Conexion.php");
                $query="SELECT* FROM personal";
                $resultado = $conexion -> query($query);
                while ($row = $resultado -> fetch_assoc()){
                ?>
                <tr>
                    <td> <?php echo $row['Id_personal']; ?> </td>
                    <td> <?php echo $row['Nombre_p']; ?> </td>
                    <td> <?php echo $row['Apellido']; ?> </td>
                    <td> <?php echo $row['Telefono']; ?> </td>
                    <td> <?php echo $row['Direccion']; ?> </td>
                <td><a href="modificar_personal.php?Id_personal=<?php echo $row['Id_personal']; ?>" class="but">Modificar</a></td>
                <td> <a href="#" onclick="Eliminar_personal(<?php echo $row['Id_personal']; ?>)" class="bot">Eliminar</a> </td>
                </tr>
                <?php
                }
                ?>
            <tr>
                <td colspan="7">
                    <a href="Agregar_personal.php" class="but">Agregar personal</a>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</center>
<p>.</p>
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