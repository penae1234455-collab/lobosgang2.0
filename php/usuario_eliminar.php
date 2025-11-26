<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../iniciar_sesion.php');
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $id = $_SESSION['user_id'];
    
    $query = "DELETE FROM usuarios WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id);
    
    if ($stmt->execute()) {
        // --- DESTRUCCIÓN TOTAL DE SESIÓN ---
        
        // 1. Vaciar array de sesión
        $_SESSION = array();

        // 2. Borrar cookie de sesión si existe
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // 3. Destruir la sesión
        session_destroy();
        
        // 4. Cabeceras anti-caché
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        header('Location: ../index.php');
    } else {
        $_SESSION['error'] = "No se pudo eliminar la cuenta.";
        header('Location: ../usuario.php');
    }
    
} catch(PDOException $exception) {
    $_SESSION['error'] = "Error del sistema: " . $exception->getMessage();
    header('Location: ../usuario.php');
}
exit;
?>
