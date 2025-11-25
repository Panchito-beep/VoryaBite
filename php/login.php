<?php
include 'conexion.php';
session_start();

$error_message = ""; // ⚙️ Variable para mostrar mensaje dentro del formulario

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST["username"]);
  $password = trim($_POST["password"]);

  // Buscar en tabla de usuarios normales
  $stmt = $conn->prepare("SELECT * FROM usuarios WHERE username = ? AND password = ?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $_SESSION['usuario'] = [
      'id' => $row['id'],
      'nombre' => $row['username'],
      'rol' => 'usuario'
    ];
    header("Location: index.php");
    exit();
  }

  // Buscar en tabla de administradores
  $stmt = $conn->prepare("SELECT * FROM admin WHERE usuario = ? AND contrasena = ?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result_admin = $stmt->get_result();

  if ($result_admin->num_rows === 1) {
    $row = $result_admin->fetch_assoc();
    $_SESSION['usuario'] = [
      'id' => $row['id'],
      'nombre' => $row['usuario'],
      'rol' => 'admin'
    ];
    header("Location: admin.php");
    exit();
  }

  // ⚙️ Si no se encontró usuario
  $error_message = "Usuario o contraseña incorrectos";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="icon" href="../img/alfresii.png">
  <link rel="stylesheet" href="../css/login.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>

<body>
  <div class="wrapper">
    <form method="POST" action="">
      <h1>Login</h1>

      <div class="input-box">
        <input type="text" name="username" placeholder="Usuario" required />
        <i class='bx bxs-user'></i>
      </div>

      <div class="input-box">
        <input type="password" name="password" placeholder="Contraseña" required id="password-login">
        <i class='bx bxs-lock-alt lock-icon'></i>
        <i class='bx bx-show toggle-password' id="togglePasswordLogin" style="display: none;"></i>
      </div>

      <!-- Mensaje de error justo debajo del campo de contraseña -->
      <?php if (!empty($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
      <?php endif; ?>

      <div class="remember-forgot">
        <label><input type="checkbox">Recordarme</label>
        <label><a href="#">¿Olvidaste tu contraseña?</a></label>
      </div>

      <button type="submit" class="btn">Login</button>

      <div class="register-link">
        <p>¿No tienes una cuenta? <a href="register.php">Registrarse</a></p>
      </div>
    </form>
  </div>

  <script src="../js/script.js"></script>
</body>
</html>