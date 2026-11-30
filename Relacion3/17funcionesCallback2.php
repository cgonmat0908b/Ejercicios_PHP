<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php  
    
        // Arrays para los métodos
        $impares = range(1,20,2);
        $multiplosDeTres = range(3,40, 3);

        // Mostrar arrays originales
        echo "<h2>Impares del 1 al 20: </h2>" . implode("-", $impares);
        echo "<h2>Multiplos de 3 del 1 al 40: </h2>" . implode("-", $multiplosDeTres);

        // array_count
        $paresArr1 = count(array_filter($impares, fn($num) => $num % 2 == 0));
        $paresArr2 = count(array_filter($multiplosDeTres, fn($num) => $num % 2 == 0));

        echo "<h2>Cuantos pares hay en cada array</h2><p>$paresArr1</p><p>$paresArr2</p>";

        // any php v8.4.0 o >
        // $algunMultiplo5 = array_any($impares, fn($num) => $num % 5 == 0);
        // $algunMultiplo5 = array_any($multiplosDeTres, fn($num) => $num % 5 == 0);

        // Filter con primos
        $primosArr1 = array_filter($impares, function($num){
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

        $primosArr2 = array_filter($multiplosDeTres, function($num){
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

        echo "<h2>Primos en cada array:</h2><p>
        " . implode("-", $primosArr1) . "</p><p>
        " . implode("-", $primosArr2) . "</p>";
        
        //find
        // $primeraAparicion = array_find($impares, fn($num) => $num / 10 == 1);
        // $primeraAparicion = array_find($multiplosDeTres, fn($num) => $num / 10 == 1);

        //Map
        $cuadradosImpares = array_map(fn($num) => $num ** 2, $impares);
        $cuadradosMutiplos3 = array_map(fn($num) => $num ** 2, $multiplosDeTres);
        echo "<h2>Todos al cuadrado con map: </h2><p>
        " . implode("-", $cuadradosImpares) . "</p><p>
        " . implode("-", $cuadradosMutiplos3) . "</p>";

        //intersect
        $numsEnAmbos = array_intersect($impares,$multiplosDeTres);
        echo "<h2>Números que se encuentran en ambos arrays:</h2><p>"
        . implode("-",$numsEnAmbos);

        // Walk
        array_walk($impares, fn(&$num) => $num *= 2);
        array_walk($multiplosDeTres, fn(&$num) => $num *= 2);

        echo "<h2>Todos multiplicados * 2 con walk: </h2><p>
        " . implode("-", $impares) . "</p><p>
        " . implode("-", $multiplosDeTres) . "</p>";
    
    ?>
    
</body>

</html>