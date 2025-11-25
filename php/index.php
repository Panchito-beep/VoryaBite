<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VoryaBite</title>
  <link rel="icon" href="../img/alfresii.png">
  <link rel="stylesheet" href="../css/estilos.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
<header class="desktop-header">
  <div class="container-hero">
    <div class="container hero">

      <div class="customer-support">
        <i class="fa-solid fa-headset"></i>
        <div class="content-customer-support">
          <span class="text">Soporte al Cliente</span>
          <span class="number">123-4567-890</span>
        </div>
      </div>

      <div class="container-logo">
        <img src="../img/alfresii.png" alt="VoryaBite" class="logo-img">
        <h1 class="logo">VoryaBite</h1>
      </div>

      <div class="container-user-links">
        <?php if (isset($_SESSION['usuario'])): ?>
          <div class="dropdown">
            <div class="dropdown">
              <button class="dropbtn">
                <i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
              </button>
            <div class="dropdown-content">
              <a href="perfil.php">
              <i class="fa-solid fa-user"></i> Perfil
              </a>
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
      <i class="fa-solid fa-bars" id="menu-toggle"></i>
      <ul class="menu" id="menu">
        <li><a href="favoritos.php">Favoritos</a></li>
        <li><a href="comunidad.php">Comunidad</a></li>
      </ul>
    </nav>
    <div class="overlay" id="overlay"></div>
  </div>
</header>

<!-- HEADER APP (solo en móvil) -->
  <header class="app-header">
    <img src="../img/alfresii.png" alt="Logo móvil" class="logo-img">
    <h1>VoryaBite</h1>
  </header>

<section class="banner">
  <div class="content-banner">
    <p>Bienvenido a VoryaBite</p>
    <h2>Explora las mejores <br>Recetas de los usuarios :D </h2>
    <a href="recetas.php">Ver recetas</a>
  </div>
</section>

<section class="container top-categories">
  <h1 class="heading-1">Categorías destacadas</h1>
  <div class="container-categories">
    <div class="card-category category-moca">
      <p>Desayunos</p>
      <span class="ver-mas" onclick="location.href='desayunos.php'">Ver más</span>
    </div>
    <div class="card-category category-expreso">
      <p>Comidas</p>
      <span class="ver-mas" onclick="location.href='comidas.php'">Ver más</span>
    </div>
    <div class="card-category category-capuchino">
      <p>Postres</p>
      <span class="ver-mas" onclick="location.href='postres.php'">Ver más</span>
    </div>
  </div>
</section>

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
          <a href="https://x.com/Likea_Bite1?t=IhZsooce5dzZER26vjMv4Q&s=08"><i class="fab fa-twitter"></i></a>
          <a href="https://www.instagram.com/vorya_bite?igsh=MTlwMHJ0bngweHV2cQ=="><i class="fab fa-instagram"></i></a>
          <a href="https://www.tiktok.com/@likea_bite1?_t=ZS-90FCOdkL1NZ&_r=1"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- FOOTER APP -->
<nav class="app-bottom-nav">
  <a href="favoritos.php"><i class="fa-solid fa-heart"></i><span>Favoritos</span></a>
  <a href="comunidad.php"><i class="fa-solid fa-users"></i><span>Comunidad</span></a>
  <?php if (isset($_SESSION['usuario'])): ?>
    <a href="#" onclick="toggleUserMenuMobile(); return false;">
  <i class="fa-solid fa-user-circle"></i>
  <span><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></span>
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

<!-- MENU PEQUEÑO PARA USUARIO (solo móvil) -->
<div id="userMenuMobile" class="user-menu-mobile">
  <a href="perfil.php" onclick="closeUserMenuMobile();">
    <i class="fa-solid fa-user"></i> Perfil
  </a>
  <a href="#" onclick="openLogoutModal(); closeUserMenuMobile(); return false;">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
  </a>
</div>


<script src="../js/script.js"></script>
<script src="../js/hambur.js"></script>

</body>
</html>