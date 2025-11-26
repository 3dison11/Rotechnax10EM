<?php
$servidor = "localhost";
$usuario = "root";
$clave = "12345";
$baseDeDatos = "rotechnax10";
$puerto = 3309;

$conexion = new mysqli($servidor, $usuario, $clave, $baseDeDatos, $puerto);

if ($conexion->connect_error) {
    die("Error: no se pudo conectar a la base de datos.");
}
// Conexión establecida correctamente, sin mostrar mensaje
?>