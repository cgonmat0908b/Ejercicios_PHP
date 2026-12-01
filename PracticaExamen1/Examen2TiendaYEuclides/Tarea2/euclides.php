<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 2 · Tarea 2 · Euclides</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-6 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Algoritmos de Euclides</h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <!-- Número 1.
                 OJO: type="number" sin step -> el navegador ya no deja enviar decimales (su aviso sale antes que el alert) -->
            <div class="mb-3">
                <label for="num1" class="form-label">Número 1:</label>
                <input type="number" id="num1" name="num1" class="form-control">
            </div>

            <!-- Número 2 -->
            <div class="mb-3">
                <label for="num2" class="form-label">Número 2:</label>
                <input type="number" id="num2" name="num2" class="form-control">
            </div>

            <!-- Operaciones: checkbox (se pueden marcar los dos) -->
            <div class="mb-3">
                <input type="checkbox" id="mcd" name="mcd" value="si">
                <label for="mcd">Máximo común divisor (recursivo)</label><br>

                <input type="checkbox" id="division" name="division" value="si">
                <label for="division">División entera por restas (cociente y resto)</label>
            </div>

            <button type="submit" class="btn btn-success">Calcular</button>

        </form>

        <?php

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $num1 = $_POST["num1"] ?? "";      // ?? "": si no existe, vale ""
                $num2 = $_POST["num2"] ?? "";

                // Un checkbox sin marcar NO se envía: con isset sabemos si está marcado
                $quiereMcd = isset($_POST["mcd"]);
                $quiereDivision = isset($_POST["division"]);

                if (filter_var($num1, FILTER_VALIDATE_INT) === false || $num1 < 1 ||
                    filter_var($num2, FILTER_VALIDATE_INT) === false || $num2 < 1) {
                    echo "<p class='text-danger mt-3'>Los dos números deben ser enteros mayores que 0</p>";

                } elseif (!$quiereMcd && !$quiereDivision) {
                    echo "<p class='text-danger mt-3'>Marca al menos una operación</p>";

                } else {

                    if ($quiereMcd) {
                        echo "<div class='alert alert-info mt-3'>MCD($num1, $num2) = " . mcd($num1, $num2) . "</div>";
                    }

                    if ($quiereDivision) {
                        $resultado = division($num1, $num2);
                        // $resultado es un array asociativo: ["cociente" => ..., "resto" => ...]
                        echo "<div class='alert alert-warning mt-3'>$num1 entre $num2: cociente " . $resultado["cociente"] . " y resto " . $resultado["resto"] . "</div>";
                    }
                }
            }

            // MCD por el algoritmo de Euclides (restas), RECURSIVO
            function mcd($a, $b) {
                if ($a == $b) {
                    return $a;                    // caso base
                }
                if ($a > $b) {
                    return mcd($a - $b, $b);      // se resta el pequeño al grande
                }
                return mcd($a, $b - $a);
            }

            // División entera restando el divisor hasta que no se pueda más
            function division($dividendo, $divisor) {
                $cociente = 0;
                while ($dividendo >= $divisor) {
                    $dividendo -= $divisor;
                    $cociente++;
                }
                // Lo que queda en $dividendo es el resto
                return ["cociente" => $cociente, "resto" => $dividendo];
            }

        ?>

    </div>

</body>

</html>
