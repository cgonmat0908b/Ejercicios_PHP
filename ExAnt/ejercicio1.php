<?php
require_once 'librería_examen.php';

// Escapa la salida para evitar XSS
function limpiar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Distancia Hamming</title>
</head>
<body>
<form action="<?= limpiar($_SERVER['PHP_SELF']) ?>" method="post">
    <h3>Introduce dos cadenas y te calculo la distancia Hamming entre ellas</h3>
    <div>
        <label for="cadena1">Cadena 1:</label>
        <input type="text" id="cadena1" name="cadena1" required>
    </div>
    <div>
        <label for="cadena2">Cadena 2:</label>
        <input type="text" id="cadena2" name="cadena2" required>
    </div>
    <div>
        <button type="submit">Enviar</button>
    </div>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cadena1 = $_POST['cadena1'] ?? '';
    $cadena2 = $_POST['cadena2'] ?? '';

    if (!is_string($cadena1) || !is_string($cadena2)) {
        echo '<p>Error: datos no válidos.</p>';
    } else {
        // Se calcula con el texto original y se escapa solo al mostrarlo
        $insensible = distanciaHamming($cadena1, $cadena2, false);
        $sensible = distanciaHamming($cadena1, $cadena2);

        echo '<p>Cadenas: "' . limpiar($cadena1) . '" y "' . limpiar($cadena2) . '"</p>';

        if ($insensible === -1 || $sensible === -1) {
            echo '<p>Error: las cadenas deben tener la misma longitud.</p>';
        } else {
            echo "<p>Distancia sin distinguir mayúsculas: $insensible</p>";
            echo "<p>Distancia distinguiendo mayúsculas: $sensible</p>";
        }
    }
}
?>
</body>
</html>
