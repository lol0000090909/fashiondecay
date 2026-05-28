<?php
session_start();
include("includes/db.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $fecha = $_POST['fecha'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $terminos = isset($_POST['terminos']) ? 1 : 0;

    $sql = "INSERT INTO clientes
    (nombre, apellido, email, telefono, direccion, password, fecha_nacimiento, acepta_terminos)
    
    VALUES
    ('$nombre','$apellido','$email','$telefono','$direccion','$password','$fecha','$terminos')";

    if($conn->query($sql)){

    // obtener ID del cliente recién creado
    $cliente_id = $conn->insert_id;

    // guardar sesión
    $_SESSION['cliente_id'] = $cliente_id;

    $_SESSION['nombre'] = $nombre;

    echo "
    <script>
    alert('Cuenta creada ');
    window.location='index.php';
    </script>
    ";

} else {
    echo "Error: " . $conn->error;
} 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>JOIN THE DECAY</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/registro.css">

<link rel="icon" type "image/png" href="img/logo3.jpeg" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">FASHION DECAY</div>

  <div class="nav-right">
    <ul>
      <li><a href="index.php">COLECCIONES</a></li>
      <li><a href="personalizado.php">PERSONALIZADO</a></li>
    </ul>

    <div class="icons">
  <a href="carrito.php" class="cart-icon">
    <i class="bi bi-bag"></i>
    <span id="contador-carrito">0</span>
  </a>

<?php if(isset($_SESSION['cliente_id'])){ ?>

<a 
  href="logout.php" 
  class="user-icon"
  onclick="return confirm('¿Seguro que quieres cerrar sesión?');"
>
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
<section class="registro-container">

    <div class="registro-box">

        <h1>JOIN THE DECAY</h1>
        <p>Crea tu cuenta y guarda tus outfits favoritos.</p>

        <form method="POST">

            <div class="doble">
                <input type="text" name="nombre" placeholder="Nombre*" required>

                <input type="text" name="apellido" placeholder="Apellido*" required>
            </div>

            <input type="email" name="email" placeholder="Correo electrónico*" required>

            <input type="password" name="password" placeholder="Contraseña*" required>

            <input type="text" name="telefono" placeholder="Teléfono*" required>

            <textarea name="direccion" placeholder="Dirección*" required></textarea>

            <label class="fecha-label">Fecha de nacimiento</label>

            <input type="date" name="fecha">

            <div class="terminos">
                <input type="checkbox" name="terminos" required>

                <label>
                    Acepto los 
                    <a href="terminos.php">términos y condiciones</a>
                </label>
            </div>

            <button type="submit" name="registrar">
                CREAR CUENTA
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