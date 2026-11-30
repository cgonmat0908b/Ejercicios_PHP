<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-4">

    <?php  
    
        // Funciones Comunes
        
        // Map
        echo "<h2>Map</h2>";

        $arr1 = ["hola","macarron","cris","juan","pepe","paco"];
        $mapaMayus = array_map(fn($cadena) => strtoupper($cadena),$arr1);

        echo "<p>Array pre map -> " . implode("-",$arr1) . "</p>
        <div class='alert alert-primary text-break' role='alert'>Array post map; (Mayusculas) -> " . implode("-",$mapaMayus) . "</div>";
    

        //Filter
        echo "<h2>Filter</h2>";

        $arr2 = [1,2,3,4,5,6,7,8,9,10];
        $filterMayor5 = array_filter($arr2, fn($num) => $num > 5);

        echo "<p>Array pre filter -> " . implode("-", $arr2) . "</p>
        <div class='alert alert-secondary text-break' role='alert'>Array post filter, (Mayores que 5) -> " . implode("-", $filterMayor5) . "</div>";
    
        //Walk
        echo "<h2>Walk</h2>";

        $arr3 = [
            "Huevos" => 12,
            "Leche" => 2.35,
            "Macarrones" => 1.5
        ];

        // Mostrar pre modificación
        echo "<p>Array pre walk -> " . implode("-", array_keys($arr3)) . "  " . implode("-", $arr3) . "</p>";

        // Modificar precios -10%
        array_walk($arr3, fn(&$precio, $nomProducto) => $precio *= 0.9 );

        echo "<div class='alert alert-success text-break' role='alert'>Array post walk, (descuento 10%)-> " . implode("-", array_keys($arr3)) . "  " . implode("-", $arr3) . "</div>";

        // all solo en php 8.4 o superior
        /*echo "<h2>All</h2>";
        $arr4 = [5,5,5,5,5,5,5,5];
        
        $todos5 = array_all($arr4, fn($num) => $num === 5);

        echo "<p>Array a aplicar all -> " .  implode("-", $arr4) . "</p>
        <p>Son todos los números iguales? -> $todos5</p>";*/

        // usort
        echo "<h2>usort</h2>";

        $arr4 = [3,5,1,2,5,7,1,8,2,1,3];

        // Mostrar pre modificación
        echo "<p>Array pre usort -> " . implode("-",$arr4) ."</p>";

        usort($arr4, fn($num1, $num2) => $num1 <=> $num2);

        // Mostrar post modificación
        echo "<div class='alert alert-danger text-break' role='alert'>Array post usort -> " . implode("-",$arr4) ."</div>";

        // Reduce
        echo "<h2>reduce</h2>";
        $arr5 = [1,2,3,4,5,6,7,8,9,10,11,12,13];
        $sumatorio  = array_reduce($arr5, fn($acum,$num) => $acum + $num,0);

        echo "<p>Array pre reduce -> " . implode("-",$arr5) . "</p>
        <div class='alert alert-warning text-break' role='alert'>Array post reduce, (Sumatorio) -> $sumatorio</div>";

        // Práctica
        echo "<h1>Ejercicio:</h1>";
        $arrEjs = range(1,100);
        echo "<p class='text-break'>Array al que se le aplicaran los metodos: " . implode("-", $arrEjs) . "</p>";

        // all
        // $todosPositivos = array_all($arrEjs, fn($num) => $num > 0);

        // any
        // $algunMultiplo5 = array_any($arrEjs, fn($num) => $num % 5 == 0);

        // filter
        $primos = array_filter($arrEjs, function($num){
            $contador = 0;
            $esPrimo = false;
            for($i = 2; $i < $num; $i++){
                if($num % $i == 0){
                    $contador++;
                }
            }
            if($contador == 0){
                $esPrimo = true;
            }

            if($num == 1){
                $esPrimo = false;
            }

            return $esPrimo;
        });

        echo "<div class='alert alert-info text-break' role='alert'>Tras aplicar filter: " . implode("-", $primos) . "</div>";

        //find
        // $primeraAparicion = array_find($arrEjs, fn($num) => $num / 10 == 1);

        //Map
        $cuadrados = array_map(fn($num) => $num ** 2, $arrEjs);
        echo "<div class='alert alert-light border text-break' role='alert'>Tras aplicar map(números al cuadrado): " . implode("-", $cuadrados) . "</div>";

        // Walk
        array_walk($arrEjs, fn(&$num) => $num *= 2);
        echo "<div class='alert alert-dark text-break' role='alert'>Tras aplicar walk(doblar cada número): " . implode("-", $arrEjs) . "</div>";
    ?>
    
</body>

</html>