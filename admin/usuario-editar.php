<?php
require_once "../includes/validar_admin.php";
require_once "../config/db.php";

$id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$id) {
    header("Location: usuarios-lista.php");
    exit();
}

$stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Usuario no encontrado.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    
    if(empty($nombre) || empty($email)) {
        $error = "El nombre y el correo son obligatorios.";
    } else {
        // Validar si el email ya existe en otro usuario
        $check = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);
        
        if($check->rowCount() > 0) {
            $error = "El correo electrónico ya está registrado por otro miembro.";
        } else {
            $update = $db->prepare("UPDATE usuarios SET nombre_completo=?, email=? WHERE id=?");
            
            // Si se envió contraseña, actualizarla también
            if (!empty($_POST['password'])) {
                $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $update = $db->prepare("UPDATE usuarios SET nombre_completo=?, email=?, contrasena=? WHERE id=?");
                $success = $update->execute([$nombre, $email, $password_hash, $id]);
            } else {
                $update = $db->prepare("UPDATE usuarios SET nombre_completo=?, email=? WHERE id=?");
                $success = $update->execute([$nombre, $email, $id]);
            }

            if($success) {
                header("Location: usuarios-lista.php");
                exit();
            } else {
                $error = "Error al actualizar los datos.";
            }
        }
    }
}

$path_prefix = '../';
include '../includes/header.php';
?>

<div class="contenedor-formulario">
    <div class="tarjeta-formulario">
        <h2 class="titulo-formulario">Editar Miembro</h2>
        
        <?php if($error): ?>
            <div class="alerta alerta-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Nombre Completo</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($user['nombre_completo']) ?>" class="entrada-formulario" required>
            </div>
            
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Correo Electrónico</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="entrada-formulario" required>
            </div>
            
            <div class="grupo-formulario">
                <label class="etiqueta-formulario">Nueva Contraseña <small>(Dejar en blanco para mantener la actual)</small></label>
                <input type="password" name="password" class="entrada-formulario">
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="boton-formulario">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <a href="usuarios-lista.php" class="boton-formulario" style="background-color: #64748B; text-align: center; text-decoration: none;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>