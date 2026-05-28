<?php 
include("includes/db.php"); 
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8">

  <title>Carrito | Fashion Decay</title>

  <link rel="stylesheet" href="/aFashionDecay/css/styles.css">
  <link rel="stylesheet" href="/aFashionDecay/css/carrito.css">

  <!-- ICONOS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- FAVICON -->
  <link rel="icon" type="image/png" href="img/logo3.jpeg">

  <!-- FUENTES -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

</head>

<body>
<div class="top-bar" id="topBar">

  <span>
    ✦ 10% OFF AL CREAR TU CUENTA ✦
    CAMBIOS Y DEVOLUCIONES EN 14 DÍAS ✦
    ENVÍOS A TODO MÉXICO ✦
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

      <!-- LOGIN / LOGOUT -->
      <?php if(isset($_SESSION['cliente_id'])){ ?>

        <a href="#" class="user-icon" onclick="cerrarSesion()">
          <i class="bi bi-box-arrow-right"></i>
        </a>

      <?php } else { ?>

        <a href="login.php" class="user-icon">
          <i class="bi bi-person"></i>
        </a>

      <?php } ?>

    </div>

  </div>

</nav>

<!-- TITULO -->
<h2 style="padding:40px;">
  TU CARRITO
</h2>

<!-- PRODUCTOS -->
<div id="contenedor-carrito" class="productos"></div>

<!-- TOTAL -->
<h3 id="total" style="padding:40px;"></h3>

<!-- BOTON -->
<a href="checkout.php">
    <button class="btn-comprar">
        COMPRAR
    </button>
</a>

<!-- FOOTER -->
<footer class="footer">

  <div class="footer-grid">

    <!-- BRAND -->
    <div class="footer-col">

      <h2>FASHION DECAY</h2>

      <p>
        Streetwear, outfits personalizados y
        moda sustentable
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
      <a href="registro.php">CUENTA</a>

    </div>

    <!-- INFO -->
    <div class="footer-col">

      <h3>INFO</h3>

      <a href="faq.php">FAQ</a>
      <a href="terminos.php">Términos</a>
      <a href="privacidad.php">Privacidad</a>
      <a href="devoluciones.php">
       Quejas y devoluciones
         </a>

    </div>

    <!-- SOCIAL -->
    <div class="footer-col">

      <h3>SÍGUENOS</h3>

      <div class="footer-socials">

        <a href="https://instagram.com/fashion.decay" target="_blank">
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

    <div class="footer-socials">

      <a href="https://instagram.com/fashion.decay" target="_blank">
        <i class="bi bi-instagram"></i>
      </a>

    </div>

  </div>

</footer>

<!-- SCRIPT LOGOUT -->
<script>

function cerrarSesion(){

    let confirmar = confirm("¿Seguro que quieres cerrar sesión?");

    if(confirmar){
        window.location = "logout.php";
    }

}

</script>

<!-- JS -->
<script src="/aFashionDecay/js/app.js"></script>
<script src="/aFashionDecay/js/carrito.js"></script>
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
</body>
</html>