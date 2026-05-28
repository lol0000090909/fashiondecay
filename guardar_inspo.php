<?php

session_start();

include("includes/db.php");

// CLIENTE OPCIONAL
$id_cliente = isset($_SESSION['cliente_id'])
? $_SESSION['cliente_id']
: "NULL";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $descripcion = $_POST['descripcion'];
    $talla = $_POST['talla'];
    $contacto = $_POST['contacto'];
    $paquete = $_POST['paquete'];

    // FULL FIT
    if($paquete == "FULL FIT"){

        $tipo = implode(", ", $_POST['prendas']);

    }else{

        $tipo = $_POST['tipo'];

    }

    // PRECIOS
    $precio = 0;

    if($paquete == "BÁSICO"){

        $precio = 350;

    }elseif($paquete == "FULL FIT"){

        $precio = 900;

    }elseif($paquete == "PRENDA CON DISEÑO"){

        $precio = 600;

    }

    // IMAGEN
    $nombreImagen = $_FILES['imagen']['name'];
    $tmp = $_FILES['imagen']['tmp_name'];

    $ruta = "img/inspo/" . time() . "_" . $nombreImagen;

    move_uploaded_file($tmp, $ruta);

    // INSERTAR
    $sql = "INSERT INTO inspiraciones(
        id_cliente,
        url,
        descripcion,
        talla,
        contacto,
        paquete,
        estado,
        tipo,
        precio
    ) VALUES (
        '$id_cliente',
        '$ruta',
        '$descripcion',
        '$talla',
        '$contacto',
        '$paquete',
        'Pendiente',
        '$tipo',
        '$precio'
    )";

    // EJECUTAR
    if($conn->query($sql)){

        header("Location: gracias.php");
        exit();

    }else{

        echo "Error: " . $conn->error;

    }

}
?>