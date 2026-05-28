<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("includes/db.php");
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>FASHION DECAY</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/faq.css">
  <!-- Iconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="img/logo3.jpeg">

  <!-- Fuentes -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- POP UP -->
 <div class="top-bar" id="topBar">

  <span>
    ✦ 10% OFF AL CREAR TU CUENTA ✦
    CAMBIOS Y DEVOLUCIONES EN 14 DÍAS ✦
    ENVÍOS A TODO PACHUCA ✦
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


<!-- HERO -->
<section class="faq-hero">

  <div class="faq-overlay"></div>

  <div class="faq-content">

    <span class="faq-mini">
      SUPPORT // HELP
    </span>

    <h1>
      PREGUNTAS FRECUENTES
    </h1>

    <p>
      Todo lo que necesitas saber sobre
      envíos, pedidos y personalizados.
    </p>

  </div>

</section>

<!-- FAQ -->
<section class="faq-container">

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Cuánto tarda el envío?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Los pedidos son procesados en un plazo
        de 2 a 7 días hábiles dependiendo del
        tipo de prenda y personalización.
      </p>

    </div>

  </div>

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Hacen envíos a todo Pachuca?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Sí. Realizamos envíos locales y
        compartimos guía de rastreo una vez
        enviado el paquete.
      </p>

    </div>

  </div>

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Las prendas son nuevas?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Algunas piezas son vintage o reutilizadas.
        Todas pasan por un proceso de limpieza,
        selección y restauración.
      </p>

    </div>

  </div>

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Puedo pedir un diseño personalizado?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Sí ♡ Puedes enviarnos tu inspiración
        desde la sección PERSONALIZADO.
      </p>

    </div>

  </div>

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Aceptan devoluciones?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Sí, excepto en prendas completamente
        personalizadas o hechas bajo pedido.
      </p>

    </div>

  </div>

  <!-- ITEM -->
  <div class="faq-item">

    <button class="faq-question">
      ¿Cómo sé si mi compra fue confirmada?
      <span>+</span>
    </button>

    <div class="faq-answer">

      <p>
        Después del pago recibirás confirmación
        y actualización del estado de tu pedido.
      </p>

    </div>

  </div>

</section>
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
</body> 
<script>

const preguntas =
document.querySelectorAll(".faq-question");

preguntas.forEach(btn => {

    btn.addEventListener("click", () => {

        let answer =
        btn.nextElementSibling;

        let icono =
        btn.querySelector("span");

        answer.classList.toggle("active");

        if(answer.classList.contains("active")){

            icono.style.transform = "rotate(45deg)";

        }else{

            icono.style.transform = "rotate(0deg)";
        }

    });

});

</script>
</html>