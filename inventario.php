<?php
// Depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('conexion.php'); // Debe dejar $conexion como mysqli

// FUNCION: crear notificación (usa prepared statement)
function crearNotificacion($conexion, $titulo, $mensaje) {
    $sql = "INSERT INTO notificaciones (titulo, mensaje, fecha, leida) VALUES (?, ?, NOW(), 0)";
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("ss", $titulo, $mensaje);
        if (!$stmt->execute()) {
            // imprimir error de inserción en notificaciones (no detiene el flujo)
            error_log("Error insertar notificacion: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("Error prepare notificacion: " . $conexion->error);
    }
}

// INSERTAR PRODUCTO NUEVO
if (isset($_POST['guardar'])) {
    // obtener y sanitizar entrada básica
    $nombre = trim($_POST['nombre']);
    $tipo = trim($_POST['tipo']);
    $cantidad = $_POST['cantidad'];
    $unidad = trim($_POST['unidad']);
    $fecha = $_POST['fecha']; // yyyy-mm-dd

    // Prepared statement para insertar en inventario
    $sql = "INSERT INTO inventario (nombre, tipo, cantidad, unidad, fecha_actualizacion) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $conexion->prepare($sql)) {
        // usar 's' para nombre, tipo; 'd' para cantidad (double); 's' unidad; 's' fecha
        $stmt->bind_param("ssdss", $nombre, $tipo, $cantidad, $unidad, $fecha);
        if ($stmt->execute()) {
            // Crear notificación
            $titulo = "Nuevo producto registrado";
            $mensaje = "Se agregó el producto $nombre al inventario: $cantidad $unidad.";
            crearNotificacion($conexion, $titulo, $mensaje);

            echo "<script>alert('✅ Producto registrado correctamente');</script>";
        } else {
            echo "❌ Error al guardar (execute): " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        echo "❌ Error al preparar statement: " . htmlspecialchars($conexion->error);
    }
}

// ELIMINAR PRODUCTO
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    // tomar nombre antes de eliminar
    $nombreProd = '';
    if ($sel = $conexion->prepare("SELECT nombre FROM inventario WHERE id = ?")) {
        $sel->bind_param("i", $id);
        if ($sel->execute()) {
            $sel->bind_result($nombreProd);
            $sel->fetch();
        }
        $sel->close();
    }

    if ($del = $conexion->prepare("DELETE FROM inventario WHERE id = ?")) {
        $del->bind_param("i", $id);
        if ($del->execute()) {
            // Crear notificación (si se conocía el nombre lo usamos, si no, usamos id)
            $titulo = "Producto eliminado";
            $mensaje = $nombreProd ? "Se eliminó el producto $nombreProd del inventario." : "Se eliminó el producto con ID $id del inventario.";
            crearNotificacion($conexion, $titulo, $mensaje);

            echo "<script>alert('🗑 Producto eliminado'); window.location='inventario.php';</script>";
            exit();
        } else {
            echo "❌ Error al eliminar: " . htmlspecialchars($del->error);
        }
        $del->close();
    } else {
        echo "❌ Error preparar delete: " . htmlspecialchars($conexion->error);
    }
}

