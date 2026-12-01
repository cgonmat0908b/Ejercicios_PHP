<?php
// ============================================================
// RECEPTOR GENÉRICO: muestra todo lo que llega de cualquier formulario
// Útil para comprobar que los NAME de los campos están bien puestos.
// ============================================================

// OJO: según el method del formulario los datos llegan en $_POST o en $_GET
$datos = $_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : $_GET;

// Convierte cualquier valor (string o array de checkboxes) en texto seguro para mostrar
function mostrar(mixed $valor): string
{
    if (is_array($valor)) {
        // checkboxes (name="x[]") -> claves 0, 1, 2... ; name="x[clave]" -> claves de texto
        $partes = [];
        foreach ($valor as $clave => $v) {
            $partes[] = is_int($clave) ? htmlspecialchars($v) : htmlspecialchars($clave) . " => " . htmlspecialchars($v);
        }
        return "[" . implode(", ", $partes) . "]";
    }
    return htmlspecialchars($valor) === "" ? "<em class='text-body-secondary'>(vacío)</em>" : htmlspecialchars($valor);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-body-tertiary">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <h1 class="h4 text-primary mb-3">Datos recibidos por <?= $_SERVER["REQUEST_METHOD"] ?></h1>

                <?php if (count($datos) === 0): ?>
                    <div class="alert alert-warning">No ha llegado ningún dato.</div>
                <?php else: ?>
                    <table class="table table-striped bg-white">
                        <thead><tr><th>name</th><th>valor</th></tr></thead>
                        <tbody>
                            <?php foreach ($datos as $campo => $valor): ?>
                                <tr><td><code><?= htmlspecialchars($campo) ?></code></td><td><?= mostrar($valor) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="small text-body-secondary">OJO: los checkbox sin marcar y los campos sin atributo name NO aparecen.</p>
                <?php endif; ?>

                <button type="button" class="btn btn-outline-primary" onclick="history.back()">Volver</button>

            </div>
        </div>
    </main>
</body>

</html>
