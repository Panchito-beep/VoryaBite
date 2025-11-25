<?php
session_start();
require_once("../php/conexion.php");

// Verificar sesión del usuario
$usuario_id = $_SESSION['usuario']['id'] ?? null;

// Cargar recetas solo de categoría "desayunos"
$categoria = 'desayunos';
$sql = "SELECT r.*, u.username 
        FROM recetas r 
        JOIN usuarios u ON r.usuario_id = u.id 
        WHERE r.categoria = ? 
        ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $categoria);
$stmt->execute();
$result = $stmt->get_result();
$recetas = $result->fetch_all(MYSQLI_ASSOC);

// Obtener recetas que el usuario ya marcó como favoritas
$favoritos_usuario = [];
if ($usuario_id) {
  $fav_query = $conn->prepare("SELECT receta_id FROM favoritos WHERE usuario_id = ?");
  $fav_query->bind_param("i", $usuario_id);
  $fav_query->execute();
  $fav_result = $fav_query->get_result();
  while ($row = $fav_result->fetch_assoc()) {
    $favoritos_usuario[] = $row['receta_id'];
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Desayunos Destacados</title>
  <link rel="icon" href="../img/alfresii.png" />
  <link rel="stylesheet" href="../css/desayunos.css" />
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
          <li><a href="comunidad.php">Comunidad</a></li>
        </ul>

        <form class="search-form" autocomplete="off">
          <input type="text" id="search" placeholder="Buscar receta...">
        </form>

    <!-- Resultados debajo del feed -->
      <section id="results" class="feed"></section>
      </nav>
    </div>
  </header>

  <!-- HEADER APP (solo en móvil) -->
  <header class="app-header">
    <img src="../img/alfresii.png" alt="Logo móvil" class="logo-img">
    <h1>VoryaBite</h1>
  </header>

  <main class="container">

    <section class="section-title">
        <h2 class="animated-title">Desayunos</h2>
    </section>

    <div class="add-recipe">
      <button onclick="window.location.href='nueva.php'" title="Agregar nueva receta">
        ➕ Nueva Receta
      </button>
    </div>
    
    <!-- Botón flotante móvil -->
<a href="nueva.php" class="btn-float" title="Agregar receta">+</a>


    <!-- === FEED DE RECETAS === -->
    <section class="feed" id="recetas">
      <?php if (empty($recetas)): ?>
        <p>No hay recetas aún 😋 ¡Sé el primero en publicar!</p>
      <?php else: ?>
        <?php foreach ($recetas as $receta): ?>
          <article class="post" data-receta-id="<?= $receta['id'] ?>">

<article class="post" 
         data-receta-id="<?= $receta['id'] ?>"
         data-nombre="<?= strtolower(htmlspecialchars($receta['nombre'])) ?>">

            <!-- Imagen -->
            <?php if (!empty($receta['imagen'])): ?>
              <img src="../img/<?= htmlspecialchars($receta['imagen']) ?>" 
              alt="<?= htmlspecialchars($receta['nombre']) ?>" 
              class="post-img">
            <?php endif; ?>

            <!-- Contenido -->
            <div class="post-content">
              <h2><?= htmlspecialchars($receta['nombre']) ?></h2>
              <p class="autor">por @<?= htmlspecialchars($receta['username']) ?> · 
                <span class="categoria"><?= htmlspecialchars($receta['categoria']) ?></span>
              </p>
              <p class="descripcion"><?= nl2br(htmlspecialchars($receta['descripcion'])) ?></p>

              <?php if (!empty(trim($receta['ingredientes']))): ?>
                <details open>
                  <summary><strong>Ingredientes</strong></summary>
                  <div class="ingredientes"><?= nl2br(htmlspecialchars($receta['ingredientes'])) ?></div>
                </details>
              <?php endif; ?>

              <?php if (!empty(trim($receta['pasos']))): ?>
                <details open>
                  <summary><strong>Pasos</strong></summary>
                  <div class="pasos"><?= nl2br(htmlspecialchars($receta['pasos'])) ?></div>
                </details>
              <?php endif; ?>
            </div>

            <!-- Botones -->
            <div class="post-buttons">
            <button class="btn-like <?= in_array($receta['id'], $favoritos_usuario) ? 'liked' : '' ?>" 
              onclick="toggleFavorito(<?= $receta['id'] ?>, this)">
              <i class="<?= in_array($receta['id'], $favoritos_usuario) ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i> Me gusta
            </button>


            <button class="btn-comment" onclick="toggleComments(this)">
              <i class="fa-solid fa-comment"></i> Comentar
            </button>
            </div>

            <!-- Comentarios -->
            <div class="comment-panel" style="display:none;">
              <div class="comment-list" id="comentarios-<?= $receta['id'] ?>">
                <?php
                $idReceta = $receta['id'];
                $comentarios = $conn->prepare("SELECT c.comentario, c.fecha, u.username 
                                               FROM comentarios c 
                                               JOIN usuarios u ON c.usuario_id = u.id 
                                               WHERE c.receta_id = ? 
                                               ORDER BY c.fecha DESC");
                $comentarios->bind_param("i", $idReceta);
                $comentarios->execute();
                $res = $comentarios->get_result();

                if ($res && $res->num_rows > 0):
                  while ($c = $res->fetch_assoc()):
                ?>
                  <div class="comment">
                    <strong>@<?= htmlspecialchars($c['username']) ?></strong> 
                    <?= nl2br(htmlspecialchars($c['comentario'])) ?>
                    <span class="fecha">(<?= date("d/m/Y", strtotime($c['fecha'])) ?>)</span>
                  </div>
                <?php endwhile; else: ?>
                  <div class="comment vacio">Aún no hay comentarios.</div>
                <?php endif; ?>
              </div>

              <?php if ($usuario_id): ?>
                <form class="comment-form" onsubmit="enviarComentario(event, <?= $receta['id'] ?>)">
                  <input type="text" placeholder="Escribe un comentario..." required />
                  <button><i class="fa-solid fa-paper-plane"></i></button>
                </form>
              <?php else: ?>
                <p class="login-msg">Inicia sesión para comentar</p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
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
    <a href="buscar.php"><i class="fa-solid fa-search"></i><span>Buscar</span></a>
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
  <a href="#" onclick="openLogoutModal(); closeUserMenuMobile(); return false;">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
  </a>
</div>

  <script src="../js/script.js"></script>
  <script src="js/hambur.js"></script>
  <script src="../js/comentarios.js"></script>
  <script src="../js/favoritos.js"></script>
  <script src="../js/buscar.js"></script>

</body>
</html>
