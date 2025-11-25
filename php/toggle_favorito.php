<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION['usuario'])) {
    echo json_encode(["success" => false, "error" => "no_login"]);
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];
$receta_id = $_POST['receta_id'] ?? null;

if (!$receta_id) {
    echo json_encode(["success" => false, "error" => "no_recipe"]);
    exit();
}

// Verificar si ya está en favoritos
$sql_check = "SELECT * FROM favoritos WHERE usuario_id = ? AND receta_id = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("ii", $usuario_id, $receta_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Si ya existe, eliminarlo
    $sql_delete = "DELETE FROM favoritos WHERE usuario_id = ? AND receta_id = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("ii", $usuario_id, $receta_id);
    $stmt->execute();
    echo json_encode(["success" => true, "action" => "removed"]);
} else {
    // Si no existe, agregarlo
    $sql_insert = "INSERT INTO favoritos (usuario_id, receta_id, fecha) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("ii", $usuario_id, $receta_id);
    $stmt->execute();
    echo json_encode(["success" => true, "action" => "added"]);
}

$stmt->close();
$conn->close();
?>
