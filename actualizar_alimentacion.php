<?php
session_start();
include("includes/conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener configuración actual
$config = $conexion->query("SELECT * FROM configuracion_alimentacion LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Configuración de Alimentacion - Rotecnax10</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<section id="app" class="app">
  <header>
    <h1>⚙ Configuración de Alimentacion</h1>
  </header>

  <main id="content" class="content">
    <div class="contenedor">
      
      <!-- Bloqueo de dispensadores -->
      <div class="tarjeta">
        <h2>🔒 Bloquear dispensadores</h2>
        <form action="actualizar_alimentacion.php" method="POST">
          <label>
            <input type="checkbox" name="bloquear_dispensadores" value="1" <?= $config['bloquear_dispensadores']?'checked':'' ?>>
            Activar bloqueo
          </label>
          <button type="submit">Guardar</button>
        </form>
      </div>

      <!-- Regulación tiempo de alimentación -->
      <div class="tarjeta">
        <h2>⏱ Tiempo de alimentacion</h2>
        <form action="actualizar_alimentacion.php" method="POST">
          <label>Tiempo por sesión (minutos):</label>
          <input type="number" name="tiempo_alimentacion" min="1" max="60" value="<?= $config['tiempo_alimentacion'] ?>">
          <button type="submit">Guardar</button>
        </form>
      </div>

      <!-- Regulación del consumo de concentrado -->
      <div class="tarjeta">
        <h2>🍖 Consumo de concentrado</h2>
        <form action="actualizar_alimentacion.php" method="POST">
          <label>Consumo por sesión (kg):</label>
          <input type="number" name="consumo_concentrado" step="0.1" min="0.1" value="<?= $config['consumo_concentrado'] ?>">
          <button type="submit">Guardar</button>
        </form>
      </div>

    </div>
  </main>
</section>

</body>
</html>