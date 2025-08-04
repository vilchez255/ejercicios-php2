<?php

echo "<h1>Gestor de Tareas</h1>";

$tareas = [
    [
        'tarea' => 'Comprar leche',
        'completada' => false,
        'prioridad' => 'alta'
    ],
    [
        'tarea' => 'Llamar al dentista',
        'completada' => true,
        'prioridad' => 'alta'
    ],
    [
        'tarea' => 'Aprender PHP',
        'completada' => false,
        'prioridad' => 'media'
    ],
    [
        'tarea' => 'Leer un libro',
        'completada' => false,
        'prioridad' => 'baja'
    ]
];

echo "<h2>Todas las Tareas</h2>";
echo "<ul>";
foreach ($tareas as $tarea) {

    $estado = $tarea['completada'] ? 'Sí' : 'No';
    echo "<li><strong>Tarea:</strong> " . $tarea['tarea'] . " | <strong>Completada:</strong> " . $estado . " | <strong>Prioridad:</strong> " . $tarea['prioridad'] . "</li>";
}
echo "</ul>";

$tareas[2]['completada'] = true;

echo "<h3>Tarea 'Aprender PHP' marcada como completada.</h3>";

echo "<h2>Tareas Pendientes</h2>";
echo "<ul>";
foreach ($tareas as $tarea) {

    if (!$tarea['completada']) {
        echo "<li><strong>Tarea:</strong> " . $tarea['tarea'] . " | <strong>Prioridad:</strong> " . $tarea['prioridad'] . "</li>";
    }
}
echo "</ul>";

?>