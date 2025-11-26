<?php
require_once __DIR__ . '/../config/conexion.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir prefijo de ruta si no existe
$path = isset($path_prefix) ? $path_prefix : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro | Lobo's Gang</title>

    <link rel="stylesheet" href="<?php echo $path; ?>css/global.css">
    <link rel="stylesheet" href="<?php echo $path; ?>css/header.css">
    <link rel="stylesheet" href="<?php echo $path; ?>css/formularios.css">
    <link rel="stylesheet" href="<?php echo $path; ?>css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
<header class="cabecera-principal">
    <div class="contenedor">
        <div class="contenido-cabecera">

            <!-- Logo / Nombre -->
            <a href="<?php echo $path; ?>index.php" class="logo">Lobo's Gang</a>

            <!-- Navegación -->
            <nav class="navegacion-principal">
                <ul>

                    <li><a href="<?php echo $path; ?>index.php"><i class="fas fa-home"></i> Inicio</a></li>

                    <?php if(isset($_SESSION['user_id'])): ?>

                        <!-- Link Admin (Visible para usuarios logueados, idealmente restringir por rol) -->
                        <li><a href="<?php echo $path; ?>admin/usuarios-lista.php"><i class="fas fa-users-cog"></i> Admin</a></li>

                        <!-- Usuario en sesión -->
                        <li class="usuario-activo">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </li>

                        <li><a href="<?php echo $path; ?>usuario.php"><i class="fas fa-tachometer-alt"></i> Panel</a></li>
                        <li><a href="<?php echo $path; ?>cerrar_sesion.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>

                    <?php else: ?>

                        <li><a href="<?php echo $path; ?>iniciar_sesion.php"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a></li>
                        <li><a href="<?php echo $path; ?>crear_cuenta.php"><i class="fas fa-edit"></i> Registrarse</a></li>

                    <?php endif; ?>
                </ul>
            </nav>

        </div>
    </div>
</header>

<main>
