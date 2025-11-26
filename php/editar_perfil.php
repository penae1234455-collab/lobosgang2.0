<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../iniciar_sesion.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $database = new Database();
    $db = $database->getConnection();
    
    $id = $_SESSION['user_id'];
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $contrasena = $_POST['contrasena'];
    
    if (empty($nombre) || empty($email)) {
        $_SESSION['error'] = "El nombre y el correo son obligatorios.";
        header('Location: ../usuario_editar.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "El correo no es válido.";
        header('Location: ../usuario_editar.php');
        exit;
    }
    
    try {
        // Verificar si el correo ya existe en otro usuario
        $queryCheck = "SELECT id FROM usuarios WHERE email = :email AND id != :id";
        $stmtCheck = $db->prepare($queryCheck);
        $stmtCheck->bindParam(":email", $email);
        $stmtCheck->bindParam(":id", $id);
        $stmtCheck->execute();

        if ($stmtCheck->rowCount() > 0) {
            $_SESSION['error'] = "Ese correo ya está siendo usado por otro lobo.";
            header('Location: ../usuario_editar.php');
            exit;
        }

        // Preparar actualización
        if (!empty($contrasena)) {
            // Actualizar con contraseña
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $query = "UPDATE usuarios SET nombre_completo = :nombre, email = :email, contrasena = :contrasena WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":contrasena", $contrasena_hash);
        } else {
            // Actualizar sin contraseña
            $query = "UPDATE usuarios SET nombre_completo = :nombre, email = :email WHERE id = :id";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $id);
        
        if ($stmt->execute()) {
            // Actualizar datos de sesión
            $_SESSION['user_name'] = $nombre;
            $_SESSION['user_email'] = $email;
            
            $_SESSION['exito'] = "Perfil actualizado correctamente.";
            header('Location: ../usuario_editar.php');
        } else {
            $_SESSION['error'] = "No se pudo actualizar el perfil.";
            header('Location: ../usuario_editar.php');
        }
        
    } catch(PDOException $exception) {
        $_SESSION['error'] = "Error del sistema: " . $exception->getMessage();
        header('Location: ../usuario_editar.php');
    }
    exit;
}
?>
