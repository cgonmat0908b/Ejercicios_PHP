<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 20 · Validación en servidor</title>

    <!-- Enlace de la hoja de estilo de bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-secondary">

    <div id="main" class="container text-center bg-secondary-subtle min-vh-100">

        <h2 class="text-primary mt-3 pt-4">Cálculo de la nota final</h2>

        <div class="row">

            <div class="col-md-3 col-sm-1 col-0">
                <!-- Espacio en blanco a la izquierda -->
            </div>

            <div class="col-md-6 col-sm-10 col-12">

                <!-- htmlspecialchars en el action para evitar código malicioso en la url -->
                <form class="m-auto mt-5 border rounded p-4 shadow-lg" action="<?php echo htmlspecialchars("calcularNota.php") ?>" method="post">

                    <div class="mb-3">
                        <label for="mail" class="form-label">Email:</label>
                        <input type="email" name="mail" id="mail" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="notaInicial" class="form-label">Nota evaluación inicial:</label>
                        <input type="number" min="1" max="10" required class="form-control" id="notaInicial" name="notaInicial">
                        <div id="notaInicialAyuda" class="form-text">Notas válidas del 1 al 10</div>
                    </div>

                    <div class="mb-3">
                        <label for="nota1" class="form-label">Nota primera evaluación:</label>
                        <input type="number" min="1" max="10" required class="form-control" id="nota1" name="nota1">
                        <div id="nota1Ayuda" class="form-text">Notas válidas del 1 al 10</div>
                    </div>

                    <div class="mb-3">
                        <label for="nota2" class="form-label">Nota segunda evaluación:</label>
                        <input type="number" min="1" max="10" required class="form-control" id="nota2" name="nota2">
                        <div id="nota2Ayuda" class="form-text">Notas válidas del 1 al 10</div>
                    </div>

                    <div class="mb-3">
                        <label for="nota3" class="form-label">Nota tercera evaluación:</label>
                        <input type="number" min="1" max="10" required class="form-control" id="nota3" name="nota3">
                        <div id="nota3Ayuda" class="form-text">Notas válidas del 1 al 10</div>
                    </div>

                    <button type="submit" class="btn btn-success">Calcular</button>

                </form>

            </div>

            <div class="col-md-3 col-sm-1 col-0">
                <!-- Espacio en blanco a la derecha -->
            </div>

        </div>

    </div>

</body>

</html>
