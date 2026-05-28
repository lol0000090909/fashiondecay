<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Términos y Condiciones | Fashion Decay</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/personalizado.css">

<!-- ICONOS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- FAVICON -->
<link rel="icon" type="image/png" href="img/logo3.jpeg">

<!-- FUENTES -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

<style>

/* ================= TERMINOS ================= */

.terminos-container{

    min-height:100vh;

    padding:140px 60px 80px;

    background:
    linear-gradient(rgba(0,0,0,.82), rgba(0,0,0,.92)),
    url('/aFashionDecay/img/headerP2.jpeg');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    display:flex;
    justify-content:center;
    align-items:center;
}

.terminos-box{

    width:100%;
    max-width:1100px;

    background:rgba(10,10,10,.88);

    border:1px solid #1f1f1f;

    padding:70px;

    backdrop-filter:blur(8px);

    box-shadow:0 0 35px rgba(131,56,236,.15);
}

.terminos-box h1{

    font-family:'Orbitron', sans-serif;

    font-size:52px;

    margin-bottom:20px;

    color:white;

    letter-spacing:4px;
}

.terminos-sub{

    color:#9f9f9f;

    line-height:1.8;

    max-width:700px;

    margin-bottom:50px;
}

.terminos-lista{

    list-style:none;

    padding:0;

    display:flex;

    flex-direction:column;

    gap:25px;
}

.terminos-lista li{

    position:relative;

    padding:22px 25px 22px 70px;

    background:#0f0f0f;

    border-left:3px solid var(--naranja);

    color:#d5d5d5;

    line-height:1.9;

    transition:.3s;
}

.terminos-lista li::before{

    content:"✦";

    position:absolute;

    left:28px;
    top:20px;

    color:var(--morado);

    font-size:22px;
}

.terminos-lista li:hover{

    transform:translateX(8px);

    border-left:3px solid var(--morado);

    box-shadow:0 0 20px rgba(131,56,236,.18);
}

/* RESPONSIVE */

@media(max-width:768px){

    .terminos-container{

        padding:120px 20px 60px;
    }

    .terminos-box{

        padding:40px 25px;
    }

    .terminos-box h1{

        font-size:34px;
    }

}

</style>

</head>

<body>

<!-- TOP BAR -->
<div class="top-bar" id="topBar">

<span>
✦ STREETWEAR ✦ CUSTOM DESIGNS ✦ FASHION DECAY ✦
</span>

</div>

<!-- NAVBAR -->
<nav class="navbar">

<div class="logo">
FASHION DECAY
</div>

<div class="nav-right">

<ul>
<li><a href="index.php">COLECCIONES</a></li>
<li><a href="personalizado.php">PERSONALIZADO</a></li>
</ul>

<div class="icons">

<!-- CARRITO -->
<a href="carrito.php" class="cart-icon">

<i class="bi bi-bag"></i>

<span id="contador-carrito">0</span>

</a>

<!-- LOGIN -->
<?php if(isset($_SESSION['cliente_id'])){ ?>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
</a>

<?php } else { ?>

<a href="login.php">
<i class="bi bi-person"></i>
</a>

<?php } ?>

</div>

</div>

</nav>

<!-- TERMINOS -->
<section class="terminos-container">

<div class="terminos-box">

<h1>TÉRMINOS Y CONDICIONES</h1>

<p class="terminos-sub">

Al realizar una compra en Fashion Decay,
el cliente acepta las siguientes condiciones
de servicio, personalización, pagos y envíos.

</p>

<ul class="terminos-lista">

<li>
Los productos vintage o de segunda mano
pueden presentar ligeros detalles de uso.
Sin embargo, todas las prendas pasan por
procesos de higiene y control de calidad.
</li>

<li>
Los pedidos serán procesados únicamente
después de que el pago haya sido validado
correctamente.
</li>

<li>
El cliente deberá cuidar adecuadamente
el producto para poder solicitar cambios
o devoluciones.
</li>

<li>
No se aceptarán prendas dañadas por
mal uso, lavado incorrecto o alteraciones
realizadas por el cliente.
</li>

<li>
Las prendas completamente personalizadas
no cuentan con devolución, excepto en
casos de errores atribuibles a Fashion Decay.
</li>

<li>
Cada cliente tendrá derecho a un máximo
de 2 revisiones de diseño y 2 revisiones
de boceto. Cambios adicionales podrán
tener costo extra.
</li>

<li>
Fashion Decay podrá rechazar diseños
ofensivos, discriminatorios o que infrinjan
derechos de autor.
</li>

<li>
Las fotografías del sitio buscan representar
los productos de la forma más real posible.
Puede haber ligeras variaciones de color
debido a iluminación o pantalla.
</li>

<li>
Todas las prendas incluyen especificaciones
como talla, medidas y detalles relevantes.
El cliente deberá revisar esta información
antes de realizar su compra.
</li>

<li>
Los pedidos serán enviados en un plazo
máximo aproximado de 7 días hábiles,
salvo situaciones externas o temporadas
de alta demanda.
</li>

<li>
Fashion Decay no se hace responsable
por retrasos ocasionados por paqueterías
externas.
</li>

<li>
En caso de proporcionar una dirección
incorrecta, el cliente será responsable
de cualquier costo adicional de reenvío.
</li>

<li>
Nos reservamos el derecho de cancelar
pedidos sospechosos de fraude o actividad
malintencionada.
</li>

<li>
Utilizamos empaques reciclables y
biodegradables como parte de nuestro
compromiso con el medio ambiente.
</li>

</ul>

</div>

</section>

<!-- FOOTER -->
<footer class="footer">

<div class="footer-grid">

<!-- BRAND -->
<div class="footer-col">

<h2>FASHION DECAY</h2>

<p>
Streetwear, outfits personalizados
y moda sustentable.
</p>

<span class="footer-quote">
NO FAST FASHION // REUTILIZA RENUEVA RESALTA
</span>

</div>

<!-- SHOP -->
<div class="footer-col">

<h3>SHOP</h3>

<a href="index.php">COLECCIONES</a>
<a href="personalizado.php">PERSONALIZADO</a>
<a href="carrito.php">CARRITO</a>

</div>

<!-- INFO -->
<div class="footer-col">

<h3>INFO</h3>

<a href="faq.php">FAQ</a>
<a href="privacidad.php">PRIVACIDAD</a>
<a href="devoluciones.php">DEVOLUCIONES</a>

</div>

<!-- SOCIAL -->
<div class="footer-col">

<h3>SÍGUENOS</h3>

<div class="footer-socials">

<a href="#">
<i class="bi bi-instagram"></i>
</a>

</div>

</div>

</div>

<!-- BOTTOM -->
<div class="footer-bottom">

<span>
© 2026 FASHION DECAY
</span>

</div>

</footer>

<script>

let topBar = document.getElementById("topBar");

window.addEventListener("scroll", () => {

    if(window.scrollY > 80){

        topBar.style.transform = "translateY(-100%)";

    }else{

        topBar.style.transform = "translateY(0)";

    }

});

</script>

<script src="/aFashionDecay/js/app.js"></script>

</body>
</html>