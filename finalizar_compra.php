<?php
date_default_timezone_set('America/Mexico_City');
session_start();

include("includes/db.php");

if(!isset($_SESSION['cliente_id'])){

    header("Location: login.php");
    exit();
}

$id_cliente = $_SESSION['cliente_id'];

$direccion = $_POST['direccion'];

$metodo = $_POST['metodo'];

$total = $_POST['total'];

$fecha = date("Y-m-d");

$estado = "Pendiente";

$carrito = json_decode($_POST['carrito']);
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];

// CREAR PEDIDO
$sqlPedido = "INSERT INTO pedidos
(id_cliente, fecha, estado, direccion_envio, nombre, telefono, correo, metodo_pago)

VALUES

('$id_cliente', CURDATE(), 'Pendiente', '$direccion', '$nombre', '$telefono', '$correo', '$metodo')";


if($conn->query($sqlPedido)){

    $id_pedido = $conn->insert_id;

    // OBTENER PRODUCTOS
    $sqlProductos = "SELECT * FROM ropa";

    $resultado = $conn->query($sqlProductos);

    $productos = [];

    while($row = $resultado->fetch_assoc()){

        $productos[] = $row;

    }

    // GUARDAR DETALLES
    foreach($carrito as $idProducto){

        foreach($productos as $producto){

            if($producto['ropa_id'] == $idProducto){

                $ropa_id = $producto['ropa_id'];

                $precio = $producto['precio'];

                $sqlDetalle = "INSERT INTO detalle_pedido
                (id_pedido, ropa_id, cantidad, precio_unitario)

                VALUES
                ('$id_pedido','$ropa_id','1','$precio')";

                $conn->query($sqlDetalle);

            }

        }

    }

    // GUARDAR PAGO
    $sqlPago = "INSERT INTO pagos
    (id_pedido, metodo, monto, fecha)

    VALUES
    ('$id_pedido','$metodo','$total','$fecha')";

    $conn->query($sqlPago);

    echo "
    <script>

    localStorage.removeItem('carrito');

    alert('Pedido realizado correctamente');

    window.location='index.php';

    </script>
    ";

} else {

    echo 'Error: ' . $conn->error;

}

?>