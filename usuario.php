<?php
// Iniciamos sesión solo si no está iniciada para evitar errores
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevenir caché para que no pueda volver atrás
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

if (!isset($_SESSION['user_id'])) {
    header('Location: iniciar_sesion.php');
    exit;
}

include 'includes/header.php';
?>

<div class="contenedor" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 2rem 0;">
    <div class="tarjeta-formulario" style="margin: 0 auto;">
        <h2 class="titulo-formulario">¡Bienvenido a la manada, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        
        <p style="text-align: center; color: var(--texto-secundario); margin-bottom: 1.5rem;">
            Has ingresado correctamente al territorio de Lobo's Gang.
        </p>

        <div style="background-color: var(--fondo); padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">
            <h3 style="color: var(--morado-principal); margin-bottom: 0.5rem; text-align: center;">
                Datos de tu perfil:
            </h3>

            <p style="text-align: center;">
                <strong>Nombre del lobo:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </p>

            <p style="text-align: center;">
                <strong>Correo de contacto:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?>
            </p>

            <p style="text-align: center;">
                <strong>ID en la manada:</strong> <?php echo $_SESSION['user_id']; ?>
            </p>
        </div>

        <!-- Botones para editar y eliminar -->
        <div style="display: flex; gap: 1rem; flex-direction: column;">
            <a href="usuario_editar.php" class="boton-formulario" style="text-align: center; text-decoration: none; background-color: var(--morado-principal);">
                Editar
            </a>
            <a href="php/usuario_eliminar.php" 
               class="boton-formulario" 
               style="text-align: center; text-decoration: none; background-color: var(--rojo-error); border: 1px solid var(--rojo-error); color: white;"
               onclick="return confirm('¿Estás seguro de que deseas darte de baja de la manada? Esta acción no se puede deshacer.')">
                Eliminar cuenta
            </a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
