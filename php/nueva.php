<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_SESSION['usuario']['id'];
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $ingredientes = trim($_POST['ingredientes']);
    $pasos = trim($_POST['pasos']);
    $categoria = trim($_POST['categoria']);

    // === SUBIDA DE IMAGEN ===
    $imagen_nombre = NULL;
    if (!empty($_FILES['imagen']['name'])) {
        $nombre_original = basename($_FILES['imagen']['name']);
        $imagen_nombre = time() . '_' . preg_replace('/\s+/', '_', $nombre_original); // elimina espacios
        $imagen_tmp = $_FILES['imagen']['tmp_name'];

        // 📁 Guardamos en la carpeta "img" para que todas las páginas la encuentren
        $carpeta_destino = '../img/' . $imagen_nombre;

        if (!move_uploaded_file($imagen_tmp, $carpeta_destino)) {
            echo "<script>alert('Error al subir la imagen');</script>";
        }
    }

    // === INSERTAR EN LA BD ===
    $stmt = $conn->prepare("INSERT INTO recetas (usuario_id, nombre, descripcion, ingredientes, pasos, imagen, categoria) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $usuario_id, $nombre, $descripcion, $ingredientes, $pasos, $imagen_nombre, $categoria);

    if ($stmt->execute()) {
        // 🔥 Redirigir según la categoría seleccionada
        $categoria = strtolower(trim($categoria)); // ejemplo: "Desayunos" → "desayunos"
        $categoria = str_replace(' ', '', $categoria); // elimina espacios

        switch ($categoria) {
            case 'desayunos':
                $destino = 'desayunos.php';
                break;
            case 'comidas':
                $destino = 'comidas.php';
                break;
            case 'postres':
                $destino = 'postres.php';
                break;
            default:
                $destino = 'recetas.php';
                break;
        }

        echo "<script>
                alert('Receta publicada con éxito');
                window.location.href='$destino';
              </script>";
        exit;
    } else {
        echo "<script>alert('Error al guardar la receta: " . addslashes($stmt->error) . "');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nueva Receta | VoryaBite</title>
  <link rel="icon" href="../img/alfresii.png" />
  <link rel="stylesheet" href="../css/nueva.css" />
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
      </nav>
    </div>
  </header>

  <!-- HEADER APP (solo móvil) -->
  <header class="app-header">
    <img src="../img/alfresii.png" alt="Logo móvil" class="logo-img">
    <h1>VoryaBite</h1>
  </header>

  <main class="container">
    <section class="feed">

      <form class="receta-form" method="POST" enctype="multipart/form-data">
        <label for="nombre">Nombre de la receta:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="3" required></textarea>

        <label for="ingredientes">Ingredientes:</label>
        <textarea id="ingredientes" name="ingredientes" rows="5" placeholder="• 1 taza de harina&#10;• 2 huevos..." required></textarea>

        <label for="pasos">Pasos:</label>
        <textarea id="pasos" name="pasos" rows="6" placeholder="1. Mezclar ingredientes&#10;2. Hornear..." required></textarea>

        <label for="imagen">Imagen (opcional):</label>
        <input type="file" id="imagen" name="imagen" accept="image/*">

        <label for="categoria">Sección:</label>
        <select id="categoria" name="categoria" required>
          <option value="" disabled selected>Selecciona una opción</option>
          <option value="Desayunos">Desayunos</option>
          <option value="Comidas">Comidas</option>
          <option value="Postres">Postres</option>
        </select>

        <button type="submit" class="btn-submit">Publicar Receta</button>

      </form>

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
      <a href="#" onclick="openLogoutModal(); return false;">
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

  <script src="../js/script.js"></script>
  <script src="../js/hambur.js"></script>
</body>
</html>
