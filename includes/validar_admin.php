<?php
session_start();

// Verificamos si el usuario ha iniciado sesión usando las variables de sesión actuales
if (!isset($_SESSION['user_id'])) {
    // Si no hay sesión activa, redirigir al login
    header("Location: ../iniciar_sesion.php");
    exit();
}

// Se ha eliminado la verificación de rol ('admin') ya que la columna 'rol' no existe.
// Ahora cualquier usuario logueado podría acceder si conoce la URL.
?>
