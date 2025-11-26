<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST['producto_id']) || empty($_POST['tipo']) || empty($_POST['cantidad'])) {
        die("⚠ Error: Faltan datos del formulario.");
    }

    $producto_id = intval($_POST['producto_id']);
    $tipo = $_POST['tipo'];
    $cantidad = floatval($_POST['cantidad']);

    if ($cantidad <= 0) {
        die("⚠ Error: La cantidad debe ser mayor que cero.");
    }

    // Consultar cantidad actual del producto
    $sql = "SELECT cantidad, nombre FROM inventario WHERE id = $producto_id";
    $resultado = $conexion->query($sql);

    if (!$resultado || $resultado->num_rows == 0) {
        die("⚠ No se encontró el concentrado con ID $producto_id.");
    }

    $fila = $resultado->fetch_assoc();
    $cantidad_actual = $fila['cantidad'];
    $nombre_producto = $fila['nombre'];

    // Calcular nueva cantidad
    if ($tipo === 'entrada') {
        $nueva_cantidad = $cantidad_actual + $cantidad;
    } else {
        $nueva_cantidad = $cantidad_actual - $cantidad;
        if ($nueva_cantidad < 0) $nueva_cantidad = 0;
    }

    // Actualizar inventario
    $update_sql = "UPDATE inventario 
                   SET cantidad = $nueva_cantidad, fecha_actualizacion = CURDATE() 
                   WHERE id = $producto_id";
    if (!$conexion->query($update_sql)) {
        die("❌ Error al actualizar inventario: " . $conexion->error);
    }

    // Registrar movimiento
    $insert_sql = "INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, saldo_final)
                   VALUES ($producto_id, '$tipo', $cantidad, $nueva_cantidad)";
    if (!$conexion->query($insert_sql)) {
        die("❌ Error al registrar movimiento: " . $conexion->error);
    }

    echo "<script>
        alert('✅ Movimiento registrado correctamente para el producto: $nombre_producto');
        window.location='inventario.php';
    </script>";
} else {
    die("⚠ Acceso inválido.");
}
?>