<?php
$host = "sql103.infinityfree.com";
$usuario = "if0_40145952";
$clave = "B4eQ6N0GREV0";
$bd = "if0_40145952_dentalmarmajo";

$conexion = new mysqli($host, $usuario, $clave, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8");
// Establecer zona horaria local (Colombia)
date_default_timezone_set('America/Bogota');
$fecha = date('Y-m-d H:i:s');
