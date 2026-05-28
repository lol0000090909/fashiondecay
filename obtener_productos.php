<?php

include("includes/db.php");

$productos = [];

/* ROPA NORMAL */
$sqlRopa = "SELECT 
ropa_id AS id,
tipo,
precio,
imagen,
stock
FROM ropa";

$resultRopa = $conn->query($sqlRopa);

while($row = $resultRopa->fetch_assoc()){

    $productos[] = $row;

}

/* DISEÑOS */
$sqlDisenos = "SELECT
CONCAT('custom-', diseno_id) AS id,
tipo,
precio_extra AS precio,
imagen,
999 AS stock
FROM disenos";

$resultDisenos = $conn->query($sqlDisenos);

while($row = $resultDisenos->fetch_assoc()){

    $productos[] = $row;

}

echo json_encode($productos);

?>