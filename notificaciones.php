<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Verifica si hay sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$clave = "12345";
$baseDeDatos = "rotechnax10";
$puerto = 3309;

$conexion = new mysqli($servidor, $usuario, $clave, $baseDeDatos, $puerto);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// Si se marca como leída
if (isset($_GET['leer'])) {
    $id = intval($_GET['leer']);
    $conexion->query("UPDATE notificaciones SET leida = 1 WHERE id = $id");
    header("Location: notificaciones.php");
    exit();
}

// Si se elimina una notificación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM notificaciones WHERE id = $id");
    header("Location: notificaciones.php");
    exit();
}

// Obtener notificaciones
$notificaciones = $conexion->query("SELECT * FROM notificaciones ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📢 Módulo de Notificaciones</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
    }
    .card {
        width: 800px;
        border-radius: 15px;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15);
    }
    .card-header {
        background-color: #0d6efd;
        color: white;
        font-weight: bold;
        font-size: 1.3rem;
    }
    .btn-volver {
        position: absolute;
        top: 20px;
        left: 20px;
        background-color: #198754;
        border: none;
        color: white;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }
    .btn-volver:hover {
        background-color: #157347;
    }
</style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">⬅ Volver al inicio</a>

<div class="card">
    <div class="card-header text-center">
        📢 Módulo de Notificaciones
    </div>
    <div class="card-body">
        <?php if ($notificaciones->num_rows == 0): ?>
            <div class="alert alert-info text-center">No hay notificaciones disponibles</div>
        <?php else: ?>
            <div class="list-group">
                <?php while ($n = $notificaciones->fetch_assoc()): ?>
                    <div class="list-group-item mb-2 shadow-sm rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">
                                    <?php echo htmlspecialchars($n['titulo']); ?>
                                    <?php if ($n['leida'] == 0): ?>
                                        <span class="badge bg-warning text-dark">Nueva</span>
                                    <?php endif; ?>
                                </h5>
                                <p class="mb-1"><?php echo htmlspecialchars($n['mensaje']); ?></p>
                                <small class="text-muted"><?php echo $n['fecha']; ?></small>
                            </div>
                            <div>
                                <?php if ($n['leida'] == 0): ?>
                                    <a href="?leer=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-success">Marcar leída</a>
                                <?php endif; ?>
                                <a href="?eliminar=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-danger">Eliminar</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>