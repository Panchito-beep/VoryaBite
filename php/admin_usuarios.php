<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Traer todos los usuarios
$resultado = $conn->query("SELECT id, username, email FROM usuarios ORDER BY id ASC");
$usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usuarios | VoryaBite</title>
<link rel="icon" href="../img/alfresii.png" />
<link rel="stylesheet" href="../css/admin_usuarios.css"/>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
</head>
<body>

<aside class="sidebar">
  <div class="logo">
    <img src="../img/alfresii.png" alt="Logo">
    <h2>VoryaBite</h2>
  </div>
  <ul class="menu">
    <li><a href="admin.php"><i class='bx bxs-home'></i><span>Inicio</span></a></li>
    <li><a href="admin_recetas.php"><i class='bx bxs-book-content'></i><span>Recetas</span></a></li>
    <li><a href="admin_comentarios.php"><i class='bx bxs-message-dots'></i><span>Comentarios</span></a></li>
  </ul>
  <div class="logout">
    <form action="logout.php" method="post">
      <button type="submit"><i class='bx bx-log-out'></i><span> Cerrar sesión</span></button>
    </form>
  </div>
</aside>

<main class="main-content">
  <header>
    <h1>Usuarios <span><?= htmlspecialchars($_SESSION['usuario']['nombre']); ?></span></h1>
    <div class="search-bar">
      <i class='bx bx-search'></i>
      <input type="text" id="searchInput" placeholder="Buscar usuario...">
    </div>
  </header>

  <div class="table-container" id="userList">
    <?php foreach ($usuarios as $u): ?>
    <div class="user-card">
      <div class="user-info">
        <strong><?= htmlspecialchars($u['username']) ?></strong>
        <span><?= htmlspecialchars($u['email']) ?></span>
      </div>
      <div class="actions">
        <button class="btn-edit" onclick="editarUsuario(<?= $u['id'] ?>)">Editar</button>
        <button class="btn-delete" onclick="eliminarUsuario(<?= $u['id'] ?>)">Eliminar</button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</main>

<script src="../js/usuarios.js"></script>

</body>
</html>
