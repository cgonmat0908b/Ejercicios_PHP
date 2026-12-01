<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 1 · Tarea 1 · Resultado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-6 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Resultado</h2>

        <?php

            // Array asociativo: evaluación => peso que tiene en la nota final
            $ponderaciones = [
                "Primera" => 0.3,
                "Segunda" => 0.3,
                "Tercera" => 0.4
            ];

            if (isset($_POST["nombre"], $_POST["email"], $_POST["nota1"], $_POST["nota2"], $_POST["nota3"], $_POST["faltas"])) {

                // htmlspecialchars: para mostrar lo que escribe el usuario sin peligro
                $nombre = htmlspecialchars(trim($_POST["nombre"]));
                $email = trim($_POST["email"]);
                $faltas = $_POST["faltas"];

                // Las notas en otro array asociativo con LAS MISMAS CLAVES que $ponderaciones
                $notas = [
                    "Primera" => $_POST["nota1"],
                    "Segunda" => $_POST["nota2"],
                    "Tercera" => $_POST["nota3"]
                ];

                // ---- Validación en el servidor (el JS se puede saltar) ----
                $valido = true;

                if ($nombre == "") {
                    echo "<p class='text-danger'>El nombre es obligatorio</p>";
                    $valido = false;
                }

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    echo "<p class='text-danger'>El email no es válido</p>";
                    $valido = false;
                }

                foreach ($notas as $evaluacion => $nota) {
                    // is_numeric: true si el texto es un número ("7.5" sí, "abc" y "" no)
                    if (!is_numeric($nota) || $nota < 0 || $nota > 10) {
                        echo "<p class='text-danger'>La nota de la $evaluacion evaluación no es válida</p>";
                        $valido = false;
                    }
                }

                // OJO: un 0 es válido, por eso se compara con === false y no con !filter_var(...)
                if (filter_var($faltas, FILTER_VALIDATE_INT) === false || $faltas < 0) {
                    echo "<p class='text-danger'>Las faltas no son válidas</p>";
                    $valido = false;
                }

                // ---- Cálculo ----
                if ($valido) {

                    echo "<p><b>Alumno:</b> $nombre ($email)</p>";

                    $notaFinal = 0;

                    // Se recorre un array y se accede por clave al otro
                    foreach ($ponderaciones as $evaluacion => $peso) {
                        $parte = $notas[$evaluacion] * $peso;
                        $notaFinal += $parte;
                        echo "<p>$evaluacion evaluación: " . $notas[$evaluacion] . " x $peso = $parte</p>";
                    }

                    // 0.25 menos por cada falta
                    $notaFinal -= $faltas * 0.25;
                    echo "<p>Penalización por $faltas faltas: -" . ($faltas * 0.25) . "</p>";

                    // La nota no puede ser negativa
                    if ($notaFinal < 0) {
                        $notaFinal = 0;
                    }

                    echo "<div class='alert alert-info'>Nota final: <b>" . round($notaFinal, 2) . "</b> - " . calificacion($notaFinal) . "</div>";
                }

            } else {
                echo "<p class='text-danger'>No se han recibido los datos del formulario</p>";
            }

            // Devuelve la calificación en texto
            function calificacion($nota) {
                if ($nota < 5) {
                    return "Insuficiente";
                } elseif ($nota < 6) {
                    return "Suficiente";
                } elseif ($nota < 7) {
                    return "Bien";
                } elseif ($nota < 9) {
                    return "Notable";
                } else {
                    return "Sobresaliente";
                }
            }

        ?>

        <a href="index.html" class="btn btn-success">Volver</a>

    </div>

</body>

</html>
