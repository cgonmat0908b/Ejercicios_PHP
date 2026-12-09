<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link rel="stylesheet" href="./Boot/css/bootstrap.min.css">
</head>

<body>

    <?php
        // Tabla de inventario
        // Declaración e inicialización de variables
        $precios = [
            'Procesador' => 240.50,
            'Placa Base' => 135.00,
            'Memoria RAM' => 85.90,
            'Tarjeta Gráfica' => 450.00,
            'Disco SSD' => 75.00
            ];
            $stock = [
            'Procesador' => 4,
            'Placa Base' => 0,
            'Memoria RAM' => 12,
            'Tarjeta Gráfica' => 2,
            'Disco SSD' => 9
        ];

        // Variable en la que guardo la tabla a mostrar
        $mostrarTabla = "<table border='1'>";

        // Recorrer array asociativo
        foreach($precios as $producto => $precio){
            // Nombre de producto y precio
            $mostrarTabla .= "
            <tr>
                <td>$producto</td>
                <td>" . number_format($precio,2) .  "</td>";
                
            // Si no hay stock 
            if($stock[$producto] == 0){
                $mostrarTabla .= "<td style='color: red;'>Sin existencias</td>
                <td>" . $precio * $stock[$producto] . "</td>
                </tr>";
            // Si hay stock
            }else{
                $mostrarTabla .= "<td>$stock[$producto]</td>
                <td>" . $precio * $stock[$producto] . "</td>
                </tr>";
            }
        }

        // Acabar la tabla
        $mostrarTabla .= "</table>";

        // Mostrar la tabla
        echo $mostrarTabla; 
    ?>
    <br>

    <?php
        $nomProductos = ["Procesador","Placa Base","Memoria RAM",
        "Tarjeta Gráfica","Disco SSD","Memoria RAM","Memoria RAM"];

        function generarLote($nomProductos){
            $lote1 = array_rand($nomProductos);
            $lote2 = array_rand($nomProductos);
            $lote3 = array_rand($nomProductos);

            $lotes = [];
            array_push($lotes, $nomProductos[$lote1],$nomProductos[$lote2],$nomProductos[$lote3]);
            return $lotes;
        }
        
        $lotes = generarLote($nomProductos);
        echo "<h2>Lotes generados:</h2>";
        for($i = 0; $i < 3; $i++){
            echo "<p>Lote nº$i: " . $lotes[$i] . "</p>"; 
        }
    ?>

    
</body>

</html>