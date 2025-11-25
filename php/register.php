<?php
include 'conexion.php';
session_start();

$error_message = ""; // mensaje de error visual

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $email = $_POST["email"];
  $password = $_POST["password"];

  // Validar que sea Gmail
  if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
    $error_message = 'Solo se permiten correos de Gmail (@gmail.com).';
  } else {
    // Verificar si ya existe
    $check = $conn->prepare("SELECT * FROM usuarios WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $error_message = 'El usuario o correo ya están registrados.';
    } else {
      // Insertar nuevo usuario
      $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $username, $email, $password);

      if ($stmt->execute()) {
        $_SESSION["username"] = $username;
        header("Location: ../login.php"); // redirige a login
        exit();
      } else {
        $error_message = 'Error al registrar.';
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="icon" href="../img/alfresii.png">
  <link rel="stylesheet" href="../css/register.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
  <div class="wrapper">
    <form method="POST" action="">
      <h1>Registrarse</h1>

      <div class="input-box">
        <input type="text" name="username" placeholder="Usuario" required />
        <i class='bx bxs-user'></i>
      </div>

      <div class="input-box">
        <input type="email" name="email" placeholder="Correo electrónico" required />
        <i class='bx bxs-envelope'></i>
      </div>

      <!-- Mensaje de error debajo del campo de correo -->
      <?php if (!empty($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
      <?php endif; ?>

      <div class="input-box">
        <input type="password" name="password" placeholder="Contraseña" required id="password-register">
        <i class='bx bxs-lock-alt lock-icon'></i>
        <i class='bx bx-show toggle-password' id="togglePasswordRegister" style="display: none;"></i>
      </div>

      <button type="submit" class="btn">Registrarse</button>

      <div class="register-link">
        <p>¿Ya tienes una cuenta? <a href="login.php">Iniciar sesión</a></p>
      </div>
    </form>
  </div>

  <script src="../js/script.js"></script>
</body>
</html>
