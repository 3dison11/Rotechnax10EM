<?php
$servidor = "127.0.0.1";
$usuario = "root";
$contrasena = "12345"; // o la que tengas en phpMyAdmin
$base_datos = "rotechnax10";
$puerto = 3309; // 👈 agrega este puerto

$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos, $puerto);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
} else {
  
}
?>