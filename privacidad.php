<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Privacidad y Políticas | Fashion Decay</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/aFashionDecay/css/styles.css">

    <!-- ICONOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- FUENTES -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <!-- FAVICON -->
    <link rel="icon" type="image/png" href="img/logo3.jpeg">

<style>
  :root {
  --negro: #0a0a0a;
  --gris: #111;
  --gris2: #1f1f1f;

  --naranja: #ff5a1f;
  --azul: #3a86ff;
  --morado: #8338ec;

  --blanco: #f1f1f1;
}

body{
    margin:0;
    background:var(--negro);
    color:var(--blanco);
    font-family:'Montserrat',sans-serif;
}

/* HERO */
.privacy-hero{

    height:55vh;

    background:
    linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.85)),
    url('/aFashionDecay/img/headerP2.jpeg');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;

    position:relative;
    overflow:hidden;
}

.privacy-hero::after{

    content:"";

    position:absolute;
    inset:0;

    background:
    linear-gradient(
        90deg,
        rgba(131,56,236,.12),
        rgba(255,90,31,.08)
    );

}

.privacy-hero div{
    position:relative;
    z-index:2;
}

.privacy-hero h1{

    font-size:75px;

    font-family:'Orbitron',sans-serif;

    letter-spacing:6px;

    margin:0;

    text-shadow:
    0 0 10px rgba(131,56,236,.6);

}

.privacy-hero p{

    color:#bdbdbd;

    margin-top:20px;

    letter-spacing:2px;

    font-size:14px;
}

/* CONTENIDO */
.privacy-container{

    max-width:1300px;

    margin:auto;

    padding:100px 60px;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:35px;
}

/* CARDS */
.policy-card{

    background:
    linear-gradient(
        145deg,
        rgba(17,17,17,.95),
        rgba(10,10,10,.95)
    );

    border:1px solid #1f1f1f;

    border-radius:18px;

    padding:35px;

    position:relative;

    overflow:hidden;

    transition:.4s;
}

/* glow */
.policy-card::before{

    content:"";

    position:absolute;

    width:200px;
    height:200px;

    background:rgba(131,56,236,.08);

    border-radius:50%;

    top:-80px;
    right:-80px;

    transition:.5s;
}

.policy-card:hover{

    transform:translateY(-8px);

    border-color:var(--morado);

    box-shadow:
    0 0 25px rgba(131,56,236,.25);

}

.policy-card:hover::before{

    transform:scale(1.3);

}

/* TITULOS */
.policy-card h2{

    font-family:'Orbitron',sans-serif;

    font-size:20px;

    letter-spacing:2px;

    margin-bottom:25px;

    color:var(--blanco);

    display:flex;
    align-items:center;
    gap:12px;
}

.policy-card h2 i{

    color:var(--naranja);

    font-size:22px;
}

/* LISTA */
.policy-card ul{

    padding-left:18px;

    margin:0;
}

.policy-card li{

    margin-bottom:18px;

    color:#b7b7b7;

    line-height:1.8;

    font-size:14px;
}

/* FOOTER */
.footer-copy{

    border-top:1px solid #161616;

    padding:35px;

    text-align:center;

    color:#777;

    letter-spacing:2px;

    font-size:12px;

    font-family:'Orbitron',sans-serif;
}

/* RESPONSIVE */
@media(max-width:800px){

    .privacy-hero h1{
        font-size:45px;
    }

    .privacy-container{
        padding:70px 25px;
    }

}
</style>

</head>

<body>

<!-- HERO -->
<section class="privacy-hero">

    <div>

        <h1>PRIVACIDAD & POLÍTICAS</h1>

        <p>
            Fashion Decay protege tu información,
            tus diseños y tu experiencia de compra.
        </p>

    </div>

</section>

<!-- CONTENIDO -->
<div class="privacy-container">

    <!-- PRIVACIDAD -->
    <div class="policy-card">

        <h2>
            <i class="bi bi-shield-lock"></i>
            Privacidad de datos
        </h2>

        <ul>

            <li>
                Los datos personales del cliente serán confidenciales y utilizados únicamente para contacto, envíos y seguimiento de pedidos.
            </li>

            <li>
                Fashion Decay no compartirá información personal con terceros sin autorización.
            </li>

            <li>
                Las imágenes enviadas para personalizaciones serán utilizadas únicamente para elaborar el pedido.
            </li>

            <li>
                El cliente puede solicitar la eliminación de sus datos en cualquier momento.
            </li>

        </ul>

    </div>

    <!-- ENVÍOS -->
    <div class="policy-card">

        <h2>
            <i class="bi bi-box-seam"></i>
            Envíos y entregas
        </h2>

        <ul>

            <li>
                Los pedidos serán entregados en un plazo aproximado de 7 días hábiles.
            </li>

            <li>
                Los pedidos personalizados pueden requerir más tiempo dependiendo de la complejidad del diseño.
            </li>

            <li>
                Los costos de envío pueden aumentar fuera del área de cobertura.
            </li>

            <li>
                En zonas cercanas se podrá acordar entrega presencial.
            </li>

        </ul>

    </div>

    <!-- CAMBIOS -->
    <div class="policy-card">

        <h2>
            <i class="bi bi-arrow-repeat"></i>
            Cambios y devoluciones
        </h2>

        <ul>

            <li>
                Si existe un error en el producto recibido, el cliente podrá solicitar cambio o reembolso.
            </li>

            <li>
                Problemas de talla deberán reportarse en un máximo de 14 días.
            </li>

            <li>
                La prenda deberá devolverse en buenas condiciones para aplicar cambios.
            </li>

            <li>
                No habrá devolución si el cliente pierde su comprobante de pago.
            </li>

        </ul>

    </div>

    <!-- CONDUCTA -->
    <div class="policy-card">

        <h2>
            <i class="bi bi-heart"></i>
            Comunidad y respeto
        </h2>

        <ul>

            <li>
                Fashion Decay no discrimina por género, orientación, religión, raza o identidad.
            </li>

            <li>
                Cualquier reporte de mal trato será revisado inmediatamente.
            </li>

            <li>
                Las quejas serán respondidas en un máximo de 48 horas.
            </li>

        </ul>

    </div>

</div>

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