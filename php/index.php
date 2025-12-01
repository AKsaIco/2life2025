<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bdd = "productos";
//crear conexion
$conexion = mysqli_connect($servidor, $usuario, $password, $bdd, 3306);
//verificar conexion
if(!$conexion){
    die("Conexion fallida: ".mysqli_connect_error());
}
echo "Conexion Exitosa"
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2life</title>
    <link rel="stylesheet" href="Estilo1.css"> 
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'> <!-- Enlace a Boxicons para iconos -->
</head>
<body>
<!-- Encabezado de la página -->
    <header> 
        <a href="#" class="logo"><i class="bx bx-home">2life</i></a>
        <ul class="navlis"> <!-- Lista de navegación nombre de la clase cambiara por el tuto-->
            <li><a href="#" class="active">Inicio</a></li> <!-- Clase active para resaltar la página actual -->
            <li><a href="./Formulario.php">Sugerencias</a></li>
        </ul>
        <!-- Iconos de búsqueda y carrito de compras -->
        <div class="navicon"> <!-- Nombre de la clase cambiara por el tuto-->
            <a href="#"><i class="bx bx-search"></i></a> <!-- Icono de búsqueda -->
            <a href="#"><i class="bx bx-cart"></i></a> <!-- Icono de carrito de compras -->
            <div class="bx bx-menu" id="menu-icon"></div> <!-- Icono de menú para dispositivos móviles -->
        </div>
        
    </header>
    <!-- Contenido principal de la página -->
     <section class="home" id="home">
        <div class="home-text">
            <h1>Bienvenido <br>a 2life<br> <span>Recuerda</span> <br> dar segunda vida <br> a tu ropa</h1>
            <a href="https://wa.me/4524173776 text=Hola quisiera comprar" class="btn">Contactanos ya <i class="bx bx-right-arrow"></i></a>
            <a href="./Acerca.php" class="btn2">Acerca de</a>
        </div>
        <div class="home-img">
            <img src="./imagenes/poste.png" alt="">
        </div>
     </section>
     <div class="centro">
        <h2>Productos Destacados</h2>
     </div>
     <div class="perrona">
        <div class="contenedor">
        <img class="Escala" src="./imagenes/sueter1.png" alt="">
        <p>Sueter</p>
        <button id ="accion" class="bestilo">Comprar</button>
        <p>200.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Camisa2.png" alt="">
        <p>Camisa</p>
        <button class="bestilo">Comprar</button>
        <p>150.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Camisa3.png" alt="">
        <p>Camisa</p>
        <button class="bestilo">Comprar</button>
        <p>150.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Basica2.png" alt="">
        <p>Playera</p>
        <button class="bestilo">Comprar</button>
        <p>200.00</p>
        </div>
     </div>
     <div class="perrona2">
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Basica3.png" alt="">
        <p>Playera</p>
        <button class="bestilo">Comprar</button>
        <p>150.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Pbasico1.png" alt="">
        <p>Pantalon</p>
        <button class="bestilo">Comprar</button>
        <p>225.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Pbasico2.png" alt="">
        <p>Pantalon</p>
        <button class="bestilo">Comprar</button>
        <p>225.00</p>
        </div>
        <div class="contenedor">
        <img class="Escala" src="./Imagenes/Pbasico3.png" alt="">
        <p>Pantalon</p>
        <button class="bestilo">Comprar</button>
        <p>225.00</p>
        </div>
     </div>
     <br><br>
    <script src="java.js" defer></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js" defer></script> <!-- Script para Boxicons -->
</body>
<footer>
    <p>Hecho por alejandro</p>
</footer>
</html>
