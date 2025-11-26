<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: iniciar_sesion.php');
    exit;
}

include 'includes/header.php';
?>

<div class="contenedor-formulario">
    <div class="tarjeta-formulario">
        <h2 class="titulo-formulario">Editar Perfil</h2>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alerta alerta-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['exito'])): ?>
            <div class="alerta alerta-exito">
                <?php echo $_SESSION['exito']; unset($_SESSION['exito']); ?>
            </div>
        <?php endif; ?>
        
        <form action="php/editar_perfil.php" method="POST">
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Nombre completo</label>
                <input type="text" class="entrada-formulario" name="nombre_completo" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
            </div>

            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Correo electrónico</label>
                <input type="email" class="entrada-formulario" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" required>
            </div>

            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Nueva Contraseña (opcional)</label>
                <input type="password" class="entrada-formulario" name="contrasena" placeholder="Dejar en blanco para mantener la actual">
            </div>

            <button type="submit" class="boton-formulario">Guardar cambios</button>
        </form>
        
        <div class="pie-formulario">
            <a href="usuario.php" class="enlace-formulario">Volver al perfil</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
