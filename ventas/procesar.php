<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST ['nombre'] = $_POST ['nombre']??'';
    $password = $_POST ['clave']??'';
    $email = $_POST ['correo']??'';
if ($nombre == 'Victoria' && $password == '123456') {
    $_SESSION['nombre'] = $nombre;
    header('Location: menu.php');
    exit();
} else {
   header('Location: login.php');
    exit();

}
}
?>