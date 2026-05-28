console.log("app.js cargado");

// =========================
// AGREGAR CARRITO
// =========================
window.agregarCarrito = function(id) {

  console.log("CLICK detectado:", id);

  fetch("/aFashionDecay/obtener_productos.php")
    .then(res => res.json())
    .then(data => {

      let producto = data.find(p => String(p.id) === String(id));

      // CUSTOM FIX
      if (!producto) {

        let producto = data.find(
  p => String(p.id) === String(id)
);

        producto = custom[id];
      }

      if (!producto) {
        console.log("Producto no encontrado:", id);
        return;
      }

      let carrito =
        JSON.parse(localStorage.getItem("carrito")) || [];

      carrito.push(producto);

      localStorage.setItem("carrito", JSON.stringify(carrito));

      actualizarContador();

      alert("Producto agregado (*´▽`*)");

    });
};


// =========================
// CONTADOR (ESTO FALTABA)
// =========================
function actualizarContador() {

  let carrito =
    JSON.parse(localStorage.getItem("carrito")) || [];

  let contador =
    document.getElementById("contador-carrito");

  if (contador) {
    contador.innerText = carrito.length;
  }
}

// inicializar
actualizarContador();