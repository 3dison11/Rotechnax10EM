<?php
include("mailer.php");

$dest = "TU_CORREO_DE_PRUEBA@gmail.com";

$r = enviarCorreo($dest, "PRUEBA SMTP", "<h1>Hola, esto es una prueba</h1>");

var_dump($r);
?>t