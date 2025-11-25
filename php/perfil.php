<?php
session_start();
require_once("conexion.php"); // Debe definir $conn como mysqli

// --- Validaciones básicas ---
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Usuario logueado (fallbacks para 'nombre')
$usuario = $_SESSION['usuario'];
$usuario_id = intval($usuario['id'] ?? 0);
$usuario_nombre = htmlspecialchars($usuario['nombre'] ?? $usuario['username'] ?? 'Usuario');

// perfil_id (si no viene por GET mostramos el perfil propio)
$perfil_id = isset($_GET['id']) ? intval($_GET['id']) : $usuario_id;

// Obtener datos del perfil visitado
$stmt_user = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
if (!$stmt_user) {
    die("Error prepare usuario: " . $conn->error);
}
$stmt_user->bind_param("i", $perfil_id);
$stmt_user->execute();
$perfil = $stmt_user->get_result()->fetch_assoc();

if (!$perfil) {
    echo "Este usuario no existe.";
    exit();
}

// Nombre para mostrar en el perfil (protección contra keys faltantes)
$perfil_nombre = htmlspecialchars($perfil['nombre'] ?? $perfil['username'] ?? 'Usuario');

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil - <?= $perfil_nombre ?></title>
<link rel="icon" href="../img/alfresii.png">
<link rel="stylesheet" href="../css/perfil.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
  <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
  <h1>VoryaBite</h1>
  <button class="logout-btn" onclick="openLogoutModal()">Cerrar sesión <i class="fa-solid fa-right-from-bracket"></i></button>
</header>


<section class="profile-header">

  <img src="../img/<?= !empty($perfil['foto']) ? htmlspecialchars($perfil['foto']) : 'user-placeholder.png' ?>" alt="Foto de <?= $perfil_nombre ?>">

  <h2><?= $perfil_nombre ?></h2>
  <p>@<?= strtolower(htmlspecialchars($perfil['nombre'] ?? $perfil['username'] ?? 'user')) ?></p>

  <div class="profile-stats">
      <div>
        <span>
          <?php
          // Publicaciones
          $stmt_count = $conn->prepare("SELECT COUNT(*) AS total FROM recetas WHERE usuario_id = ?");
          $stmt_count->bind_param("i", $perfil_id);
          $stmt_count->execute();
          $res = $stmt_count->get_result()->fetch_assoc();
          echo intval($res['total'] ?? 0);
          ?>
        </span> Publicaciones
      </div>

      <div>
        <span>
          <?php
          // Seguidores
          $stmtFollowers = $conn->prepare("SELECT COUNT(*) AS total FROM seguidores WHERE seguido_id = ?");
          $stmtFollowers->bind_param("i", $perfil_id);
          $stmtFollowers->execute();
          $resF = $stmtFollowers->get_result()->fetch_assoc();
          echo intval($resF['total'] ?? 0);
          ?>
        </span> Seguidores
      </div>

      <div>
        <span>
          <?php
          // Siguiendo
          $stmtFollowing = $conn->prepare("SELECT COUNT(*) AS total FROM seguidores WHERE seguidor_id = ?");
          $stmtFollowing->bind_param("i", $perfil_id);
          $stmtFollowing->execute();
          $resG = $stmtFollowing->get_result()->fetch_assoc();
          echo intval($resG['total'] ?? 0);
          ?>
        </span> Siguiendo
      </div>
  </div>

  <!-- BOTÓN SEGUIR / DEJAR DE SEGUIR (solo si no es tu propio perfil) -->
  <?php if ($usuario_id !== $perfil_id): ?>

      <?php
      // Ver si YA SIGUE al usuario (¡¡IMPORTANTE: tipos y cantidad en bind_param!!)
      $checkFollow = $conn->prepare("SELECT 1 FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
      if (!$checkFollow) {
          // fallback: no mostrar botón si hay error
          $yaSigue = false;
      } else {
          $checkFollow->bind_param("ii", $usuario_id, $perfil_id); // <<-- "ii" para dos enteros
          $checkFollow->execute();
          $yaSigue = $checkFollow->get_result()->num_rows > 0;
      }
      ?>

      <form action="seguir.php" method="POST">
          <input type="hidden" name="seguidor_id" value="<?= $usuario_id ?>">
          <input type="hidden" name="seguido_id" value="<?= $perfil_id ?>">

          <?php if ($yaSigue): ?>
              <button type="submit" name="accion" value="unfollow" class="unfollow-btn">Dejar de seguir</button>
          <?php else: ?>
              <button type="submit" name="accion" value="follow" class="follow-btn">Seguir</button>
          <?php endif; ?>
      </form>

  <?php else: ?>

      <!-- Formulario editar perfil SOLO si es el dueño -->
      <div class="profile-actions">
        <button onclick="document.getElementById('editProfileForm').classList.toggle('show')">Editar Perfil</button>

        <form id="editProfileForm" action="editar_perfil.php" method="post" enctype="multipart/form-data" class="hidden-form">
          <label for="profile_image">Cambiar foto de perfil:</label>
          <input type="file" name="profile_image" id="profile_image" accept="image/*" required>
          <button type="submit">Guardar</button>
        </form>
      </div>

  <?php endif; ?>

</section>


<section class="posts-grid">
<?php
$stmt = $conn->prepare("SELECT id, nombre, imagen FROM recetas WHERE usuario_id = ?");
$stmt->bind_param("i", $perfil_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($receta = $result->fetch_assoc()) {

        $img_path = "../img/" . ($receta['imagen'] ?? '');
        if (!file_exists($img_path) || empty($receta['imagen'])) {
            $img_path = "../img/placeholder.png";
        }

        echo '<div class="post-card">';
        echo '<img src="' . htmlspecialchars($img_path) . '" alt="' . htmlspecialchars($receta['nombre'] ?? '') . '">';
        echo '<div class="post-info">';
        echo '<div><i class="fa-solid fa-utensils"></i> ' . htmlspecialchars($receta['nombre'] ?? '') . '</div>';

        // Likes (protección: bind_param correcto)
        $stmt_likes = $conn->prepare("SELECT COUNT(*) AS total FROM favoritos WHERE receta_id = ?");
        $stmt_likes->bind_param("i", $receta['id']);
        $stmt_likes->execute();
        $likesRow = $stmt_likes->get_result()->fetch_assoc();
        echo '<div><i class="fa-regular fa-heart"></i> ' . intval($likesRow['total'] ?? 0) . '</div>';

        // Comentarios
        $stmt_comments = $conn->prepare("SELECT COUNT(*) AS total FROM comentarios WHERE receta_id = ?");
        $stmt_comments->bind_param("i", $receta['id']);
        $stmt_comments->execute();
        $commentsRow = $stmt_comments->get_result()->fetch_assoc();
        echo '<div><i class="fa-regular fa-comment"></i> ' . intval($commentsRow['total'] ?? 0) . '</div>';

        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<p style="grid-column: 1/-1; text-align: center;">No hay publicaciones.</p>';
}
?>
</section>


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
