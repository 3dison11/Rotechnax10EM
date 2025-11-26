<?php
session_start();
include("configuracion.php");

// Procesar envío del formulario
if(isset($_POST['guardar'])) {
    $bloqueo = isset($_POST['bloqueo_dispensadores']) ? 1 : 0;
    $tiempo = intval($_POST['tiempo_alimentacion']);
    $consumo = floatval($_POST['consumo_maximo']);

    $sql = "UPDATE configuracion_alimentacion 
            SET bloqueo_dispensadores=?, tiempo_alimentacion=?, consumo_maximo=?
            WHERE id=1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iid", $bloqueo, $tiempo, $consumo);
    $stmt->execute();

    if($stmt->affected_rows > 0){
        $mensaje = "✅ Configuración actualizada correctamente";
    } else {
        $mensaje = "⚠ No hubo cambios en la configuración";
    }
}

// Obtener configuración actual
$config = $conexion->query("SELECT * FROM configuracion_alimentacion WHERE id=1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo de Configuración</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Módulo de Configuración</h2>
    <?php if(isset($mensaje)) echo "<div class='alert alert-info'>$mensaje</div>"; ?>

    <form method="POST">
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="bloqueo_dispensadores" id="bloqueo" <?php echo $config['bloqueo_dispensadores'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="bloqueo">Bloquear dispensadores</label>
        </div>

        <div class="mb-3">
            <label for="tiempo" class="form-label">Tiempo de alimentación (segundos)</label>
            <input type="number" class="form-control" id="tiempo" name="tiempo_alimentacion" value="<?php echo $config['tiempo_alimentacion']; ?>" min="1">
        </div>

        <div class="mb-3">
            <label for="consumo" class="form-label">Consumo máximo</label>
            <input type="number" class="form-control" id="consumo" name="consumo_maximo" value="<?php echo $config['consumo_maximo']; ?>" step="0.01" min="0">
        </div>

        <button type="submit" name="guardar" class="btn btn-primary">Guardar configuración</button>
    </form>
</div>
</body>
</html>