<?php
require_once("conexion.php");

$query = $_GET['q'] ?? '';
$query = trim($query);

if ($query === '') {
    echo json_encode([]);
    exit;
}

// Buscar coincidencias en nombre, descripción o ingredientes
$stmt = $conn->prepare("
    SELECT nombre, descripcion, imagen 
    FROM recetas 
    WHERE nombre LIKE ? OR descripcion LIKE ? OR ingredientes LIKE ? 
    ORDER BY fecha_publicacion DESC
");
$like = "%$query%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$recetas = [];
while ($row = $result->fetch_assoc()) {
    $recetas[] = [
        'nombre' => htmlspecialchars($row['nombre']),
        'descripcion' => htmlspecialchars($row['descripcion']),
        'imagen' => !empty($row['imagen']) ? "../img/" . htmlspecialchars($row['imagen']) : "../img/default.png"
    ];
}

echo json_encode($recetas);
