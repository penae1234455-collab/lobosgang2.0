<?php
require_once "../includes/validar_admin.php";
require_once "../config/db.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        // Validar si el email ya existe
        $check = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);
        
        if($check->rowCount() > 0) {
            $error = "El correo electrónico ya está registrado en la manada.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $db->prepare("INSERT INTO usuarios(nombre_completo, email, contrasena) VALUES (?, ?, ?)");
            
            if($insert->execute([$nombre, $email, $password_hash])) {
                header("Location: usuarios-lista.php");
                exit();
            } else {
                $error = "Error al registrar el usuario.";
            }
        }
    }
}

$path_prefix = '../';
include '../includes/header.php';
?>

<div class="contenedor-formulario">
    <div class="tarjeta-formulario">
        <h2 class="titulo-formulario">Agregar Nuevo Miembro</h2>
        
        <?php if($error): ?>
            <div class="alerta alerta-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Nombre Completo</label>
                <input type="text" name="nombre" class="entrada-formulario" required>
            </div>
            
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Correo Electrónico</label>
                <input type="email" name="email" class="entrada-formulario" required>
            </div>
            
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Contraseña</label>
                <input type="password" name="password" class="entrada-formulario" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="boton-formulario">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="usuarios-lista.php" class="boton-formulario" style="background-color: #64748B; text-align: center; text-decoration: none;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>