// CONSULTAR INVENTARIO ACTUAL
$resultado = $conexion->query("SELECT * FROM inventario ORDER BY fecha_actualizacion DESC");
if ($resultado === false) {
    echo "❌ Error al consultar inventario: " . htmlspecialchars($conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inventario de Concentrados</title>
<style>
/* (tu CSS aquí, lo dejo igual) */
body {
  background: linear-gradient(135deg, #e8f5e9, #bbdefb);
  font-family: Arial, sans-serif;
  padding: 20px;
}
form {
  background: white;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 8px;
  overflow: hidden;
}
th, td {
  padding: 8px 10px;
  border: 1px solid #ddd;
  text-align: center;
}
th {
  background-color: #2e7d32;
  color: white;
}
button {
  background: #2e7d32;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 5px;
  cursor: pointer;
}
button:hover {
  background: #1b5e20;
}
</style>
</head>
<body>

<a href="dashboard.php"
   style="display:inline-block; background:#2e7d32; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin-bottom:15px;">
⬅ Volver al inicio
</a>

<h2>📦 Módulo de Inventario</h2>

<form method="POST" action="">
  <h3>➕ Registrar nuevo concentrado</h3>

  <label>Nombre del producto:</label><br>
  <input type="text" name="nombre" required><br><br>

  <label>Tipo:</label><br>
  <input type="text" name="tipo" placeholder="Ej: Lactancia, Gestación..." required><br><br>

  <label>Cantidad:</label><br>
  <input type="number" step="0.01" name="cantidad" required><br><br>

  <label>Unidad:</label><br>
  <input type="text" name="unidad" value="kg" required><br><br>

  <label>Fecha de actualización:</label><br>
  <input type="date" name="fecha" required><br><br>

  <button type="submit" name="guardar">Guardar producto</button>
</form>

<h3>📋 Inventario actual</h3>
<table>
<tr>
  <th>ID</th>
  <th>Nombre</th>
  <th>Tipo</th>
  <th>Cantidad</th>
  <th>Unidad</th>
  <th>Fecha</th>
  <th>Acciones</th>
</tr>

<?php if ($resultado && $resultado->num_rows > 0): ?>
  <?php while ($fila = $resultado->fetch_assoc()) { ?>
  <tr>
    <td><?= htmlspecialchars($fila['id']) ?></td>
    <td><?= htmlspecialchars($fila['nombre']) ?></td>
    <td><?= htmlspecialchars($fila['tipo']) ?></td>
    <td><?= htmlspecialchars($fila['cantidad']) ?></td>
    <td><?= htmlspecialchars($fila['unidad']) ?></td>
    <td><?= htmlspecialchars($fila['fecha_actualizacion']) ?></td>
    <td><a href="inventario.php?eliminar=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar este registro?');">Eliminar</a></td>
  </tr>
  <?php } ?>
<?php else: ?>
  <tr><td colspan="7">No hay productos en el inventario.</td></tr>
<?php endif; ?>
</table>

<hr>

<!-- resto del formulario y tablas de movimientos (sin cambios funcionales) -->
<h3>🔁 Registrar movimiento de concentrado</h3>

<form method="POST" action="movimiento_inventario.php">
  <label>Concentrado:</label>
  <select name="producto_id" required>
    <option value="">-- Selecciona uno --</option>
    <?php
    $res = $conexion->query("SELECT * FROM inventario");
    while($row = $res->fetch_assoc()) {
        echo "<option value='".intval($row['id'])."'>".htmlspecialchars($row['nombre'])." (".htmlspecialchars($row['tipo']).")</option>";
    }
    ?>
  </select><br><br>

  <label>Tipo de movimiento:</label>
  <select name="tipo" required>
    <option value="entrada">Entrada</option>
    <option value="salida">Salida</option>
  </select><br><br>

  <label>Cantidad:</label>
  <input type="number" name="cantidad" min="1" required><br><br>

  <button type="submit">Registrar movimiento</button>
</form>

<hr>

<h3>📜 Historial de movimientos</h3>
<table>
<tr>
  <th>ID</th>
  <th>Producto</th>
  <th>Tipo</th>
  <th>Cantidad</th>
  <th>Saldo final</th>
  <th>Fecha</th>
</tr>
<?php
$sql = "SELECT m.id, i.nombre, m.tipo, m.cantidad, m.saldo_final, m.fecha
        FROM movimientos_inventario m
        INNER JOIN inventario i ON m.producto_id = i.id
        ORDER BY m.fecha DESC";
$res = $conexion->query($sql);
if ($res) {
    while($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row['id'])."</td>
                <td>".htmlspecialchars($row['nombre'])."</td>
                <td>".htmlspecialchars($row['tipo'])."</td>
                <td>".htmlspecialchars($row['cantidad'])."</td>
                <td>".htmlspecialchars($row['saldo_final'])."</td>
                <td>".htmlspecialchars($row['fecha'])."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>Error al obtener movimientos: ".htmlspecialchars($conexion->error)."</td></tr>";
}
?>
</table>
</body>
</html>