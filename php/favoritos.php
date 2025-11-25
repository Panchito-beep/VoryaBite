<?php
session_start();
require_once("conexion.php");

$usuario_id = $_SESSION['usuario']['id'] ?? null;
$usuario_nombre = $_SESSION['usuario']['nombre'] ?? "Invitado";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mis Favoritos</title>
  <link rel="icon" href="../img/alfresii.png" />
  <link rel="stylesheet" href="../css/favoritos.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

  <!-- HEADER -->
  <header class="desktop-header">
    <div class="container-hero">
      <div class="container hero">
        <div class="customer-support">
          <i class="fa-solid fa-headset"></i>
          <div class="content-customer-support">
            <span class="text">Soporte al Cliente</span>
            <span class="number">123-456-7890</span>
          </div>
        </div>

        <div class="container-logo">
          <img src="../img/alfresii.png" alt="VoryaBite" class="logo-img">
          <h1 class="logo">VoryaBite</h1>
        </div>

        <div class="container-user-links">
          <?php if (isset($_SESSION['usuario'])): ?>
            <div class="dropdown">
              <button class="dropbtn">
                <i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($usuario_nombre) ?>
              </button>
              <div class="dropdown-content">
                <a href="#" onclick="openLogoutModal(); return false;">
                  <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                </a>
              </div>
            </div>
          <?php else: ?>
            <a href="login.php" class="user-link"><i class="fa-solid fa-right-to-bracket"></i> Iniciar sesión</a>
            <a href="register.php" class="user-link"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="container-navbar">
      <nav class="navbar container">
        <ul class="menu">
          <li><a href="index.php">Inicio</a></li>
          <li><a href="comunidad.php">Comunidad</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- HEADER APP -->
  <header class="app-header">
    <img src="../img/alfresii.png" alt="Logo móvil" class="logo-img">
    <h1>VoryaBite</h1>
  </header>

  <main class="container">
    <h1 class="heading-1">Mis Favoritos</h1>
    <?php
    if (!$usuario_id) {
      echo "<div class='empty-favs'>
        <i class='fa-solid fa-heart-crack'></i>
        <p>Inicia sesión para ver tus favoritos ❤️</p>
      </div>";
    } else {
      $query = "SELECT r.*, u.username 
                FROM favoritos f 
                JOIN recetas r ON f.receta_id = r.id
                JOIN usuarios u ON r.usuario_id = u.id
                WHERE f.usuario_id = $usuario_id
                ORDER BY f.fecha DESC";
      $res = $conn->query($query);

      if ($res->num_rows === 0) {
        echo "
        <div class='no-favoritos'>
          <i class='fa-regular fa-heart'></i>
          <h2>Aún no tienes favoritos</h2>
          <p>Agrega tus recetas preferidas para verlas aquí 🍰</p>
        </div>";
      } else {
        echo "<section class='feed'>";
        while ($receta = $res->fetch_assoc()) {
          echo "
          <article class='post' data-receta-id='{$receta['id']}'>
            <div class='post-header'>
              <div class='user-info'>
                <i class='fa-solid fa-user-circle'></i>
                <span>@{$receta['username']}</span>
              </div>
              <button class='btn-like activated' onclick='toggleFavorito({$receta['id']}, this)'>
                <i class='fa-solid fa-heart'></i>
              </button>
            </div>

            <img src='../img/{$receta['imagen']}' alt='{$receta['nombre']}' class='post-img'>

            <div class='post-body'>
              <h2>{$receta['nombre']}</h2>
              <p class='descripcion'>" . nl2br(htmlspecialchars($receta['descripcion'])) . "</p>
              <p class='categoria'>#{$receta['categoria']}</p>
            </div>
          </article>";
        }
        echo "</section>";
      }
    }
    ?>
  </main>

  <!-- MENSAJE FLOTANTE -->
  <div id="toast" class="toast"></div>

  <!-- FOOTER DESKTOP -->
  <footer class="footer desktop-footer">
    <div class="container">
      <div class="footer-row">
        <div class="footer-links">
          <h4>Compañía</h4>
          <ul>
            <li><a href="#">Nosotros</a></li>
            <li><a href="#">Nuestros servicios</a></li>
            <li><a href="#">Política de privacidad</a></li>
          </ul>
        </div>

        <div class="footer-links">
          <h4>Síguenos</h4>
          <div class="social-link">
            <a href="#"><i class="fab fa-twitch"></i></a>
            <a href="https://x.com/Likea_Bite1"><i class="fab fa-twitter"></i></a>
            <a href="https://www.instagram.com/vorya_bite"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/@likea_bite1"><i class="fab fa-tiktok"></i></a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- FOOTER APP -->
  <nav class="app-bottom-nav">
    <a href="index.php"><i class="fa-solid fa-house"></i><span>Inicio</span></a>
    <a href="comunidad.php"><i class="fa-solid fa-users"></i><span>Comunidad</span></a>
    <?php if ($usuario_id): ?>
      <a href="#" onclick="toggleUserMenuMobile(); return false;">
        <i class="fa-solid fa-user-circle"></i><span><?= htmlspecialchars($usuario_nombre) ?></span>
      </a>
    <?php else: ?>
      <a href="login.php"><i class="fa-solid fa-user"></i><span>Cuenta</span></a>
    <?php endif; ?>
  </nav>

  <!-- MODAL LOGOUT -->
  <div id="logoutModal" class="modal">
    <div class="modal-content">
      <h3>¿Seguro que deseas cerrar sesión?</h3>
      <div class="modal-buttons">
        <form action="logout.php" method="post">
          <button type="submit" class="btn-confirm">Cerrar sesión</button>
        </form>
        <button onclick="closeLogoutModal()" class="btn-cancel">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- MENU MÓVIL -->
  <div id="userMenuMobile" class="user-menu-mobile">
    <a href="#" onclick="openLogoutModal(); closeUserMenuMobile(); return false;">
      <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
    </a>
  </div>
<script src="../js/script.js"></script>
  <script src="../js/favoritos.js"></script>
</body>
</html>
