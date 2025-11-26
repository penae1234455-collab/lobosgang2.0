<?php
require_once "../includes/validar_admin.php";
require_once "../config/db.php";

$id = $_GET["id"];

$stmt = $db->prepare("DELETE FROM usuarios WHERE id=?");
$stmt->execute([$id]);

header("Location: usuarios-lista.php");
exit();
?>
