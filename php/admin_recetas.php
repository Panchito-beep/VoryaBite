<?php
session_start();
require_once("conexion.php");

// Solo admin puede acceder
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Obtener todas las recetas
function obtenerRecetas($conexion) {
    $sql = "SELECT r.*, u.username AS autor 
            FROM recetas r
            JOIN usuarios u ON r.usuario_id = u.id
            ORDER BY fecha_publicacion DESC";
    $resultado = $conexion->query($sql);
    if ($resultado && $resultado->num_rows > 0) {
        return $resultado->fetch_all(MYSQLI_ASSOC);
    } else {
        return [];
    }
}

$recetas = obtenerRecetas($conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recetas Admin | VoryaBite</title>
<link rel="icon" href="../img/alfresii.png">
<link rel="stylesheet" href="../css/admin_recetas.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">
    <img src="../img/alfresii.png" alt="Logo">
    <h2>VoryaBite</h2>
  </div>

  <ul class="menu">
    <li><a href="admin.php"><i class='bx bxs-home'></i><span>Inicio</span></a></li>
    <li><a href="admin_usuarios.php"><i class='bx bxs-user'></i><span>Usuarios</span></a></li>
    <li><a href="admin_comentarios.php"><i class='bx bxs-message-dots'></i><span>Comentarios</span></a></li>
  </ul>

  <div class="logout">
    <button type="button" onclick="openLogoutModal()">
      <i class='bx bx-log-out'></i><span>Cerrar sesión</span>
    </button>
  </div>
</aside>

<!-- MAIN -->
<main class="main-content">
  <header>
    <h1>Recetas <span><?= htmlspecialchars($_SESSION['usuario']['nombre']); ?></span></h1>
  </header>

  <section class="table-container">
    <?php if (count($recetas) > 0): ?>
      <?php foreach ($recetas as $receta): ?>
        <div class="recipe-card">
          <div class="recipe-info">
            <span><strong>ID Receta:</strong> <?= htmlspecialchars($receta['id']) ?></span>
            <span><strong>Usuario:</strong> @<?= htmlspecialchars($receta['autor']) ?></span>
            <span><strong>Nombre:</strong> <?= htmlspecialchars($receta['nombre']) ?></span>
            <span><strong>Descripción:</strong> <?= htmlspecialchars($receta['descripcion']) ?></span>
            <span><strong>Ingredientes:</strong> <?= htmlspecialchars($receta['ingredientes']) ?></span>
            <span><strong>Pasos:</strong> <?= htmlspecialchars($receta['pasos']) ?></span>
            <span><strong>Categoría:</strong> <?= htmlspecialchars($receta['categoria']) ?></span>
            <span><strong>Fecha de publicación:</strong> <?= date("d/m/Y H:i", strtotime($receta['fecha_publicacion'])) ?></span>
          </div>
          <?php if(!empty($receta['imagen'])): ?>
            <div class="recipe-image">
            <img src="../img/<?= htmlspecialchars($receta['imagen']) ?>" 
            alt="Imagen de <?= htmlspecialchars($receta['nombre']) ?>">
            </div>
          <?php endif; ?>

          <div class="actions">
            <button class="btn-edit" onclick="alert('Editar ID <?= $receta['id'] ?>')">Editar</button>
            <button class="btn-delete" onclick="alert('Eliminar ID <?= $receta['id'] ?>')">Eliminar</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No hay recetas registradas aún.</p>
    <?php endif; ?>
  </section>
</main>

<!-- MODAL LOGOUT -->
<div id="logoutModal" class="modal">
  <div class="modal-content">
    <h3>¿Seguro que deseas cerrar sesión?</h3>
    <div class="modal-buttons">
      <form action="logout.php" method="post">
        <button type="submit" class="btn-confirm">Cerrar sesión</button>
      </form>
      <button type="button" onclick="closeLogoutModal()" class="btn-cancel">Cancelar</button>
    </div>
  </div>
</div>

<script src="../js/admin.js"></script>
</body>
</html>
