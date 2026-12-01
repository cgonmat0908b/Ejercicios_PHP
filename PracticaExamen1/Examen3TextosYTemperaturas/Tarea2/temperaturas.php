<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 3 · Tarea 2 · Temperaturas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-8 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Temperaturas de la semana</h2>

        <?php

            // Array asociativo: día => temperatura máxima
            $temperaturas = [
                "Lunes" => 21.5,
                "Martes" => 24.0,
                "Miércoles" => 27.3,
                "Jueves" => 29.8,
                "Viernes" => 26.1,
                "Sábado" => 23.4,
                "Domingo" => 19.9
            ];

            // 1) Todas las temperaturas con foreach clave => valor
            echo "<h4>Temperaturas</h4>";
            foreach ($temperaturas as $dia => $grados) {
                echo "$dia: $grados ºC<br>";
            }

            // 2) Función ANÓNIMA guardada en una variable (lleva ; al final)
            $aFahrenheit = function ($celsius) {
                return $celsius * 9 / 5 + 32;
            };

            // array_map aplica la función a cada valor y devuelve un array nuevo (con los mismos días)
            $fahrenheit = array_map($aFahrenheit, $temperaturas);

            echo "<h4 class='mt-3'>En Fahrenheit (array_map)</h4>";
            foreach ($fahrenheit as $dia => $grados) {
                echo "$dia: " . round($grados, 1) . " ºF<br>";
            }

            // 3) Función FLECHA con array_filter: se queda con los días de más de 25 ºC
            // fn($t) => $t > 25   es lo mismo que   function ($t) { return $t > 25; }
            $calurosos = array_filter($temperaturas, fn($t) => $t > 25);

            // array_keys devuelve solo las claves (los días)
            echo "<div class='alert alert-warning mt-3'>Días de más de 25 ºC: " . implode(", ", array_keys($calurosos)) . "</div>";

            // 4) Día más caluroso: max da el valor; array_search busca ese valor y devuelve su CLAVE
            $maxima = max($temperaturas);
            $diaMax = array_search($maxima, $temperaturas);
            echo "<div class='alert alert-danger'>Día más caluroso: $diaMax con $maxima ºC</div>";

            // 5) Media: suma de todos los valores entre cuántos hay
            $media = array_sum($temperaturas) / count($temperaturas);
            echo "<div class='alert alert-info'>Temperatura media: " . round($media, 2) . " ºC</div>";

            // 6) Ordenar de más calor a menos.
            // OJO: arsort ordena por valor y CONSERVA los días; rsort perdería los días (quedarían 0, 1, 2...)
            $ordenadas = $temperaturas;      // copia, para no cambiar el original
            arsort($ordenadas);
            echo "<div class='alert alert-primary'>De más a menos calor: " . implode(", ", array_keys($ordenadas)) . "</div>";

            // 7) array_walk modifica el array ORIGINAL: por eso el parámetro lleva & (por referencia)
            $conGrados = $temperaturas;
            array_walk($conGrados, function (&$valor) {
                $valor = $valor . " ºC";
            });
            echo "<div class='alert alert-secondary'>Con array_walk: " . implode(" | ", $conGrados) . "</div>";

        ?>

    </div>

</body>

</html>
