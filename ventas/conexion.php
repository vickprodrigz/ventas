<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "taller_ventas";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// Asegurar codificación UTF-8
$conn->set_charset("utf8mb4");
?>