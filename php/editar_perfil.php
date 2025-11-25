<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require_once("conexion.php");

$usuario_id = $_SESSION['usuario']['id'];

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
    $archivo = $_FILES['profile_image'];
    $nombre_tmp = $archivo['tmp_name'];
    $nombre_original = basename($archivo['name']);
    $ext = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    $nuevonombre = "user_" . $usuario_id . "." . $ext;
    $ruta_destino = "../img/" . $nuevonombre;

    // Validar extensión
    $permitidas = ['jpg','jpeg','png','webp'];
    if (in_array($ext, $permitidas)) {
        if (move_uploaded_file($nombre_tmp, $ruta_destino)) {
            // Actualizar en DB
            $stmt = $conn->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
            $stmt->bind_param("si", $nuevonombre, $usuario_id);
            $stmt->execute();

            // Actualizar sesión
            $_SESSION['usuario']['foto'] = $nuevonombre;

            header("Location: perfil.php");
            exit();
        } else {
            echo "Error al subir la imagen.";
        }
    } else {
        echo "Formato no permitido. Solo jpg, jpeg, png o webp.";
    }
} else {
    echo "No se seleccionó ninguna imagen.";
}
?>
