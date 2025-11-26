<?php
session_start();
include("includes/conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Obtener ID del usuario
$sqlUser = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$sqlUser->bind_param("s", $usuario);
$sqlUser->execute();
$userRow = $sqlUser->get_result()->fetch_assoc();
$id_usuario = $userRow['id'];

if (isset($_POST['actualizar'])) {
    $nombre = $_POST['nombre_completo'];
    $email = $_POST['email'];
    $descripcion = $_POST['descripcion'];
    $contrasena_actual = $_POST['contrasena_actual'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];

    // Manejar foto
    $ruta_foto = "";
    if (!empty($_FILES['foto_perfil']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES["foto_perfil"]["name"]);
        $rutaDestino = "img/" . $nombreArchivo;
        move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $rutaDestino);
        $ruta_foto = $rutaDestino;
    }

    // Actualizar perfil
    if (!empty($ruta_foto)) {
        $sql = $conexion->prepare("UPDATE perfil_usuarios SET nombre_completo=?, email=?, descripcion=?, foto_perfil=? WHERE id_usuario=?");
        $sql->bind_param("ssssi", $nombre, $email, $descripcion, $ruta_foto, $id_usuario);
    } else {
        $sql = $conexion->prepare("UPDATE perfil_usuarios SET nombre_completo=?, email=?, descripcion=? WHERE id_usuario=?");
        $sql->bind_param("sssi", $nombre, $email, $descripcion, $id_usuario);
    }
    $sql->execute();

    // Cambio de contraseña (en tabla usuarios)
    if (!empty($contrasena_actual) && !empty($nueva_contrasena) && $nueva_contrasena === $confirmar_contrasena) {
        $sqlCheck = $conexion->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
        $sqlCheck->bind_param("i", $id_usuario);
        $sqlCheck->execute();
        $res = $sqlCheck->get_result()->fetch_assoc();

        if (password_verify($contrasena_actual, $res['contrasena'])) {
            $hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
            $sqlPass = $conexion->prepare("UPDATE usuarios SET contrasena=? WHERE id=?");
            $sqlPass->bind_param("si", $hash, $id_usuario);
            $sqlPass->execute();
        } else {
            echo "<script>alert('La contraseña actual no es correcta.'); window.location='configuracion.php';</script>";
            exit();
        }
    }

    echo "<script>alert('Perfil actualizado correctamente.'); window.location='configuracion.php';</script>";
}
?>