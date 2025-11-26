<?php
session_start(); // Iniciar sesión para tener acceso a los datos actuales

// 1. Vaciar el array de sesión
$_SESSION = array();

// 2. Si se desea destruir la sesión completamente, borre también la cookie de sesión.
// Nota: ¡Esto destruirá la sesión, y no la información de la sesión!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruir la sesión
session_destroy();

// 4. Prevenir caché en el navegador para que no se pueda volver atrás
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// 5. Redirigir al inicio
header('Location: index.php');
exit;
?>