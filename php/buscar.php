<?php
include 'conexion.php';
session_start();

// Obtener todas las recetas y usuarios para buscarlos en vivo
$recetas = $conn->query("SELECT id, nombre, descripcion, imagen, usuario_id, categoria FROM recetas ORDER BY fecha_publicacion DESC")->fetch_all(MYSQLI_ASSOC);
$usuarios = $conn->query("SELECT id, username FROM usuarios")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buscar | VoryaBite</title>
<link rel="icon" href="../img/alfresii.png">
<link rel="stylesheet" href="../css/buscar.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>
<body>

<div class="search-container">
    <form class="search-form" autocomplete="off">
        <input type="text" id="search" placeholder="Buscar recetas o usuarios..." />
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    
    <div class="results">

        <!-- RECETAS -->
        <div id="recetas-results" class="grid">
        <?php foreach($recetas as $receta): 
            $cat = strtolower($receta['categoria']);

            $archivo = ($cat === "desayunos") ? "desayunos.php" :
                       (($cat === "comidas") ? "comidas.php" : "postres.php");
        ?>
            <a href="<?= $archivo ?>?id=<?= $receta['id'] ?>" 
               class="receta-card"
               data-nombre="<?= strtolower(htmlspecialchars($receta['nombre'])) ?>">

                <img src="<?= !empty($receta['imagen']) ? "../img/" . htmlspecialchars($receta['imagen']) : "../img/default.png" ?>" 
                     alt="<?= htmlspecialchars($receta['nombre']) ?>">

                <p class="nombre"><?= htmlspecialchars($receta['nombre']) ?></p>
            </a>
        <?php endforeach; ?>
        </div>

        <!-- USUARIOS -->
        <div id="usuarios-results" class="grid">
        <?php foreach($usuarios as $user): ?>
            <a href="perfil.php?id=<?= $user['id'] ?>" 
               class="user-card"
               data-username="<?= strtolower(htmlspecialchars($user['username'])) ?>">

                <div class="avatar"><?= strtoupper(substr($user['username'],0,1)) ?></div>
                <p class="nombre"><?= htmlspecialchars($user['username']) ?></p>
            </a>
        <?php endforeach; ?>
        </div>

        <p class="no-results" style="display:none;">No se encontraron resultados.</p>
    </div>
</div>

<!-- FOOTER APP SOLO ICONOS -->
<nav class="app-bottom-nav">
    <a href="index.php"><i class="fa-solid fa-house"></i></a>
    <a href="favoritos.php"><i class="fa-solid fa-heart"></i></a>
    <a href="comunidad.php"><i class="fa-solid fa-users"></i></a>
    <?php if (isset($_SESSION['usuario'])): ?>
      <a href="#" onclick="openLogoutModal(); return false;"><i class="fa-solid fa-user-circle"></i></a>
    <?php else: ?>
      <a href="login.php"><i class="fa-solid fa-user"></i></a>
    <?php endif; ?>
</nav>

<script src="../js/buscar.js"></script>

</body>
</html>
