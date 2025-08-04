<?php

function validar_contraseña($contraseña) {
    if (strlen($contraseña) < 8) {
        echo "La contraseña debe tener al menos 8 caracteres.<br>";
        return false;
    }

    if (!preg_match('/[A-Z]/', $contraseña)) {
        echo "La contraseña debe contener al menos una letra mayúscula.<br>";
        return false;
    }

    if (!preg_match('/[0-9]/', $contraseña)) {
        echo "La contraseña debe contener al menos un número.<br>";
        return false;
    }

    return true;
}


echo "<h1>Validador de Contraseñas</h1>";

$pass1 = "MiContraseña123";
echo "<h3>Probando: '$pass1'</h3>";
if (validar_contraseña($pass1)) {
    echo "✔ La contraseña es válida.<br>";
}

echo "<hr>";

$pass2 = "pass1";
echo "<h3>Probando: '$pass2'</h3>";
if (validar_contraseña($pass2)) {
    echo "✔ La contraseña es válida.<br>";
} else {
    echo "Intenta de nuevo.<br>";
}

echo "<hr>";

$pass3 = "micontraseña123";
echo "<h3>Probando: '$pass3'</h3>";
if (validar_contraseña($pass3)) {
    echo "✔ La contraseña es válida.<br>";
} else {
    echo "Intenta de nuevo.<br>";
}

echo "<hr>";

$pass4 = "MiContraseña";
echo "<h3>Probando: '$pass4'</h3>";
if (validar_contraseña($pass4)) {
    echo "✔ La contraseña es válida.<br>";
} else {
    echo "Intenta de nuevo.<br>";
}

?>