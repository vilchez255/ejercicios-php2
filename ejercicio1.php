<?php

echo "<h2>Array Indexado: Lista de Frutas</h2>";

$frutas = ["Manzana", "Pera", "Naranja", "Fresa", "Mango"];

echo "<ul>";
foreach ($frutas as $fruta) {
    echo "<li>" . $fruta . "</li>";
}
echo "</ul>";


echo "<h2>Array Asociativo: Producto Favorito</h2>";

$producto = [
    'nombre' => 'Mango',
    'precio' => 2.50,
    'stock' => 50
];

echo "<ul>";
echo "<li>Nombre: " . $producto['nombre'] . "</li>";
echo "<li>Precio: $" . number_format($producto['precio'], 2) . "</li>";
echo "<li>Stock: " . $producto['stock'] . " unidades</li>";
echo "</ul>";

?>