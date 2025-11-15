<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú lateral</title>
</head>
<body>

    <!-- Contenedor de nuestro menu -->
    <div class="menu" id="menu">
        <p class="punto">.</p> 
            <a href="Cliente.php">Clientes</a>
            <a href="AlimentoMenu.php">Menu</a>
            <a href="Mesa.php">Mesas</a>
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
    <p>El sistema se basa en el manejo de una cafeteria-restaurante</p>
    <p>Con mesas, menu, clientes, personal, pedidos, etc</p>
    <p>:V</p>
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


    <!--Boton para alternar entre modos-->
    <button class="theme-toggle" id="theme-toggle">Modo oscuro</button>

    <!--Script para manejar la funcionalidad del cambio de tema-->
    <script>
        const themeToggle = document.getElementById('theme-toggle'); //Obtiene 
        const body = document.body;//Obtiene el elemento principal de la pagina

        //Añade un evento para detectar clicks en el boton 
        themeToggle.addEventListener('click', () => {
            //Si el atributo "data-theme" es dark, cambia a 'light'
            if (body.getAttribute('data-theme') === 'dark') {
                body.setAttribute('data-theme', 'light');//configura el tema claro
                themeToggle.textContent = 'Modo Oscuro'; //Cambia el texto del botón
            } else{
                //Si el tema no es dark, lo configura como oscuro
                body.setAttribute('data-theme', 'dark');//Configura el tema oscuro
                themeToggle.textContent = 'Modo Claro'; //Cambia el texto del boton 
            }
        });
    </script>



    <!--Del slide-->
<div class="slider">
    <div class="slides">

        <input type="radio" name="radio-btn" id="radio1" checked>
        <input type="radio" name="radio-btn" id="radio2">
        <input type="radio" name="radio-btn" id="radio3">
        <input type="radio" name="radio-btn" id="radio4">
        <input type="radio" name="radio-btn" id="radio5">

        <div class="slide first">
            <img src="img/d2707b4d-446d-4af8-8aa8-b301975589c2.jpeg" alt="Imagen 1">
        </div>

        <div class="slide">
            <img src="img/b226232d-7864-49f6-9c26-458ac60a7399.jpeg" alt="Imagen 2">
        </div>

        <div class="slide">
            <img src="img/927c874e-3734-4b0e-a2ad-c6de2f39f84d.jpeg" alt="Imagen 3">
        </div>

        <div class="slide">
            <img src="img/c7f2423f-de51-4377-aec0-2b5c72a91abc.jpeg" alt="Imagen 2">
        </div>

        <div class="slide">
            <img src="img/Logo Cafe.jpg" alt="Imagen 3">
        </div>

        <div class="navigation-auto">
            <div class="auto-btn1"></div>
            <div class="auto-btn2"></div>
            <div class="auto-btn3"></div>
            <div class="auto-btn4"></div>
            <div class="auto-btn5"></div>
        </div>

    </div>

        <div class="navigation-manual">
            <label for="radio1" class="manual-btn"></label>
            <label for="radio2" class="manual-btn"></label>
            <label for="radio3" class="manual-btn"></label>
            <label for="radio4" class="manual-btn"></label>
            <label for="radio5" class="manual-btn"></label>
        </div>
</div>


<div class="">
    <h1><center>Misión</center> </h1>
        <p ><center>Esta aplicación web es para uso de alguna cafeteria o restaurante, con este programa esperamos llegar a facilitar
            su empleo.</center></p>
        <h1><center>Visión</center> </h1>
        <p><center>Esperamos que este proyecto llegue a ayudar a varias personas emprendedoras
            de forma que lleguen a facilitar su trabajo al igual que genere más empleo, sin llegar a tener muchas perdidas económicas.</center></p>
</div>

<div>
<center>
<a href="Facebook.com">@Facebook</a>
<p></p>
<a href="Instagram.com">@Instagram</a>
<p></p>
</center>
</div>

</body>
</html>




















<!--Este es para slides -->
<style>
.slider{
    width: 100%;
    position: relative; /*fija-relativa-etc*/
    overflow: hidden;
}
.slides{
    display: flex;
    width: 500%;
    height: 1800px;
}
.slides input{
    display: none;
}
.slide {
    width: 20%;
    transition: 0.6s;
}
.slide img{
    padding: 20%;
    height: 70%;
    width: 60%;
}
.navigation-manual{
    position:absolute;
    width: 100%;
    margin-top: -300px;
    display: flex;
    justify-content: center;
}
.manual-btn{
    border: 2px solid black;
    padding: 5px;
    border-radius: 10px;
    cursor: pointer;
    transition: 1s;
}
.manual-btn:not(:last-child){
    margin-right: 40px;
}
.manual-btn:hover{
    background-color: black;
    color: white;
}
#radio1:checked~ .first{
    margin-left: 0;
}
#radio2:checked~ .first{
    margin-left: -20%;
}
#radio3:checked~ .first{
    margin-left: -40%;
}
#radio4:checked~ .first{
    margin-left: -60%;
}
#radio5:checked~ .first{
    margin-left: -80%;
}

</style>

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


<!--Este es para claro-oscuro -->
<style>
    :root{
    /*Define las variables CSS para colores de fondo y texto en el tema claro*/
    --background-color: white;
    --text-color: black;
}

[data-theme="dark"]{
    /*Define las variables CSS para colores de fondo y texto en el tema oscuro*/
    --background-color: #121212;
    --text-color: white;
}

body{
    margin: 0;/*Elimina los margenes alrededor del cuerpo*/
    padding: 0;/*Elimina el padding alrededor del cuerpo*/
    font-family: Arial, Helvetica, sans-serif;/*Define la fuente como arial o sans-serinf*/
    background-color: var(--background-color);/*usa variables de CSS para el color*/
    color: var(--text-color);/*Usa las variables CSS para el color del texto*/
    transition: background-color 0.3s, color 0.3s;/*Transition suave para algo xd*/
}

.theme-toggle{
    position: absolute;
    top: 20px;
    right: 20px;
    cursor: pointer;
    background-color: var(--text-color);
    color: var(--background-color);
    border: none;
    padding: 10px 15px;
    font-size: 14px;
    border-radius: 5px;
}
</style>
