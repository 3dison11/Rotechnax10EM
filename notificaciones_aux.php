<?php
include("includes/conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];

    // Agregar notificación
    if ($accion === 'agregar') {
        $titulo = $_POST['titulo'];
        $mensaje = $_POST['mensaje'];

        $sql = "INSERT INTO notificaciones (usuario, titulo, mensaje) 
                VALUES ('$usuario', '$titulo', '$mensaje')";
        if ($conn->query($sql)) {
            echo "✅ Notificación enviada correctamente.";
        } else {
            echo "❌ Error al guardar: " . $conn->error;
        }
    }

    // Marcar como leída
    if ($accion === 'marcar_leida') {
        $id = $_POST['id'];
        $sql = "UPDATE notificaciones SET leida = 1 WHERE id = $id AND usuario = '$usuario'";
        $conn->query($sql);
        header("Location: notificaciones.php");
        exit();
    }
}

// Consultar notificaciones no leídas (opcional para mostrar número en el menú)
if (isset($_GET['accion']) && $_GET['accion'] === 'no_leidas') {
    $sql = "SELECT COUNT(*) AS total FROM notificaciones WHERE usuario = '$usuario' AND leida = 0";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();
    echo $data['total'];
}

$conn->close();
?>