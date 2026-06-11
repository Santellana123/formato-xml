<?php
header("Content-Type: text/xml; charset=UTF-8");
require_once("conexion.php");

$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

// Crear el documento XML
$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

// Nodo raíz
$raiz = $xml->createElement("inventario");
$xml->appendChild($raiz);

// Recorrer los productos de la BD
while ($fila = $resultado->fetch_assoc()) {
    $producto = $xml->createElement("producto");
    
    // Crear elementos hijos con sus respectivos valores
    $producto->appendChild($xml->createElement("id", $fila['id']));
    $producto->appendChild($xml->createElement("nombre", $fila['nombre']));
    $producto->appendChild($xml->createElement("precio", $fila['precio']));
    $producto->appendChild($xml->createElement("categoria", $fila['categoria']));
    
    // Añadir el producto a la raíz
    $raiz->appendChild($producto);
}

// Mostrar el XML en el navegador
echo $xml->saveXML();

$conexion->close();
?>