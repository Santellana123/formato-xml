<?php
// Indicar al navegador/cliente que la respuesta es un JSON
header("Content-Type: application/json; charset=UTF-8");
require_once("conexion.php");

$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

$productos = [];

while ($fila = $resultado->fetch_assoc()) {
    $productos[] = $fila;
}

// Convertir el arreglo de datos a formato JSON
echo json_encode($productos, JSON_UNESCAPED_UNICODE);

$conexion->close();
?>