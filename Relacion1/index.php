<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relación 1 · Ejercicios iniciales</title>

    <!-- Enlace de la hoja de estilo de bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-md bg-primary" data-bs-theme="dark">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="../superIndex.html">
                <img src="../img/playamar.png" alt="IES Playamar" width="40" height="40" class="rounded-circle bg-white">
                Ejercicios PHP
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Mostrar menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../superIndex.html">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="./index.php">Relación 1</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Relacion2/index.html">Relación 2</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Relacion3/index.html">Relación 3</a></li>
                </ul>
            </div>

        </div>
    </nav>

    <main class="container py-5 flex-grow-1">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

                <!-- Cabecera -->
                <p class="text-primary fw-semibold mb-1">Relación I</p>
                <h1 class="display-6 fw-bold">Ejercicios iniciales</h1>
                <p class="lead text-body-secondary mb-4">
                    Sintaxis básica, tipos de datos, arrays, clases y estructuras de control.
                    Los ejemplos utilizan los valores definidos en su propio código.
                </p>

                <!-- Listado de ejercicios -->
                <div class="list-group shadow-sm">
                    <?php
                        // Archivo => descripción del ejercicio
                        $ejercicios = array(
                            '0Hola-mundo.php' => 'Primer programa',
                            '1hello-world.php' => 'Hello world, versión y fechas',
                            '2variables.php' => 'Tipos escalares y salida formateada',
                            '3superGlobales.php' => 'Variables superglobales y entorno del servidor',
                            '4arrays.php' => 'Arrays indexados',
                            '5arrayAsociativo.php' => 'Arrays asociativos y temperaturas',
                            '6claseFruta.php' => 'Clases, objetos, constructor, getter y setter',
                            '7calculoNota.php' => 'Media de notas y penalización por faltas',
                            '8arrayAsociativosParalelos.php' => 'Media ponderada con arrays paralelos',
                            '9triangulos.php' => 'Clasificación de triángulos',
                            '10ecuacionSegundo.php' => 'Ecuaciones de segundo grado',
                            '11ecuaciones2.php' => 'Ecuaciones y casos especiales',
                            '12notaATexto.php' => 'Calificaciones numéricas a texto',
                            '13factorial.php' => 'Factorial',
                            '14sumaNPrimeros.php' => 'Suma de los primeros números naturales',
                            '15esPrimo.php' => 'Comprobación de números primos',
                            '16lista-divisor.php' => 'Divisores destacados en un listado',
                            '17calculoDivisionNaturales.php' => 'División entera mediante restas',
                            '18maxComDivEuclides.php' => 'Máximo común divisor por Euclides',
                            '19decimalBinario.php' => 'Conversión decimal a binario',
                            '20binarioMejorado.php' => 'Conversión decimal a binario, octal y hexadecimal',
                        );

                        $num = 0;
                        foreach ($ejercicios as $archivo => $titulo) {
                            echo '<a href="' . htmlspecialchars($archivo) . '" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                                    <span class="badge text-bg-primary rounded-pill">' . $num . '</span>
                                    <span class="flex-grow-1">
                                        <span class="d-block fw-semibold">' . htmlspecialchars($titulo) . '</span>
                                        <small class="text-body-secondary">' . htmlspecialchars($archivo) . '</small>
                                    </span>
                                  </a>';
                            $num++;
                        }
                    ?>
                </div>

                <!-- Práctica adicional -->
                <h2 class="h5 mt-5 mb-3">Práctica adicional</h2>
                <div class="list-group shadow-sm">
                    <a href="../Adicional/19incorrectoBinarioDecimalE.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                        <span class="badge text-bg-secondary rounded-pill">+</span>
                        <span class="flex-grow-1">
                            <span class="d-block fw-semibold">Conversión de binario a decimal</span>
                            <small class="text-body-secondary">Adicional/19incorrectoBinarioDecimalE.php</small>
                        </span>
                    </a>
                </div>

            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white-50 py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>Desarrollo Web en Entorno Servidor · IES Playamar</span>
            <span>Cristian González Mateo · 2º DAW</span>
        </div>
    </footer>

    <!-- Enlace códigos JS de bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>
