<?php

$catalogo = [
    [
        'nombre' => 'Laptop Gamer',
        'precio' => 1200.00,
        'stock' => 5
    ],
    [
        'nombre' => 'Mouse Inalámbrico',
        'precio' => 25.50,
        'stock' => 50
    ],
    [
        'nombre' => 'Teclado Mecánico',
        'precio' => 85.00,
        'stock' => 15
    ]
];

function agregar_producto(&$catalogo, $nombre, $precio, $stock) {
    $nuevo_producto = [
        'nombre' => $nombre,
        'precio' => $precio,
        'stock' => $stock
    ];
    $catalogo[] = $nuevo_producto;
    echo "✔ Producto '$nombre' agregado al catálogo.<br>";
}

function buscar_producto($catalogo, $nombre) {
    foreach ($catalogo as $producto) {
        if ($producto['nombre'] === $nombre) {
            echo "✔ Producto encontrado: '$nombre'.<br>";
            echo "   - Precio: $" . number_format($producto['precio'], 2) . "<br>";
            echo "   - Stock: " . $producto['stock'] . " unidades<br>";
            return $producto;
        }
    }
    echo "El producto '$nombre' no fue encontrado en el catálogo.<br>";
    return null;
}

function calcular_total_valor_stock($catalogo) {
    $valor_total = 0;
    foreach ($catalogo as $producto) {
        $valor_total += $producto['precio'] * $producto['stock'];
    }
    return $valor_total;
}

echo "<h1>Gestor de Catálogo de Productos</h1>";
echo "<h2>Catálogo Inicial</h2>";
echo "<pre>";
print_r($catalogo);
echo "</pre>";

echo "<h2>1. Agregar un nuevo producto</h2>";
agregar_producto($catalogo, 'Monitor 4K', 350.00, 10);
agregar_producto($catalogo, 'Auriculares Gaming', 60.00, 30);

echo "<h2>2. Buscar un producto</h2>";
buscar_producto($catalogo, 'Laptop Gamer');
echo "<br>";
buscar_producto($catalogo, 'Cable HDMI');

echo "<h2>3. Calcular valor total del inventario</h2>";
$valor_inventario = calcular_total_valor_stock($catalogo);
echo "El valor total de todos los productos en stock es: <strong>$" . number_format($valor_inventario, 2) . "</strong>.<br>";

echo "<h2>Catálogo Final</h2>";
echo "<pre>";
print_r($catalogo);
echo "</pre>";

?>