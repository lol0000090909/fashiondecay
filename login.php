<?php
session_start();
include("includes/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM clientes WHERE email='$email'";

    $resultado = $conn->query($sql);

    if($resultado->num_rows > 0){

        $cliente = $resultado->fetch_assoc();

        // verificar password
        if(password_verify($password, $cliente['password'])){

            $_SESSION['cliente_id'] = $cliente['cliente_id'];

            $_SESSION['nombre'] = $cliente['nombre'];

            header("Location:index.php");

        } else {

            echo "<script>alert('Contraseña incorrecta');</script>";

        }

    } else {

        echo "<script>alert('Usuario no encontrado');</script>";

    }

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">

<title>LOGIN | FASHION DECAY</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/registro.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
 <link rel="icon" type="image/png" href="img/logo3.jpeg">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

<section class="registro-container">

<div class="registro-box">

<h1>WELCOME BACK</h1>

<p>Inicia sesión para continuar.</p>

<form method="POST">

<input type="email" name="email" placeholder="Correo*" required>

<input type="password" name="password" placeholder="Contraseña*" required>

<button type="submit" name="login">
INICIAR SESIÓN
</button>

</form>
<div class="registro-link">

    <p>
        ¿No tienes cuenta?
    </p>

    <a href="registro.php">
        CREAR CUENTA
    </a>

</div>
</div>

</section>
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