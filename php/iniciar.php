<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Conexión a la BD
    $database = new Database();
    $db = $database->getConnection();

    // Datos del formulario
    $email = trim($_POST['cue']); // Cambiado de 'email' a 'cue'
    $contrasena = $_POST['match']; // Cambiado de 'contrasena' a 'match'

    // Validación básica
    if (empty($email) || empty($contrasena)) {
        $_SESSION['error'] = "El correo y la contraseña son obligatorios.";
        header('Location: ../iniciar_sesion.php');
        exit;
    }

    try {
        // Buscar usuario por email
        $query = "SELECT id, nombre_completo, email, contrasena FROM usuarios WHERE email = ?";

        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();

        // Verifica si el usuario existe
        if ($stmt->rowCount() === 1) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificar contraseña (soporta hash y texto plano para admin/pruebas)
            if (password_verify($contrasena, $usuario['contrasena']) || $contrasena === $usuario['contrasena']) {

                // Crear sesión del usuario
                $_SESSION['user_id'] = $usuario['id'];
                $_SESSION['user_name'] = $usuario['nombre_completo'];
                $_SESSION['user_email'] = $usuario['email'];

                // Redirigir siempre a usuario.php
                header('Location: ../usuario.php');
                exit;

            } else {
                $_SESSION['error'] = "La contraseña es incorrecta.";
                header('Location: ../iniciar_sesion.php');
                exit;
            }

        } else {
            $_SESSION['error'] = "No existe un lobo registrado con ese correo.";
            header('Location: ../iniciar_sesion.php');
            exit;
        }

    } catch (PDOException $exception) {
        $_SESSION['error'] = "Error interno del sistema: " . $exception->getMessage();
        header('Location: ../iniciar_sesion.php');
        exit;
    }
}
?>