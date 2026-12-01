<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 3 · Tarea 1 · Análisis de texto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-7 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Análisis de un texto</h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <!-- Texto: el textarea NO tiene value, el contenido va entre las etiquetas -->
            <div class="mb-3">
                <label for="texto" class="form-label">Texto (solo letras sin tildes y espacios):</label>
                <textarea id="texto" name="texto" rows="3" class="form-control"></textarea>
            </div>

            <!-- Formato: radio con el mismo name -->
            <div class="mb-3">
                <p class="mb-1">Mostrar el texto en:</p>

                <input type="radio" id="mayusculas" name="formato" value="mayusculas">
                <label for="mayusculas">Mayúsculas</label>

                <input type="radio" id="minusculas" name="formato" value="minusculas" class="ms-3">
                <label for="minusculas">Minúsculas</label>
            </div>

            <button type="submit" class="btn btn-success">Analizar</button>

        </form>

        <?php

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                if (isset($_POST["texto"], $_POST["formato"])) {

                    $texto = trim($_POST["texto"]);
                    $formato = $_POST["formato"];

                    // Solo letras sin tildes (a-z, A-Z) y espacios.
                    // OJO: strlen, strtolower y strtoupper no funcionan bien con tildes ni con la ñ,
                    // por eso el enunciado pide el texto sin ellas
                    if (!preg_match("/^[a-zA-Z ]+$/", $texto)) {
                        echo "<p class='text-danger mt-3'>El texto solo puede tener letras sin tildes y espacios</p>";

                    } elseif ($formato != "mayusculas" && $formato != "minusculas") {
                        echo "<p class='text-danger mt-3'>Formato no válido</p>";

                    } else {

                        echo "<div class='mt-4'>";
                        echo "<p><b>Texto:</b> $texto</p>";

                        // 1) Mayúsculas o minúsculas
                        if ($formato == "mayusculas") {
                            echo "<p><b>En mayúsculas:</b> " . strtoupper($texto) . "</p>";
                        } else {
                            echo "<p><b>En minúsculas:</b> " . strtolower($texto) . "</p>";
                        }

                        // 2) Palabras con explode (separa por cada espacio)
                        $palabras = explode(" ", $texto);

                        // OJO: si hay dos espacios seguidos, explode crea una "palabra" vacía "".
                        // Por eso se cuentan solo las que no están vacías
                        $numPalabras = 0;
                        $masLarga = "";
                        foreach ($palabras as $palabra) {
                            if ($palabra != "") {
                                $numPalabras++;
                            }
                            // 3) Palabra más larga
                            if (strlen($palabra) > strlen($masLarga)) {
                                $masLarga = $palabra;
                            }
                        }
                        echo "<p><b>Número de palabras:</b> $numPalabras</p>";
                        echo "<p><b>Palabra más larga:</b> $masLarga</p>";

                        // 4) Palíndromo (se lee igual al revés, sin contar espacios ni mayúsculas)
                        if (esPalindromo($texto)) {
                            echo "<div class='alert alert-success'>Es palíndromo</div>";
                        } else {
                            echo "<div class='alert alert-warning'>No es palíndromo</div>";
                        }

                        // 5) Vocales en un array asociativo: vocal => veces
                        echo "<p><b>Vocales:</b></p><ul>";
                        foreach (contarVocales($texto) as $vocal => $veces) {
                            echo "<li>$vocal: $veces</li>";
                        }
                        echo "</ul>";

                        echo "</div>";
                    }

                } else {
                    echo "<p class='text-danger mt-3'>Escribe un texto y elige un formato</p>";
                }
            }

            function esPalindromo($texto) {
                // Quitar espacios: se separa por espacios y se vuelve a unir sin nada en medio
                $limpio = strtolower(implode("", explode(" ", $texto)));

                // Darle la vuelta recorriendo desde la última letra hasta la primera
                $alReves = "";
                for ($i = strlen($limpio) - 1; $i >= 0; $i--) {
                    $alReves .= $limpio[$i];      // $limpio[$i] es la letra de la posición $i
                }

                return $limpio == $alReves;
            }

            function contarVocales($texto) {
                $vocales = ["a" => 0, "e" => 0, "i" => 0, "o" => 0, "u" => 0];
                $texto = strtolower($texto);

                // Se recorre el texto letra a letra
                for ($i = 0; $i < strlen($texto); $i++) {
                    $letra = $texto[$i];
                    // isset($vocales[$letra]): ¿existe esa clave en el array? (solo si es vocal)
                    if (isset($vocales[$letra])) {
                        $vocales[$letra]++;
                    }
                }
                return $vocales;
            }

        ?>

    </div>

</body>

</html>
