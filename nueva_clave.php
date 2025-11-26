<?php
include("includes/conexion.php");

$correo = $_GET['correo'];

if (isset($_POST['cambiar'])) {
    $clave1 = $_POST['clave1'];
    $clave2 = $_POST['clave2'];

    if ($clave1 != $clave2) {
        echo "<script>alert('❌ Las contraseñas no coinciden');</script>";
    } else {
        $hash = password_hash($clave1, PASSWORD_DEFAULT);
        $conexion->query("UPDATE usuarios SET clave='$hash' WHERE correo='$correo'");
        echo "<script>alert('✔ Contraseña actualizada'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<title>Nueva contraseña</title>
<style>
body { font-family: Arial; background:#e6ffe9; display:flex; justify-content:center; padding-top:60px; }
.box { background:white; padding:25px; border-radius:10px; width:350px; text-align:center; box-shadow:0 0 10px #aaa; }
input, button { width:90%; padding:12px; margin-top:10px; border-radius:8px; border:1px solid #bbb; }
button { background:#2e7d32; color:white; font-weight:bold; cursor:pointer; }
button:hover { background:#256629; }
</style>
</head>
<body>

<div class="box">
    <h2>Nueva contraseña</h2>
    <form method="POST">
        <input type="password" name="clave1" placeholder="Nueva contraseña" required>
        <input type="password" name="clave2" placeholder="Confirmar contraseña" required>
        <button type="submit" name="cambiar">Cambiar contraseña</button>
    </form>
</div>

</body>
</html>