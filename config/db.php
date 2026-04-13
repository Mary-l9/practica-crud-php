<?php
$conexion = new mysqli("127.0.0.1", "root", "", "practica_web_db", 3307);

if ($conexion->connect_error) {
    die("Error: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>
