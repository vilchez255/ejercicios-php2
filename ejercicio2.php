<?php


echo "<h1>Registro de Estudiantes y Notas</h1>";

$estudiantes = [
    [
        'nombre' => 'Ana Pérez',
        'notas' => [
            'Matemáticas' => 19,
            'Historia' => 15,
            'Ciencias' => 12
        ]
    ],
    [
        'nombre' => 'Luis García',
        'notas' => [
            'Matemáticas' => 13,
            'Historia' => 14,
            'Ciencias' => 20
        ]
    ],
    [
        'nombre' => 'Sofía Ramírez',
        'notas' => [
            'Matemáticas' => 15,
            'Historia' => 17,
            'Ciencias' => 18
        ]
    ]
];

foreach ($estudiantes as $estudiante) {
    echo "---";
    echo "<h3>Estudiante: " . $estudiante['nombre'] . "</h3>";
    echo "<p>Notas:</p>";
    echo "<ul>";

    foreach ($estudiante['notas'] as $materia => $calificacion) {
        echo "<li><strong>" . $materia . ":</strong> " . $calificacion . "</li>";
    }
    echo "</ul>";
}

?>