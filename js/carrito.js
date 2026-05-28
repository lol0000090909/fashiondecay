let carrito =
  JSON.parse(localStorage.getItem("carrito")) || [];

let contenedor =
  document.getElementById("contenedor-carrito");

let totalElemento =
  document.getElementById("total");

contenedor.innerHTML = "";

let total = 0;

if (carrito.length === 0) {

  contenedor.innerHTML =
    "<p style='padding:40px;'>¡Tu carrito está vacío!</p>";

} else {

  carrito.forEach(producto => {

    total += Number(producto.precio);

    contenedor.innerHTML += `
      <div class="card">

        <img src="/aFashionDecay/${producto.imagen}">

        <div class="card-info">

          <h3>${producto.tipo}</h3>

          <p>$${producto.precio}</p>

          <button onclick="eliminar('${producto.id}')">
            Eliminar
          </button>

        </div>

      </div>
    `;
  });

  totalElemento.innerText = "Total: $" + total.toFixed(2);
}

function eliminar(id) {

  let carrito =
    JSON.parse(localStorage.getItem("carrito")) || [];

  carrito = carrito.filter(p => p.id != id);

  localStorage.setItem("carrito", JSON.stringify(carrito));

  location.reload();
}