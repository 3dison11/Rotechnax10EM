<?php
include('includes/conexion.php');

// Verificar si llega el ID
if (!isset($_GET['id'])) {
    die("ID de consumo no especificado.");
}

$id = $_GET['id'];

// Obtener los datos actuales del registro
$sql = "SELECT * FROM consumo WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Registro no encontrado.");
}

$consumo = $result->fetch_assoc();

// Actualizar registro al enviar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal = $_POST['animal'];
    $dispensador = $_POST['dispensador'];
    $cantidad = $_POST['cantidad'];
    $fecha = $_POST['fecha'];

    $update = "UPDATE consumo 
               SET animal='$animal', dispensador='$dispensador', cantidad='$cantidad', fecha='$fecha' 
               WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        echo "<script>alert('Registro actualizado correctamente'); window.location='consumo.php';</script>";
        exit;
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Consumo - Rotecnax10</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<h2>Editar Registro de Consumo</h2>

<form method="POST" action="">
    <label>Animal:</label><br>
    <input type="text" name="animal" value="<?php echo $consumo['animal']; ?>" required><br><br>

    <label>Dispensador:</label><br>
    <input type="text" name="dispensador" value="<?php echo $consumo['dispensador']; ?>" required><br><br>

    <label>Cantidad (kg):</label><br>
    <input type="number" step="0.01" name="cantidad" value="<?php echo $consumo['cantidad']; ?>" required><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha" value="<?php echo $consumo['fecha']; ?>" required><br><br>

    <button type="submit">Actualizar</button>
    <a href="consumo.php">Cancelar</a>
</form>

</body>
</html>