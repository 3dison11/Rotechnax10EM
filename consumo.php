<?php
include("includes/conexion.php");
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// INSERTAR (registrar consumo)
if (isset($_POST['guardar'])) {
    $animal = $_POST['animal'];
    $dispensador = $_POST['dispensador'];
    $cantidad = $_POST['cantidad'];
    $fecha = $_POST['fecha'];
    $usuario = $_SESSION['usuario']; // para saber quién hizo la acción

    $sql = "INSERT INTO consumo (animal, dispensador, cantidad, fecha)
            VALUES ('$animal', '$dispensador', '$cantidad', '$fecha')";
    mysqli_query($conexion, $sql);

    // 🔔 Insertar notificación automática
    $conexion->query("
        INSERT INTO notificaciones (titulo, mensaje, tipo)
        VALUES (
            'Nuevo registro de consumo',
            'El usuario $usuario registró un consumo de $cantidad kg para el animal $animal en el dispensador $dispensador.',
            'success'
        )
    ");

    header("Location: consumo.php");
    exit();
}

// ELIMINAR (eliminar consumo)
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $usuario = $_SESSION['usuario'];

    // Obtener datos antes de eliminar (para mensaje informativo)
    $res = mysqli_query($conexion, "SELECT animal, dispensador, cantidad FROM consumo WHERE id=$id");
    $datos = mysqli_fetch_assoc($res);

    mysqli_query($conexion, "DELETE FROM consumo WHERE id = $id");

    // 🔔 Insertar notificación automática de eliminación
    $conexion->query("
        INSERT INTO notificaciones (titulo, mensaje, tipo)
        VALUES (
            'Registro de consumo eliminado',
            'El usuario $usuario eliminó un registro de consumo de {$datos['cantidad']} kg para el animal {$datos['animal']} en el dispensador {$datos['dispensador']}.',
            'danger'
        )
    ");

    header("Location: consumo.php");
    exit();
}

// CONSULTAR registros de consumo
$resultado = mysqli_query($conexion, "SELECT * FROM consumo ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rotecnax10 - Módulo de Consumo</title>
  <link rel="stylesheet" href="css/estilos.css"> 
</head>

<style>
body {
  margin: 0;
  padding: 10px;
  background: linear-gradient(135deg, #cff3d0ff, #b6d4ecff);
  font-family: 'Segoe UI', Arial, sans-serif;
  box-sizing: border-box;
}

*,
*:before,
*:after {
  box-sizing: inherit;
}

form, table {
  width: 100%;
  max-width: 100%;
  overflow-x: auto;
}

.btn-volver {
  display:inline-block;
  background-color:#2e7d32;
  color:white;
  padding:10px 20px;
  border-radius:8px;
  text-decoration:none;
  font-weight:bold;
  margin:15px 0;
  box-shadow:0 2px 6px rgba(0,0,0,0.3);
}
</style>  

<!-- 🔙 Botón para volver al inicio del sistema -->
<a href="dashboard.php" class="btn-volver">⬅ Volver al inicio</a>

<body>
<div class="main-content">
  <h2>📊 Módulo de Consumo</h2>

  <div class="card">
    <h2 style="text-align:center;">Registrar Consumo</h2>
    <form method="POST" style="text-align:left; max-width:400px; margin:auto;">
      <label>Animal:</label>
      <input type="text" name="animal" required style="width:100%;padding:8px;"><br><br>
      <label>Dispensador:</label>
      <input type="text" name="dispensador" required style="width:100%;padding:8px;"><br><br>
      <label>Cantidad (kg):</label>
      <input type="number" step="0.01" name="cantidad" required style="width:100%;padding:8px;"><br><br>
      <label>Fecha:</label>
      <input type="date" name="fecha" required style="width:100%;padding:8px;"><br><br>
      <input type="submit" name="guardar" value="Guardar" style="background:#1e88e5;color:white;padding:10px 20px;border:none;border-radius:5px;">
    </form>
  </div>

  <div class="card">
    <h3>Registros de Consumo</h3>
    <table border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse;">
      <tr style="background:#0d47a1; color:white;">
        <th>ID</th>
        <th>Animal</th>
        <th>Dispensador</th>
        <th>Cantidad (kg)</th>
        <th>Fecha</th>
        <th>Acciones</th>
      </tr>
      <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
      <tr>
        <td><?= $fila['id'] ?></td>
        <td><?= $fila['animal'] ?></td>
        <td><?= $fila['dispensador'] ?></td>
        <td><?= $fila['cantidad'] ?></td>
        <td><?= $fila['fecha'] ?></td>
        <td><a href="consumo.php?eliminar=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar registro?')">🗑 Eliminar</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>

</body>
</html>