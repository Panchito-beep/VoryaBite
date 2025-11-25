<?php
session_start();
require_once("conexion.php");

if (!isset($_POST['seguidor_id']) || !isset($_POST['seguido_id'])) {
    exit("Error de datos.");
}

$seguidor = intval($_POST['seguidor_id']);
$seguido = intval($_POST['seguido_id']);
$accion = $_POST['accion'];

// SEGUIR
if ($accion === "follow") {
    $stmt = $conn->prepare("INSERT IGNORE INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $seguidor, $seguido);
    $stmt->execute();
}

// DEJAR DE SEGUIR
if ($accion === "unfollow") {
    $stmt = $conn->prepare("DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
    $stmt->bind_param("ii", $seguidor, $seguido);
    $stmt->execute();
}

// Redirigir al perfil del usuario seguido
header("Location: perfil.php?id=" . $seguido);
exit();
