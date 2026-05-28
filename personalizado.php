<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include("includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8">

  <title>Personalizado | Fashion Decay</title>

  <link rel="stylesheet" href="/aFashionDecay/css/styles.css">
  <link rel="stylesheet" href="/aFashionDecay/css/personalizado.css">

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

<!-- HERO -->
<section class="hero-personalizado">

  <div class="hero-overlay"></div>

  <div class="hero-content">

    <h1>CREAMOS TU ESTILO</h1>

    <p>
      Diseños exclusivos, outfits personalizados
      y arte textil hecho para ti.
    </p>

  </div>

</section>

<!-- COMO FUNCIONA -->
<section class="como">

  <h2>¿CÓMO FUNCIONA?</h2>

  <div class="pasos">

    <div>1. Elige tu paquete</div>

    <div>2. Envíanos tu inspo</div>

    <div>3. Creamos tu outfit</div>

  </div>

</section>



  <!-- PAQUETES -->
<section class="paquetes">

  <h2>ELIGE TU EXPERIENCIA</h2>

  <div class="cards-paquetes">

    <!-- BASICO -->
    <div class="paq">

      <h3>BÁSICO</h3>

      <p>
        1 prenda personalizada
      </p>

      <button 
        type="button"
        onclick="seleccionarPaquete('BÁSICO')"
      >
        ESCOGER
      </button>

    </div>

    <!-- FULL FIT -->
    <div class="paq">

      <h3>FULL FIT</h3>

      <p>
        Outfit completo diseñado para ti
      </p>

      <button 
        type="button"
        onclick="seleccionarPaquete('FULL FIT')"
      >
        ESCOGER
      </button>

    </div>

    <!-- ART CUSTOM -->
    <div class="paq">

      <h3>ART CUSTOM</h3>

      <p>
        Pintura textil exclusiva y artística
      </p>

      <button 
        type="button"
        onclick="seleccionarPaquete('PRENDA CON DISEÑO')"
      >
        ESCOGER
      </button>

    </div>

  </div>

</section>
<!-- GALERIA -->
<section class="galeria-custom">

  <h2>NUESTROS DISEÑOS</h2>

  <p class="galeria-texto">
    Ejemplos de ropa personalizada que hemos realizado
  </p>

  <div class="productos">

  <?php

  $sql = "SELECT * FROM disenos
          WHERE tipo='personalizado'";

  $result = $conn->query($sql);

  if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){

  ?>

    <div class="card">

      <img
        src="/aFashionDecay/<?php echo $row['imagen']; ?>"
        alt="<?php echo $row['descripcion']; ?>"
      >

      <div class="card-info">

        <h3>
          <?php echo $row['descripcion']; ?>
        </h3>

        <p>
          $<?php echo $row['precio_extra']; ?>
        </p>

        <button
          onclick="agregarCarrito('custom-<?php echo $row['diseno_id']; ?>')"
        >
          AGREGAR
        </button>

      </div>

    </div>

  <?php

    }

  } else {

    echo "
    <p style='color:white; text-align:center; width:100%;'>
      No hay diseños personalizados.
    </p>
    ";

  }

  ?>

  </div>

</section>
<!-- DISEÑOS -->
<section class="disenos">

  <h2>PLANTILLAS DISPONIBLES</h2>

  <div class="productos">

  <?php

$sql = "SELECT * FROM disenos
        WHERE tipo='plantilla'";

$result = $conn->query($sql);

if(!$result){
    die("Error SQL: " . $conn->error);
}

if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){

?>

<div class="card">

  <img 
    src="/aFashionDecay/<?php echo $row['imagen']; ?>" 
    alt="<?php echo $row['tipo']; ?>"
  >

  <div class="card-info">

    <h3>
      <?php echo $row['tipo']; ?>
    </h3>

    <p>
      <?php echo $row['descripcion']; ?>
    </p>

    <span>
      +$<?php echo $row['precio_extra']; ?>
    </span>


       <div class="custom-buttons">

  <button
    onclick="irFormulario('<?php echo $row['tipo']; ?>')"
  >
    PERSONALIZAR
  </button>


</div>

  </div>

</div>
  <?php

    }

  } else {

    echo "
    <p style='color:white; text-align:center; width:100%;'>
      No hay diseños disponibles.
    </p>
    ";

  }

  ?>

  </div>

