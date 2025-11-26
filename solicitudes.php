<?php
include("conexion.php");

// ---- FUNCIÓN PARA CREAR NOTIFICACIONES ----
function crearNotificacion($conexion, $titulo, $mensaje) {
    $stmt = $conexion->prepare("INSERT INTO notificaciones (titulo, mensaje, fecha, leida) VALUES (?, ?, NOW(), 0)");
    $stmt->bind_param("ss", $titulo, $mensaje);
    $stmt->execute();
    $stmt->close();
}

// Guardar nueva solicitud
if(isset($_POST['guardar'])){
    $usuario = $_POST['usuario'];
    $asunto = $_POST['asunto'];
    $descripcion = $_POST['descripcion'];

    $stmt = $conexion->prepare("INSERT INTO solicitudes (usuario, asunto, descripcion) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $asunto, $descripcion);
    if(!$stmt->execute()){
        die("Error al guardar la solicitud: " . $stmt->error);
    }
    $stmt->close();

    // 🔔 Crear notificación
    $titulo = "Nueva solicitud de $usuario";
    $mensaje = "Se registró una nueva solicitud: $asunto";
    crearNotificacion($conexion, $titulo, $mensaje);
}

if(isset($_GET['accion']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $estado = ($_GET['accion'] === 'aprobar') ? 'Aprobada' : 'Rechazada';

    // Obtener datos para la notificación
    $info = $conexion->query("SELECT usuario, asunto FROM solicitudes WHERE id=$id")->fetch_assoc();
    $usuario = $info['usuario'];
    $asunto = $info['asunto'];

    // Actualizar solicitud
    $stmt = $conexion->prepare("UPDATE solicitudes SET estado=? WHERE id=?");
    $stmt->bind_param("si", $estado, $id);
    if(!$stmt->execute()){
        die("Error al actualizar la solicitud: " . $stmt->error);
    }
    $stmt->close();

    // 🔔 Crear notificación por aprobación/rechazo
    $titulo = "Solicitud $estado";
    $mensaje = "La solicitud '$asunto' del usuario $usuario fue $estado.";
    crearNotificacion($conexion, $titulo, $mensaje);

    header("Location: solicitudes.php");
    exit;
}

// Consultar solicitudes
$resultado = $conexion->query("SELECT * FROM solicitudes ORDER BY fecha_solicitud DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Módulo de Solicitudes</title>
<style>
    body { font-family: Arial, sans-serif; background-color: #f5f6f7; margin: 20px; }
    h2, h3 { color: #2e7d32; }
    .formulario-solicitudes, table { width: 100%; margin-bottom: 20px; }
    .formulario-solicitudes input, 
    .formulario-solicitudes textarea, 
    .formulario-solicitudes button { width: 100%; padding: 10px; margin: 5px 0; border-radius: 5px; border: 1px solid #ccc; }
    .formulario-solicitudes button { background-color: #2e7d32; color: white; font-weight: bold; border: none; cursor: pointer; }
    .tabla-scroll { overflow-x: auto; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #2e7d32; color: white; }
    a { text-decoration: none; padding: 5px 10px; border-radius: 5px; color: white; }
    .aprobar { background-color: #4caf50; }
    .rechazar { background-color: #f44336; }
    
</style>
</head>
<body>

<div id="contenido-principal">

<!-- 🔙 Botón para volver al inicio del sistema -->
<a href="dashboard.php"
   style="display:inline-block;
          background-color:#2e7d32;
          color:white;
          padding:10px 20px;
          border-radius:8px;
          text-decoration:none;
          font-weight:bold;
          margin:15px 0;
          box-shadow:0 2px 6px rgba(0,0,0,0.3);">
  ⬅ Volver al inicio
</a>

  <h2>📄 Módulo de Solicitudes</h2>

  <!-- Formulario para nueva solicitud -->
  <form method="POST" action="" class="formulario-solicitudes">
      <label>Usuario:</label>
      <input type="text" name="usuario" placeholder="Nombre del solicitante" required>

      <label>Asunto:</label>
      <input type="text" name="asunto" placeholder="Asunto de la solicitud" required>

      <label>Descripción:</label>
      <textarea name="descripcion" placeholder="Detalle de la solicitud" required></textarea>

      <button type="submit" name="guardar">Guardar Solicitud</button>
  </form>

  <hr>

  <h3>Solicitudes actuales</h3>
  <div class="tabla-scroll">
    <table>
      <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Asunto</th>
          <th>Descripción</th>
          <th>Estado</th>
          <th>Fecha</th>
          <th>Acciones</th>
      </tr>
      <?php while($fila = $resultado->fetch_assoc()){ ?>
      <tr>
          <td><?php echo htmlspecialchars($fila['id']); ?></td>
          <td><?php echo htmlspecialchars($fila['usuario']); ?></td>
          <td><?php echo htmlspecialchars($fila['asunto']); ?></td>
          <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
          <td><?php echo htmlspecialchars($fila['estado']); ?></td>
          <td><?php echo htmlspecialchars($fila['fecha_solicitud']); ?></td>
          <td>
              <?php if($fila['estado'] == 'Pendiente'){ ?>
                  <a href="?accion=aprobar&id=<?php echo $fila['id']; ?>" class="aprobar">Aprobar</a>
                  <a href="?accion=rechazar&id=<?php echo $fila['id']; ?>" class="rechazar">Rechazar</a>
              <?php } else { echo "-"; } ?>
          </td>
      </tr>
      <?php } ?>
    </table>
  </div>

</div>

</body>
</html>