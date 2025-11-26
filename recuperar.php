<?php
include("includes/conexion.php");
include("mailer.php");

if (isset($_POST['enviar'])) {
    $correo = $_POST['correo'];

    // Verificar si existe
    $consulta = $conexion->query("SELECT * FROM usuarios WHERE correo='$correo'");
    if ($consulta->num_rows == 0) {
        echo "<script>alert('❌ Ese correo no está registrado');</script>";
    } else {
        // Generar código de 6 dígitos
        $codigo = rand(100000, 999999);
        $expira = date("Y-m-d H:i:s", time() + 300); // 5 minutos

        // Guardar el código
        $conexion->query("INSERT INTO recuperaciones (correo, codigo, expiracion)
                          VALUES ('$correo', '$codigo', '$expira')");

        // Enviar correo
        enviarCorreo(
            $correo,
            "Código de recuperación - Rotechnax10",
            "<h3>Tu código de recuperación es:</h3>
             <h2>$codigo</h2>
             <p>Este código expira en 5 minutos.</p>"
        );

        echo "<script>alert('📧 Código enviado a tu correo'); window.location='verificar_codigo.php?correo=$correo';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<title>Recuperar contraseña</title>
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
    <h2>Recuperar contraseña</h2>
    <form method="POST">
        <input type="email" name="correo" placeholder="Ingresa tu correo" required>
        <button type="submit" name="enviar">Enviar código</button>
    </form>
</div>

</body>
</html>