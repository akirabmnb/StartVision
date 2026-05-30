<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    // Si no hay sesión activa → redirigir al login
    header("Location: IniciarSesion.php");
    exit();
}
?>
