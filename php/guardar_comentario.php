<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION['usuario']['id'])) {
  echo "error: sin_sesion";
  exit;
}

$usuario_id = $_SESSION['usuario']['id'];
$receta_id = $_POST['receta_id'] ?? null;
$comentario = trim($_POST['comentario'] ?? '');

if (!$receta_id || $comentario === '') {
  echo "error: datos_invalidos";
  exit;
}

$stmt = $conn->prepare("INSERT INTO comentarios (receta_id, usuario_id, comentario) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $receta_id, $usuario_id, $comentario);

echo $stmt->execute() ? "ok" : "error";

$stmt->close();
$conn->close();
?>
