<?php

session_start();

include("includes/db.php");

if(!isset($_SESSION['cliente_id'])){

    echo "
    <script>
    alert('Inicia sesión primero');
    window.location='login.php';
    </script>
    ";

    exit();

}

$id_cliente = $_SESSION['cliente_id'];

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $pedido_id = $_POST['pedido_id'];
    $motivo = $_POST['motivo'];
    $descripcion = $_POST['descripcion'];

    // imagen
    $nombreImagen = $_FILES['imagen']['name'];
    $tmp = $_FILES['imagen']['tmp_name'];

    $ruta = "img/devoluciones/" . time() . "_" . $nombreImagen;

    move_uploaded_file($tmp, $ruta);

    // estado inicial
    $estado = "Pendiente";

    // fecha actual
    $fecha = date("Y-m-d");

    // INSERT
    $sql = "INSERT INTO devoluciones
    (id_cliente, pedido_id, motivo, descripcion, imagen, estado, fecha)

    VALUES

    ('$id_cliente', '$pedido_id', '$motivo', '$descripcion', '$ruta', '$estado', '$fecha')";

    if($conn->query($sql)){

        echo "
        <script>
        alert('Solicitud enviada correctamente ♡');
        window.location='devoluciones.php';
        </script>
        ";

    }else{

        echo 'Error: ' . $conn->error;

    }

}

?>