</section>

<!-- FORMULARIO -->
<section class="formulario" id="formulario-inspo">

  <h2>ENVÍANOS TU INSPO</h2>

  <p class="texto-form">
    Cuéntanos tu idea y crearemos algo único.
  </p>

  <form 
    action="guardar_inspo.php" 
    method="POST" 
    enctype="multipart/form-data"
  >

    <!-- PAQUETE -->
    <input 
      type="hidden" 
      name="paquete" 
      id="paqueteSeleccionado"
    >

    <!-- IMAGEN -->
    <label>
      Sube tu inspiración
    </label>

    <input 
      type="file" 
      name="imagen" 
      accept="image/*"
      required
    >

    <!-- DESCRIPCION -->
    <textarea 
      name="descripcion"
      id="descripcionDiseño"
      placeholder="Describe tu idea..."
      required
    ></textarea>

    <!-- TIPO NORMAL -->
<div id="tipo-normal">

  <select name="tipo" id="tipoSimple">

    <option value="">
      Tipo de prenda
    </option>

    <option>Hoodie</option>
    <option>Playera</option>
    <option>Pantalón</option>
    <option>Chamarra</option>

  </select>

</div>

<!-- FULL FIT -->
<div id="fullfit-opciones" style="display:none;">

  <p class="fullfit-title">
    Escoge las prendas para tu FULL FIT
  </p>

  <label>
    <input type="checkbox" name="prendas[]" value="Hoodie">
    Hoodie
  </label>

  <label>
    <input type="checkbox" name="prendas[]" value="Playera">
    Playera
  </label>

  <label>
    <input type="checkbox" name="prendas[]" value="Pantalón">
    Pantalón
  </label>

  <label>
    <input type="checkbox" name="prendas[]" value="Chamarra">
    Chamarra
  </label>


</div>

    <!-- TALLA -->
    <select name="talla" required>

      <option value="">
        Talla
      </option>

      <option>XS</option>
      <option>S</option>
      <option>M</option>
      <option>L</option>
      <option>XL</option>

    </select>

    <!-- CONTACTO -->
    <input 
      type="text" 
      name="contacto" 
      placeholder="Instagram o WhatsApp"
      required
    >

    <!-- BOTON -->
    <button type="submit">
      ENVIAR INSPO
    </button>

  </form>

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
<!-- JS -->
<script>

function seleccionarPaquete(nombre){

    // mostrar formulario
    document.getElementById("formulario-inspo").style.display = "block";

    // guardar paquete
    document.getElementById("paqueteSeleccionado").value = nombre;

    // descripción automática
    document.getElementById("descripcionDiseño").value =
    "Quiero el paquete: " + nombre;

    // FULL FIT
    if(nombre === "FULL FIT"){

        document.getElementById("fullfit-opciones").style.display = "flex";

        document.getElementById("tipo-normal").style.display = "none";

    }else{

        document.getElementById("fullfit-opciones").style.display = "none";

        document.getElementById("tipo-normal").style.display = "block";

    }

    // scroll
    document.getElementById("formulario-inspo")
    .scrollIntoView({
        behavior: "smooth"
    });

}

function irFormulario(diseno){

    // mostrar formulario
    document.getElementById("formulario-inspo").style.display = "block";

    // scroll
    document.getElementById("formulario-inspo")
    .scrollIntoView({
        behavior: "smooth"
    });

    // autocompletar descripción
    document.getElementById("descripcionDiseño").value =
    "Quiero personalizar el diseño: " + diseno;

}

function cerrarSesion(){

    let confirmar = confirm("¿Seguro que quieres cerrar sesión?");

    if(confirmar){
        window.location = "logout.php";
    }

}

</script>

<script src="/aFashionDecay/js/app.js"></script>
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