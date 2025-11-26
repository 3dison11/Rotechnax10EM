<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/conexion.php');

if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $clave_encriptada = password_hash($clave, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, correo, usuario, clave)
            VALUES ('$nombre', '$correo', '$usuario', '$clave_encriptada')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('✅ Usuario registrado correctamente'); window.location='login.php';</script>";
    } else {
        echo "Error al registrar: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Rotecnax10</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0edd1f, #0bc61b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .registro-box {
            background-color: #fff;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0px 0px 25px rgba(0, 0, 0, 0.15);
            width: 500px;
            text-align: center;
        }
        .logo {
            width: 120px;
            margin-bottom: 15px;
            border-radius: 30px;
        }
        h1 {
            color: #2e7d32;
            margin-bottom: 5px;
            font-size: 22px;
        }
        h2 {
            color: #2e7d32;
            margin-bottom: 25px;
            font-size: 18px;
        }
        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #bbb;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            width: 95%;
            font-size: 15px;
            font-weight: bold;
            margin-top: 10px;
        }
        button:hover {
            background-color: #256629;
        }
        a {
            color: #2e7d32;
            text-decoration: none;
            font-size: 14px;
        }
        p {
            margin-top: 15px;
        }
    </style>

</head>
<body>

    <div class="registro-box">

        <!-- LOGO -->
        <img src="IMG/login1.jpeg" class="logo" alt="Logo Rotechnax10">

        <h1>Crear cuenta</h1>
        <h2>Regístrate para ingresar al sistema</h2>

        <!-- FORMULARIO -->
        <form method="POST" action="">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit" name="registrar">Registrar</button>
        </form>

        <p>¿Ya tienes cuenta?  
            <a href="login.php">Inicia sesión</a>
        </p>

    </div>

</body>
</html>