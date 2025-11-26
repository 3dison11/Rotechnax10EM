<?php
include("includes/conexion.php");

$correo = $_GET['correo'];

if (isset($_POST['verificar'])) {
    $codigo = $_POST['codigo'];

    $q = $conexion->query("SELECT * FROM recuperaciones 
                           WHERE correo='$correo' AND codigo='$codigo'
                           ORDER BY id DESC LIMIT 1");

    if ($q->num_rows == 0) {
        echo "<script>alert('❌ Código incorrecto');</script>";
    } else {
        $row = $q->fetch_assoc();

        if (strtotime($row['expiracion']) < time()) {
            echo "<script>alert('⛔ El código expiró');</script>";
        } else {
            echo "<script>window.location='nueva_clave.php?correo=$correo';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<title>Verificar código</title>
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
    <h2>Ingresa el código</h2>
    <form method="POST">
        <input type="number" name="codigo" placeholder="Código de 6 dígitos" required>
        <button type="submit" name="verificar">Verificar</button>
    </form>
</div>

</body>
</html>