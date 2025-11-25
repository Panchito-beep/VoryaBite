<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// Obtener todos los comentarios con su receta y usuario
$sql = "SELECT c.id, c.comentario, c.fecha, 
               u.username, 
               r.nombre AS receta 
        FROM comentarios c
        JOIN usuarios u ON c.usuario_id = u.id
        JOIN recetas r ON c.receta_id = r.id
        ORDER BY c.fecha DESC";

$resultado = $conn->query($sql);
$comentarios = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comentarios | VoryaBite</title>
<link rel="icon" href="../img/alfresii.png" />
<link rel="stylesheet" href="../css/admin_comentarios.css"/>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
</head>
<body>

<!-- === SIDEBAR === -->
<aside class="sidebar">
  <div class="logo">
    <img src="../img/alfresii.png" alt="Logo">
    <h2>VoryaBite</h2>
  </div>
  <ul class="menu">
    <li><a href="admin.php"><i class='bx bxs-home'></i><span>Inicio</span></a></li>
    <li><a href="admin_usuarios.php"><i class='bx bxs-user'></i><span>Usuarios</span></a></li>
    <li><a href="admin_recetas.php"><i class='bx bxs-book-content'></i><span>Recetas</span></a></li>
    <li class="active"><a href="admin_comentarios.php"><i class='bx bxs-message-dots'></i><span>Comentarios</span></a></li>
  </ul>
  <div class="logout">
    <form action="logout.php" method="post">
      <button type="submit"><i class='bx bx-log-out'></i><span>Cerrar sesión</span></button>
    </form>
  </div>
</aside>

<!-- === MAIN === -->
<main class="main-content">
  <header>
    <h1>Comentarios <span><?= htmlspecialchars($_SESSION['usuario']['nombre']); ?></span></h1>
  </header>

  <div class="table-container" id="commentList">
    <?php if (count($comentarios) > 0): ?>
      <?php foreach ($comentarios as $c): ?>
        <div class="comment-card">
          <div class="comment-info">
            <strong>@<?= htmlspecialchars($c['username']) ?></strong>
            <p class="text"><?= htmlspecialchars($c['comentario']) ?></p>
            <span class="meta">En <b><?= htmlspecialchars($c['receta']) ?></b> • <?= htmlspecialchars($c['fecha']) ?></span>
          </div>
          <div class="actions">
            <button class="btn-delete" onclick="eliminarComentario(<?= $c['id'] ?>)">Eliminar</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="no-comments">No hay comentarios registrados.</p>
    <?php endif; ?>
  </div>
</main>

<script src="../js/comentarios.js"></script>

</body>
</html>
