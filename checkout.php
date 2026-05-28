<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['cliente_id'])){
    
    echo "
    <script>
    alert('Inicia sesión o crea una cuenta para comprar ♡');
    window.location='login.php';
    </script>
    ";

    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Checkout | Fashion Decay</title>

<link rel="stylesheet" href="/aFashionDecay/css/styles.css">
<link rel="stylesheet" href="/aFashionDecay/css/checkout.css">
 <link rel="icon" type="image/png" href="img/logo3.jpeg">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap" rel="stylesheet">

</head>

<body>

<section class="checkout-container">

    <div class="checkout-box">

        <h1>FINALIZAR COMPRA</h1>

        <form action="finalizar_compra.php" method="POST">

            <!-- NOMBRE -->
            <input 
                type="text"
                name="nombre"
                placeholder="Nombre completo"
                required
            >

            <!-- TOTAL -->
            <input 
                type="hidden" 
                name="total" 
                id="inputTotal"
            >
           
            <!-- CUPON -->
              <input type="hidden" name="cupon" id="cuponAplicado">
            <!-- CARRITO -->
            <input 
                type="hidden" 
                name="carrito" 
                id="inputCarrito"
            >

            <!-- DIRECCION -->
            <textarea
                name="direccion"
                placeholder="Dirección de envío"
                required
            ></textarea>

            <!-- TELEFONO -->
            <input
                type="text"
                name="telefono"
                placeholder="Teléfono"
                required
            >
           <!--   EMAIL -->
            <input
              type="email"
              name="correo"
             placeholder="Correo electrónico"
             required>


             <!-- NEWSLETTER -->
            <div class="newsletter-box">

            <label class="check-container">

           <input type="checkbox" id="newsletterCheck">

          <span class="checkmark"></span>

            Quiero recibir noticias y descuentos exclusivos

          </label>

         <div class="descuento-msg" id="descuentoMsg">
        ✦ Obtén 10% OFF en tu primer pedido al iniciar sesión
         </div>

</div>


            <!-- METODO -->
            <select name="metodo" required>

                <option value="">
                    Método de pago
                </option>

                <option value="Transferencia">
                    Transferencia
                </option>

                <option value="Tarjeta">
                    Tarjeta
                </option>

                <option value="OXXO">
                    OXXO
                </option>

            </select>

            <!-- CUPON -->
            <div class="cupon-box">

             <input
              type="text"
            id="cuponInput"
           placeholder="Código de descuento">

           <button type="button" onclick="aplicarCupon()">
            APLICAR
           </button>

            </div>

         <p id="mensajeCupon"></p>
             <!-- RESUMEN -->
       <div class="resumen">

    <h3>RESUMEN</h3>

    <p>
        Subtotal:
        <strong id="subtotalResumen">
            $0
        </strong>
    </p>

    <p id="descuentoTexto" style="display:none; color:#8b5cf6;">
        Descuento:
        <strong>
            -10%
        </strong>
    </p>

    <p class="total-final">
        Total:
        <strong id="totalResumen">
            $0
        </strong>
    </p>

</div>
            <!-- BOTON -->
            <button type="submit">
                FINALIZAR PEDIDO
            </button>

        </form>

    </div>

</section>

<script>

let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

let subtotal = 0;
let descuentoCupon = 0;

// guardar carrito oculto
document.getElementById("inputCarrito").value =
JSON.stringify(carrito);


// OBTENER PRODUCTOS
fetch("/aFashionDecay/obtener_productos.php")

.then(res => res.json())

.then(data => {

    console.log("CARRITO:", carrito);
    console.log("PRODUCTOS:", data);

    carrito.forEach(item => {

    console.log("Buscando:", item);

    let producto = data.find(
        p => String(p.id) === String(item.id)
    );

        console.log(producto);

        if(producto){

            subtotal += parseFloat(producto.precio);

        }

    });

    actualizarTotal();

});


// CUPONES
function aplicarCupon(){

    let codigo =
    document.getElementById("cuponInput").value;

    codigo = codigo.toUpperCase();

    if(codigo === "WELCOME10"){

        descuentoCupon = 10;

    }else if(codigo === "DECAY15"){

        descuentoCupon = 15;

    }else if(codigo === "GRUNGE20"){

        descuentoCupon = 20;

    }else{

        document.getElementById("mensajeCupon").innerText =
        "Cupón inválido";

        return;
    }

    document.getElementById("cuponAplicado").value =
    codigo;

    document.getElementById("mensajeCupon").innerText =
    "Cupón aplicado ♡ -" + descuentoCupon + "%";

    actualizarTotal();

}


// CHECKBOX NEWSLETTER
document.getElementById("newsletterCheck")
.addEventListener("change", actualizarTotal);


// ACTUALIZAR TOTAL
function actualizarTotal(){

    let total = subtotal;

    // descuento newsletter
    let newsletter =
    document.getElementById("newsletterCheck").checked;

    if(newsletter){

        total = total * 0.90;

        document.getElementById("descuentoTexto")
        .style.display = "block";

    }else{

        document.getElementById("descuentoTexto")
        .style.display = "none";

    }

    // descuento cupón
    if(descuentoCupon > 0){

        total = total - (total * descuentoCupon / 100);

    }

    // mostrar subtotal
    document.getElementById("subtotalResumen")
    .innerText = "$" + subtotal.toFixed(2);

    // mostrar total
    document.getElementById("totalResumen")
    .innerText = "$" + total.toFixed(2);

    // guardar total oculto
    document.getElementById("inputTotal").value =
    total.toFixed(2);

}

</script>
</body>
</html>