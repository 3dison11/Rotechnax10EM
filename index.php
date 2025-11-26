<?php
session_start();

// Si el usuario ya está logueado, ir al dashboard
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
} else {
    // Si no ha iniciado sesión, ir al login
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rotecnax10 - Alimentación Inteligente</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <!-- Sección de Login / Registro -->
  <section id="auth-container" class="auth-container">
    <div class="auth-box">
      <h2>Iniciar Sesión</h2>

      <form action="login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required />
        <input type="password" name="password" placeholder="Contraseña" required />
        <button type="submit" name="login">Ingresar</button>
      </form>

      <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
  </section>

  <footer>
    &copy; 2025 <strong>Rotecnax10</strong> | <a href="#">Políticas de privacidad</a>
  </footer>

</body>
</html>