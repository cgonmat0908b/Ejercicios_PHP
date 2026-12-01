<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 19 · Generador de menús con imagen</title>

    <!-- Enlace de la hoja de estilo de bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-secondary-subtle">

    <?php

        // Carta de platos
        $menu = ['entrante' => array('Ensalada César','Hummus','Boquerones al natural'),
                 'primero' => array('Gazpachuelo','Salmorejo','Ajo Blanco'),
                 'segundo' => array('Fritura Malagueña','Conejo al ajillo','Pisto con huevo'),
                 'postre' => array('Helado 3 sabores','Flan','Tarta de Queso')];

        // Imágenes de los primeros platos (subcarpeta img)
        $imagenes = ['Gazpachuelo' => 'img/gazpachuelo.svg',
                     'Salmorejo' => 'img/salmorejo.svg',
                     'Ajo Blanco' => 'img/ajoblanco.svg'];

        // Elige un plato haciendo que la tercera opción sea dos veces más probable:
        // posiciones posibles 0, 1, 2 y 2 -> la 2 tiene el doble de opciones de salir
        function elegirPlato(array $platos) : string{
            $posiciones = [0, 1, 2, 2];

            return $platos[$posiciones[array_rand($posiciones)]];
        }

        // Genera un menú con un plato de cada tipo
        function generarMenu(array $carta) : array{
            $sugerencia = [];

            foreach($carta as $tipo => $platos){
                $sugerencia[$tipo] = elegirPlato($platos);
            }

            return $sugerencia;
        }

        $menus = [];
        $error = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["numMenus"])){
                $n = (int) $_POST["numMenus"];

                if($n >= 1 && $n <= 12){
                    for($i = 0; $i < $n; $i++){
                        $menus[] = generarMenu($menu);
                    }
                }else{
                    $error = "El número de menús debe estar entre 1 y 12";
                }
            }
        }

    ?>

    <main class="container min-vh-100 py-5">

        <h1 class="h2 text-primary text-center mb-4">Generador de menús sugerencia</h1>

        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">

                <form class="border rounded bg-white p-4 shadow" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

                    <label for="numMenus" class="form-label">¿Cuántos menús quieres generar?</label>
                    <input type="number" class="form-control mb-3" id="numMenus" name="numMenus" min="1" max="12" required>

                    <button type="submit" class="btn btn-success w-100">Generar menús</button>

                </form>

            </div>
        </div>

        <?php if($error != ""){ ?>
            <div class="alert alert-danger text-center mt-4" role="alert"><?= $error ?></div>
        <?php } ?>

        <div class="row mt-4">

            <?php foreach($menus as $num => $sugerencia){ ?>

                <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-4">

                    <div class="card h-100 shadow-sm">

                        <img src="<?= $imagenes[$sugerencia['primero']] ?>" class="card-img-top" alt="<?= $sugerencia['primero'] ?>">

                        <div class="card-header bg-primary text-white">
                            Menú sugerencia <?= $num + 1 ?>
                        </div>

                        <ul class="list-group list-group-flush">
                            <?php foreach($sugerencia as $tipo => $plato){ ?>
                                <li class="list-group-item">
                                    <small class="text-body-secondary text-uppercase"><?= $tipo ?></small><br>
                                    <?= $plato ?>
                                </li>
                            <?php } ?>
                        </ul>

                    </div>

                </div>

            <?php } ?>

        </div>

    </main>

</body>

</html>
