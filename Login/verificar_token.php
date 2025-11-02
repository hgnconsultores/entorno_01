<?php
// Ejemplo de mensajes de depuración en index.php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || !isset($_SESSION['token'])) {
    // Redirigir a la página de inicio de sesión si no está autenticado
    header("Location: index.php");
    exit();
}

// Verificar el token (puedes ajustar la lógica según tus necesidades)
if ($_SESSION['token'] !== $_GET['token']) {
    // Depuración
    echo "Token no coincide. Token en sesión: {$_SESSION['token']}, Token en URL: {$_GET['token']}";
    // Redirigir a la página de inicio de sesión si el token no coincide
    header("Location: index.php");
    exit();
}

?>
