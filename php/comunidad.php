<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Comunidad</title>
  <link rel="icon" href="../img/alfresii.png" />
  <link rel="stylesheet" href="../css/comunidad.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

  <!-- HEADER DESKTOP -->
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

        <!-- USUARIO -->
        <div class="container-user-links">
          <?php if (isset($_SESSION['usuario'])): ?>
            <div class="dropdown">
              <button class="dropbtn">
                <i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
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

    <!-- NAVBAR -->
    <div class="container-navbar">
      <nav class="navbar container">
        <ul class="menu">
          <li><a href="index.php">Inicio</a></li>
          <li><a href="favoritos.php">Favoritos</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- HEADER APP (solo en móvil) -->
  <header class="app-header">
    <img src="../img/alfresii.png" alt="Logo móvil" class="logo-img">
    <h1>VoryaBite</h1>
  </header>
  
  <main class="container">
    <h1 class="heading-1">Bienvenido a la Comunidad de VoryaBite</h1>

    <section class="post comunidad-info">
      <p>
        En <strong>VoryaBite</strong>, la comunidad es el corazón de nuestra plataforma. Este espacio es un <strong>blog colaborativo</strong>
        donde cada usuario tiene la oportunidad de <strong>compartir sus propias recetas</strong>, descubrir las creaciones de otros,
        <strong>comentar, reaccionar</strong> y formar parte de una red de amantes de la cocina.
      </p>

      <p>
        Ya seas un chef profesional o un aficionado creativo, aquí puedes inspirarte con ideas frescas, recibir retroalimentación de otros usuarios
        y subir tus propias creaciones culinarias. 🥐🍝🍰
      </p>

      <p>
        💬 <strong>¿Te gustó una receta?</strong> Deja un comentario. <br>
        ❤️ <strong>¿Te pareció deliciosa?</strong> Da un "Me gusta". <br>
        ➕ <strong>¿Tienes algo para compartir?</strong> ¡Sube tu receta!
      </p>

      <p>
        La comunidad está abierta para ti. Comparte, reacciona, comenta y ¡sé parte del sabor!
      </p>
    </section>
  </main>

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
    <a href="favoritos.php"><i class="fa-solid fa-heart"></i><span>Favoritos</span></a>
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
  <a href="#" onclick="openLogoutModal(); closeUserMenuMobile(); return false;">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
  </a>
</div>

  <script src="../js/script.js"></script>
  <script src="../js/hambur.js"></script>
</body>
</html>
