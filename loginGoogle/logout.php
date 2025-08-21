<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Limpiar sesión
session_destroy();

// Redirigir a login
header('Location: index.php');
exit();
?>