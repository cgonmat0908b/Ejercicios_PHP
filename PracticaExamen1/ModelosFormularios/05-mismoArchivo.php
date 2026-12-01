<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modelo 5 · Formulario y proceso en el mismo archivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- MODELO 5: el formulario se envía a SÍ MISMO y el resultado sale debajo -->
<body class="bg-secondary-subtle">

    <div class="container col-md-5 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Nota de un alumno</h2>

        <!-- action con PHP_SELF -> se envía a este mismo archivo
             htmlspecialchars -> evita que se pueda meter código por la URL -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">


            <!-- ===== CAMPO: Nombre =====
                 PHP: $_POST["nombre"] -->
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="form-control">
            </div>


            <!-- ===== CAMPO: Nota =====
                 step="0.01" -> admite 2 decimales
                 PHP: $_POST["nota"] -->
            <div class="mb-3">
                <label for="nota" class="form-label">Nota:</label>
                <input type="number" step="0.01" id="nota" name="nota" class="form-control">
            </div>


            <!-- ===== BOTÓN ===== -->
            <button type="submit" class="btn btn-success">Comprobar</button>


        </form>

        <?php

            // La primera vez que se abre la página es GET (no hay datos); al pulsar el botón es POST
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                if (isset($_POST["nombre"], $_POST["nota"])) {

                    $nombre = htmlspecialchars(trim($_POST["nombre"]));
                    $nota = $_POST["nota"];

                    if ($nombre == "") {
                        echo "<div class='alert alert-danger mt-3'>El nombre es obligatorio</div>";
                    } elseif (!is_numeric($nota) || $nota < 0 || $nota > 10) {
                        echo "<div class='alert alert-danger mt-3'>La nota debe ser un número entre 0 y 10</div>";
                    } elseif ($nota >= 5) {
                        echo "<div class='alert alert-success mt-3'>$nombre ha aprobado con un $nota</div>";
                    } else {
                        echo "<div class='alert alert-warning mt-3'>$nombre ha suspendido con un $nota</div>";
                    }
                }
            }

        ?>

    </div>

</body>

</html>
