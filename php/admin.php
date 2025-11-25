<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// === ESTADÍSTICAS GENERALES ===
function obtenerEstadisticas($conn) {
    $totalUsuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'] ?? 0;
    $totalRecetas = $conn->query("SELECT COUNT(*) AS total FROM recetas")->fetch_assoc()['total'] ?? 0;
    $totalComentarios = $conn->query("SELECT COUNT(*) AS total FROM comentarios")->fetch_assoc()['total'] ?? 0;
    $totalLikes = $conn->query("SELECT COUNT(*) AS total FROM favoritos")->fetch_assoc()['total'] ?? 0;
    $promedioLikes = ($totalRecetas > 0) ? round($totalLikes / $totalRecetas, 2) : 0;

    return [
        'totalUsuarios' => $totalUsuarios,
        'totalRecetas' => $totalRecetas,
        'totalComentarios' => $totalComentarios,
        'totalLikes' => $totalLikes,
        'promedioLikes' => $promedioLikes
    ];
}

// === TOP 3 RECETAS CON MÁS LIKES ===
function topRecetas($conn) {
    $sql = "SELECT r.nombre, COUNT(f.id) AS likes
            FROM recetas r
            LEFT JOIN favoritos f ON r.id = f.receta_id
            GROUP BY r.id
            ORDER BY likes DESC
            LIMIT 5";
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// === USUARIOS MÁS ACTIVOS ===
function topUsuarios($conn) {
    $sql = "SELECT u.username, COUNT(r.id) AS total
            FROM usuarios u
            LEFT JOIN recetas r ON u.id = r.usuario_id
            GROUP BY u.id
            ORDER BY total DESC
            LIMIT 5";
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener datos
$estadisticas = obtenerEstadisticas($conn);
$topRecetas = topRecetas($conn);
$topUsuarios = topUsuarios($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración | VoryaBite</title>
  <link rel="icon" href="../img/alfresii.png">
  <link rel="stylesheet" href="../css/admin.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
<!-- === SIDEBAR === -->
<aside class="sidebar">
  <div class="logo">
    <img src="../img/alfresii.png" alt="Logo">
    <h2>VoryaBite</h2>
  </div>

<ul class="menu">
  <li><a href="admin_usuarios.php"><i class='bx bxs-user'></i><span>Usuarios</span></a></li>
  <li><a href="admin_recetas.php"><i class='bx bxs-book-content'></i><span>Recetas</span></a></li>
  <li><a href="admin_comentarios.php"><i class='bx bxs-message-dots'></i><span>Comentarios</span></a></li>

  <!-- 🔹 Usuario (versión móvil o general) -->
  <li class="mobile-user">
    <a href="#" onclick="toggleUserMenu(event)">
      <i class='bx bxs-user-circle'></i>
      <span><?= htmlspecialchars($_SESSION['usuario']['nombre']); ?></span>
    </a>

    <!-- 🔹 Ventana flotante -->
    <div class="user-popup" id="userPopup">
      <div class="popup-arrow"></div>
      <button onclick="openLogoutModal()"> Cerrar sesión</button>
    </div>
  </li>
</ul>

<!-- 🔹 Para escritorio -->
<div class="logout">
  <button type="button" onclick="openLogoutModal()">
    <i class='bx bx-log-out'></i><span> Cerrar sesión</span>
  </button>
</div>

</aside>

<!-- === MAIN CONTENT === -->
<main class="main-content">
  <header>
    <h1>Bienvenid@, <span><?= htmlspecialchars($_SESSION['usuario']['nombre']); ?></span></h1>
  </header>

  <!-- Tarjetas de estadísticas -->
  <section class="cards">
    <div class="card"><i class='bx bxs-user'></i>
      <div class="info">
        <h3>Usuarios</h3>
        <p><?= $estadisticas['totalUsuarios']; ?> registrados</p>
      </div>
    </div>

    <div class="card"><i class='bx bxs-book-content'></i>
      <div class="info">
        <h3>Recetas</h3>
        <p><?= $estadisticas['totalRecetas']; ?> publicadas</p>
      </div>
    </div>

    <div class="card"><i class='bx bxs-heart'></i>
      <div class="info">
        <h3>Likes totales</h3>
        <p><?= $estadisticas['totalLikes']; ?> ❤️</p>
      </div>
    </div>

    <div class="card"><i class='bx bxs-message-dots'></i>
      <div class="info">
        <h3>Comentarios</h3>
        <p><?= $estadisticas['totalComentarios']; ?></p>
      </div>
    </div>

    <div class="card"><i class='bx bx-bar-chart-alt-2'></i>
      <div class="info">
        <h3>Promedio Likes/Receta</h3>
        <p><?= $estadisticas['promedioLikes']; ?></p>
      </div>
    </div>
  </section>

  <!-- === GRÁFICAS === -->
<div class="graficas-container">
  <section class="estadistica-tabla">
    <h2>🍰 Recetas más populares</h2>
    <canvas id="chartRecetas"></canvas>
  </section>

  <section class="estadistica-tabla">
    <h2>👩‍🍳 Usuarios más activos</h2>
    <canvas id="chartUsuarios"></canvas>
  </section>
</div>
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

<script>
  const recetasLabels = <?= json_encode(array_column($topRecetas, 'nombre')); ?>;
  const recetasLikes = <?= json_encode(array_column($topRecetas, 'likes')); ?>;
  const usuariosLabels = <?= json_encode(array_column($topUsuarios, 'username')); ?>;
  const usuariosRecetas = <?= json_encode(array_column($topUsuarios, 'total')); ?>;
</script>
<script src="../js/admin_graficas.js"></script>


<script src="../js/admin.js"></script>
<script src="../js/admin_graficas.js"></script>
</body>
</html>
