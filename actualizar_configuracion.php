<?php
include("includes/conexion.php");

$nombre = $_POST['nombre_sistema'];
$correo = $_POST['correo_contacto'];
$version = $_POST['version'];
$tema = $_POST['tema'];
$idioma = $_POST['idioma'];
$mantenimiento = isset($_POST['modo_mantenimiento']) ? 1 : 0;

$conn->query("
UPDATE configuracion_sistema SET 
nombre_sistema='$nombre',
correo_contacto='$correo',
version='$version',
tema='$tema',
idioma='$idioma',
modo_mantenimiento='$mantenimiento',
fecha_actualizacion=NOW()
");

header("Location: configuracion.php");
?>


             