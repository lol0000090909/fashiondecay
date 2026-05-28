<?php
$conn = new mysqli("localhost", "root", "contrasena1", "fashiondecay");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

