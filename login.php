<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/conexion.php');

if (isset($_POST['ingresar'])) {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        if (password_verify($clave, $fila['clave'])) {
            $_SESSION['usuario'] = $fila['usuario'];

            echo "<script>window.location='dashboard.php';</script>";
        } else {
            echo "<script>alert('❌ Contraseña incorrecta');</script>";
        }
    } else {
        echo "<script>alert('❌ Usuario no encontrado');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Rotecnax10</title>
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
        .login-box {
            background-color: #fff;
            padding: 35px;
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

   <div class="login-box">

        <!-- ⭐ LOGO -->
        <img src="IMG/login1.jpeg" class="logo" alt="Logo Rotechnax10">

        <!-- ⭐ MENSAJE DE BIENVENIDA -->
        <h1>Bienvenido</h1>
        <h2>A la página web de Rotechnax10</h2>

        <!-- FORMULARIO -->
        <form method="POST" action="">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit" name="ingresar">Ingresar</button>
        </form>

        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>

        <!-- ⭐ OPCIÓN DE RECUPERACIÓN DE CONTRASEÑA -->
        <p><a href="recuperar.php" style="font-weight:bold;">¿Olvidaste tu contraseña?</a></p>

    </div>

</body>
</html>




