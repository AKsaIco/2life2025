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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Estilo1.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="java.js" defer></script>
    <title>Acerca</title>
</head>
<header>
    <a href="./index.php" class="logo"><i class="bx bx-home">2life</i></a>
</header>
<body>
    <div class="acerca-de">
        <h1>Acerca de 2life</h1>
        <p>2life es una plataforma dedicada a la venta de ropa de segunda mano, promoviendo la sostenibilidad y el consumo responsable. Nuestra misión es dar una segunda vida a las prendas, ofreciendo a nuestros clientes productos de calidad a precios accesibles.</p>
        <p>En 2life, creemos en la importancia de reducir el impacto ambiental de la industria de la moda. Al comprar ropa de segunda mano, nuestros clientes contribuyen a disminuir el desperdicio textil y a fomentar un estilo de vida más consciente.</p>
        <p>Gracias por elegir 2life y por ser parte del cambio hacia un mundo más sostenible.</p>
    </div>
    <div class="centro">
        .-.
    </div>
    <br><br>
    <div class="centro">
        <iframe width="560" height="315" src="https://www.youtube.com/embed/Us5MCN-jDpo?si=iLKgMq3tgYdQ5TOx" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
</body>
<footer>
    <p>Hecho por alejandro</p>
</footer>
</html>