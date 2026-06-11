<?php
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "tienda";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// Forzar codificación UTF-8 para evitar problemas con acentos
$conexion->set_charset("utf8");
?>