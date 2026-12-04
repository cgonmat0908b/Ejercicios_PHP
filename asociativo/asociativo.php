<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php 
    
        $productoPrecio = [
            "Tacos" => 15,
            "Chuches" => 5,
            "Mantequilla" => 10,
            "Macarrones" => 3,
            "Chocolate" => 4
        ];

        // Mostrarlo en una tabla html
        $variableMostrar = "<table border= '1'>";

        // Variable de suma de todos los valores
        $sum = 0;

        foreach($productoPrecio as $clave => $valor){
            $variableMostrar .= "
            <tr>
                <td>$clave</td>
                <td>$valor</td>
            </tr>";
            $sum += $valor;
            
        }

        // Valores mayores 10
        $valores = array_values($productoPrecio);
        $mayor10 = array_filter($productoPrecio, fn($val) => $val > 10);

        echo $variableMostrar .= "</table>";
        echo "<p>Valores mayores que 10: " . implode(", ", $mayor10 ) . "</p>";
        echo "<p>Ordenados de mayor a menor: <br>";

        arsort($productoPrecio);
        foreach($productoPrecio as $clave => $valor){
            echo "$clave  : $valor<br>";
        }

        echo "</p>";
    
    ?>
    
</body>

</html>