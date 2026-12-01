<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 1 · Tarea 2 · Operaciones con un número</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-6 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Operaciones con un número</h2>

        <!-- El formulario se envía a este mismo archivo.
             htmlspecialchars evita que se pueda meter código por la URL -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <!-- Número.
                 OJO: un input type="number" SIN step no admite decimales: si escribes 3.5,
                 el propio navegador avisa y no envía, antes incluso de que se ejecute el JavaScript -->
            <div class="mb-3">
                <label for="num" class="form-label">Número natural:</label>
                <input type="number" id="num" name="num" class="form-control">
            </div>

            <!-- Operación: los radio tienen el MISMO name, así solo se puede elegir uno -->
            <div class="mb-3">
                <p class="mb-1">Operación:</p>

                <input type="radio" id="primo" name="operacion" value="primo">
                <label for="primo">¿Es primo?</label><br>

                <input type="radio" id="divisores" name="operacion" value="divisores">
                <label for="divisores">Divisores</label><br>

                <input type="radio" id="factorial" name="operacion" value="factorial">
                <label for="factorial">Factorial (recursivo)</label>
            </div>

            <button type="submit" class="btn btn-success">Calcular</button>

        </form>

        <?php

            // La primera vez se entra por GET (sin datos); al pulsar el botón, por POST
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                if (isset($_POST["num"], $_POST["operacion"])) {

                    $num = $_POST["num"];
                    $operacion = $_POST["operacion"];

                    // Validación: entero mayor o igual que 1
                    if (filter_var($num, FILTER_VALIDATE_INT) === false || $num < 1) {
                        echo "<p class='text-danger mt-3'>El número debe ser un entero mayor que 0</p>";

                    } elseif ($operacion == "primo") {
                        if (esPrimo($num)) {
                            echo "<div class='alert alert-success mt-3'>$num es primo</div>";
                        } else {
                            echo "<div class='alert alert-warning mt-3'>$num no es primo</div>";
                        }

                    } elseif ($operacion == "divisores") {
                        echo "<div class='alert alert-info mt-3'>Divisores de $num: " . implode(" - ", divisores($num)) . "</div>";

                    } elseif ($operacion == "factorial") {
                        // A partir de 21! el número no cabe en un entero (overflow)
                        if ($num > 20) {
                            echo "<p class='text-danger mt-3'>El factorial solo se calcula hasta 20</p>";
                        } else {
                            echo "<div class='alert alert-info mt-3'>$num! = " . factorial($num) . "</div>";
                        }

                    } else {
                        echo "<p class='text-danger mt-3'>Operación no válida</p>";
                    }

                } else {
                    // Si no se marca ningún radio, $_POST["operacion"] NO existe
                    echo "<p class='text-danger mt-3'>Faltan datos: escribe un número y elige una operación</p>";
                }
            }

            // Devuelve true si el número es primo
            function esPrimo($num) {
                if ($num < 2) {
                    return false;           // el 1 no es primo
                }
                for ($i = 2; $i < $num; $i++) {
                    if ($num % $i == 0) {
                        return false;       // tiene un divisor: no es primo
                    }
                }
                return true;
            }

            // Devuelve un array con los divisores
            function divisores($num) {
                $lista = [];
                for ($i = 1; $i <= $num; $i++) {
                    if ($num % $i == 0) {
                        $lista[] = $i;
                    }
                }
                return $lista;
            }

            // Factorial RECURSIVO: la función se llama a sí misma
            function factorial($num) {
                if ($num <= 1) {
                    return 1;                          // caso base: para de llamarse
                }
                return $num * factorial($num - 1);   // caso recursivo
            }

        ?>

    </div>

</body>

</html>
