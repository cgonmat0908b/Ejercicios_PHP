<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la evaluación</title>

    <!-- Enlace de la hoja de estilo de bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-secondary">

    <?php
        $evaluaciones = array(
            "Inicial" => 0.1,
            "Primera" => 0.3,
            "Segunda" => 0.3,
            "Tercera" => 0.3
        );

        // Campo del formulario asociado a cada evaluación
        $camposNotas = array(
            "Inicial" => "notaInicial",
            "Primera" => "nota1",
            "Segunda" => "nota2",
            "Tercera" => "nota3"
        );

        $errores = [];
        $notaFinal = 0;
        $nombre = "";
        $mail = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // NOMBRE: se valida con una expresión regular (solo letras y espacios, de 2 a 50 caracteres)
            $nombre = trim($_POST["nombre"] ?? "");

            if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ]+( [a-zA-ZáéíóúÁÉÍÓÚüÜñÑ]+)*$/u", $nombre)
                || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 50) {
                $errores[] = "El nombre solo puede contener letras y espacios (entre 2 y 50 caracteres)";
            }

            // Se sanitiza el nombre para que no pueda contener etiquetas html
            $nombre = filter_var($nombre, FILTER_SANITIZE_SPECIAL_CHARS);

            // EMAIL: primero se sanitiza (elimina caracteres no permitidos) y luego se valida
            $mail = filter_var(trim($_POST["mail"] ?? ""), FILTER_SANITIZE_EMAIL);

            if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El email no es válido";
            }

            // NOTAS: tienen que ser enteros entre 1 y 10
            $notasUsuario = [];

            foreach ($camposNotas as $ev => $campo) {
                $nota = filter_input(INPUT_POST, $campo, FILTER_VALIDATE_INT,
                    ["options" => ["min_range" => 1, "max_range" => 10]]);

                if ($nota === false || $nota === null) {
                    $errores[] = "La nota de la evaluación $ev debe ser un número entero entre 1 y 10";
                } else {
                    $notasUsuario[$ev] = $nota;
                }
            }

            // Solo se calcula si todos los datos son correctos
            if (count($errores) == 0) {
                foreach ($evaluaciones as $ev => $rubrica) {
                    $notaFinal += $notasUsuario[$ev] * $rubrica;
                }
            }

        } else {
            $errores[] = "No se han recibido datos del formulario";
        }
    ?>

    <div class="container bg-secondary-subtle min-vh-100 text-center pt-5">

        <h2 class="text-primary mb-4">Resultado de la evaluación</h2>

        <div class="row justify-content-center">

            <div class="col-12 col-md-6">

                <?php if (count($errores) > 0) { ?>

                    <div class="alert alert-danger text-start shadow" role="alert">
                        <h4 class="alert-heading">Datos incorrectos</h4>
                        <ul class="mb-0">
                            <?php foreach ($errores as $error) { ?>
                                <li><?= $error ?></li>
                            <?php } ?>
                        </ul>
                    </div>

                <?php } else { ?>

                    <div class="card shadow-lg p-4">

                        <div class="card-body">

                            <h4 class="card-title"><?= $nombre ?></h4>
                            <p class="text-body-secondary mb-4"><?= htmlspecialchars($mail) ?></p>

                            <h5>Nota final</h5>
                            <h2 class="text-primary mb-4">
                                <?= number_format($notaFinal, 2) ?>
                            </h2>

                        </div>

                    </div>

                <?php } ?>

                <a href="index.php" class="btn btn-success mt-4">
                    Volver al formulario
                </a>

            </div>

        </div>

    </div>

</body>
</html>
