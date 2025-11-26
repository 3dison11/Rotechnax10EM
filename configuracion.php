<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// --- CONEXIÓN A LA BASE DE DATOS ---
$servidor = "localhost";
$usuario = "root";
$clave = "12345";
$baseDeDatos = "rotechnax10";
$puerto = 3309;

$conexion = new mysqli($servidor, $usuario, $clave, $baseDeDatos, $puerto);
if ($conexion->connect_error) {
    die("❌ Conexión fallida: " . $conexion->connect_error);
}

// --- GUARDAR CONFIGURACIÓN ---
if (isset($_POST['guardar'])) {
    $bloqueo = isset($_POST['bloqueo_dispensadores']) ? 1 : 0;
    $tiempo = intval($_POST['tiempo_alimentacion']);
    $consumo = floatval($_POST['consumo_maximo']);
    $tipo = $_POST['tipo_concentrado'];

    // Actualizar la tabla
    $sql = "UPDATE configuracion_alimentacion 
            SET bloqueo_dispensadores=?, tiempo_alimentacion=?, consumo_maximo=?, tipo_concentrado=? 
            WHERE id=1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iids", $bloqueo, $tiempo, $consumo, $tipo);
    $stmt->execute();

    // Crear notificación automática
    $usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Administrador';
    $conexion->query("
        INSERT INTO notificaciones (titulo, mensaje, tipo)
        VALUES (
            'Configuración actualizada',
            'El usuario $usuario modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).',
            'info'
        )
    ");

    $mensaje = "✅ Configuración actualizada correctamente.";
}

// --- CONSULTAR CONFIGURACIÓN ACTUAL ---
$result = $conexion->query("SELECT * FROM configuracion_alimentacion WHERE id=1");
if ($result && $result->num_rows > 0) {
    $config = $result->fetch_assoc();
} else {
    $config = [
        'bloqueo_dispensadores' => 0,
        'tiempo_alimentacion' => 5,
        'consumo_maximo' => 100.00,
        'tipo_concentrado' => 'Concentrado estándar'
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo de Configuración</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #8af16aff, #bbdefb);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    .btn-regresar {
        position: absolute;
        top: 20px;
        left: 20px;
        background-color: #28a745ff;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 1rem;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-regresar:hover {
        background-color: #218838ff;
    }
    .card {
        max-width: 550px;
        width: 100%;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.15);
        border: none;
    }
    .card-header {
        background-color: #0d6efd;
        color: white;
        font-weight: bold;
        text-align: center;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        font-size: 1.3rem;
    }
    .btn-primary {
        width: 100%;
        padding: 10px;
        font-size: 1.1rem;
        border-radius: 8px;
    }
</style>
</head>
<body>
</style>  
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

<div class="card">
    <div class="card-header">
        ⚙ Módulo de Configuración
    </div>
    <div class="card-body">
        <?php if (isset($mensaje)) echo "<div class='alert alert-info text-center'>$mensaje</div>"; ?>

        <form method="POST">
            <div class="form-check form-switch mb-4">
                <input class="form-check-input" type="checkbox" name="bloqueo_dispensadores" id="bloqueo"
                    <?php echo ($config['bloqueo_dispensadores'] ? 'checked' : ''); ?>>
                <label class="form-check-label" for="bloqueo">Bloquear dispensadores</label>
            </div>

            <div class="mb-3">
                <label for="tiempo" class="form-label">⏱ Tiempo de alimentación (segundos)</label>
                <input type="number" class="form-control" id="tiempo" name="tiempo_alimentacion"
                       value="<?php echo $config['tiempo_alimentacion']; ?>" min="1">
            </div>

            <div class="mb-4">
                <label for="consumo" class="form-label">⚡ Consumo máximo</label>
                <input type="number" class="form-control" id="consumo" name="consumo_maximo"
                       value="<?php echo $config['consumo_maximo']; ?>" step="0.01" min="0">
            </div>

            <div class="mb-3">
                <label for="tipo_concentrado" class="form-label">🐷 Tipo de concentrado</label>
                <select class="form-select" id="tipo_concentrado" name="tipo_concentrado">
                    <option value="gestacion normal" <?php if($config['tipo_concentrado'] == 'gestacion normal') echo 'selected'; ?>>gestacion normal</option>
                    <option value="Maxicerdas gestacion" <?php if($config['tipo_concentrado'] == 'Maxicerdas gestación') echo 'selected'; ?>>Maxicerdas gestación</option>
                    <option value="Lactancia primeriza" <?php if($config['tipo_concentrado'] == 'Lactancia primeriza') echo 'selected'; ?>>Lactancia primeriza</option>
                    <option value="Lactancia normal" <?php if($config['tipo_concentrado'] == 'Lactancia normal') echo 'selected'; ?>>Lactancia normal</option>
                </select>
            </div>

            <button type="submit" name="guardar" class="btn btn-primary">💾 Guardar configuración</button>
        </form>
    </div>
</div>
</body>
</html>