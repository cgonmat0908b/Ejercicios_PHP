<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen 2 · Tarea 1 · Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary-subtle">

    <div class="container col-md-6 bg-white p-4 mt-5 rounded shadow">

        <h2 class="text-primary">Ticket del pedido</h2>

        <?php

            // Arrays asociativos: producto => precio  y  envío => precio
            $precios = [
                "Camiseta" => 12.50,
                "Sudadera" => 29.90,
                "Gorra" => 9.95,
                "Taza" => 6.00
            ];

            $envios = [
                "normal" => 4.95,
                "urgente" => 9.95,
                "tienda" => 0
            ];

            // OJO: si no se marca ningún checkbox, $_POST["productos"] NO existe.
            // Por eso isset también sirve para comprobar que se ha elegido algo.
            if (isset($_POST["cliente"], $_POST["productos"], $_POST["envio"])) {

                $cliente = htmlspecialchars(trim($_POST["cliente"]));
                $productos = $_POST["productos"];       // es un array, por ejemplo ["Camiseta", "Taza"]
                $envio = $_POST["envio"];

                // ---- Validación en el servidor ----
                $valido = true;

                if ($cliente == "") {
                    echo "<p class='text-danger'>Falta el nombre del cliente</p>";
                    $valido = false;
                }

                // isset($envios[$envio]): comprueba que esa clave exista en el array asociativo
                if (!isset($envios[$envio])) {
                    echo "<p class='text-danger'>Forma de envío no válida</p>";
                    $valido = false;
                }

                foreach ($productos as $producto) {
                    if (!isset($precios[$producto])) {
                        echo "<p class='text-danger'>El producto " . htmlspecialchars($producto) . " no existe</p>";
                        $valido = false;
                    }
                }

                // ---- Ticket ----
                if ($valido) {

                    echo "<p><b>Cliente:</b> $cliente</p>";

                    $subtotal = 0;
                    foreach ($productos as $producto) {
                        $precio = $precios[$producto];          // se busca el precio por su clave
                        $subtotal += $precio;
                        echo "<p>$producto: " . number_format($precio, 2) . " €</p>";
                    }

                    echo "<p><b>Subtotal:</b> " . number_format($subtotal, 2) . " €</p>";

                    // 10% de descuento si el subtotal pasa de 40 €
                    $descuento = 0;
                    if ($subtotal > 40) {
                        $descuento = $subtotal * 0.10;
                        echo "<p class='text-success'>Descuento 10%: -" . number_format($descuento, 2) . " €</p>";
                    }

                    // IVA del 21% sobre (subtotal - descuento)
                    $iva = ($subtotal - $descuento) * 0.21;
                    echo "<p>IVA 21%: " . number_format($iva, 2) . " €</p>";

                    $gastosEnvio = $envios[$envio];
                    echo "<p>Envío ($envio): " . number_format($gastosEnvio, 2) . " €</p>";

                    $total = $subtotal - $descuento + $iva + $gastosEnvio;
                    echo "<div class='alert alert-info'><b>TOTAL: " . number_format($total, 2) . " €</b></div>";
                }

            } else {
                echo "<p class='text-danger'>Faltan datos: nombre, al menos un producto y la forma de envío</p>";
            }

        ?>

        <a href="index.html" class="btn btn-success">Volver</a>

    </div>

</body>

</html>
