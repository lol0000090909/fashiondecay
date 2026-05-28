<?php
session_start();
include("includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Quejas y Devoluciones | Fashion Decay</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/devoluciones.css">

<!-- ICONOS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
 <!-- Favicon -->
 <link rel="icon" type="image/png" href="img/logo3.jpeg">

<!-- FUENTES -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

</head>

<body>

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

            <a href="carrito.php" class="cart-icon">
                <i class="bi bi-bag"></i>
            </a>

            <?php if(isset($_SESSION['cliente_id'])){ ?>

                <a href="logout.php" class="user-icon">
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
<section class="hero-devoluciones">

    <div class="overlay"></div>

    <div class="hero-content">

        <h1>QUEJAS & DEVOLUCIONES</h1>

        <p>
            Si hubo algún problema con tu pedido,
            podemos ayudarte.
        </p>

    </div>

</section>

<!-- FORMULARIO -->
<section class="devolucion-container">

    <div class="devolucion-box">

        <h2>REPORTAR PROBLEMA</h2>

        <p class="texto">
            Adjunta evidencia y describe el problema
            con tu pedido.
        </p>

        <form
            action="guardar_devolucion.php"
            method="POST"
            enctype="multipart/form-data"
        >

            <!-- ID PEDIDO -->
            <input
                type="text"
                name="pedido_id"
                placeholder="ID del pedido"
                required
            >

            <!-- MOTIVO -->
            <select name="motivo" required>

                <option value="">
                    Motivo del reporte
                </option>

                <option>
                    Prenda dañada
                </option>

                <option>
                    Error en talla
                </option>

                <option>
                    Pedido incorrecto
                </option>

                <option>
                    Pedido incompleto
                </option>

                <option>
                    Problema con diseño
                </option>

                <option>
                    Otro
                </option>

            </select>

            <!-- DESCRIPCION -->
            <textarea
                name="descripcion"
                placeholder="Describe el problema..."
                required
            ></textarea>

            <!-- IMAGEN -->
            <label class="upload-label">

                <i class="bi bi-image"></i>

                Adjuntar evidencia

            </label>

            <input
                type="file"
                name="imagen"
                accept="image/*"
                required
            >

            <!-- BOTON -->
            <button type="submit">

                ENVIAR REPORTE

            </button>

        </form>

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
</html>