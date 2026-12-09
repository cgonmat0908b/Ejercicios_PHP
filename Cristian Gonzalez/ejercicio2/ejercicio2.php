<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php  
    
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["codOp"]) && isset($_POST["num"]) && isset($_POST["operaciones"])){
                $codOp = $_POST["codOp"];
                $num = $_POST["num"];
                $ops = $_POST["operaciones"];

                $validos = true;

                // Validación patrón código
                if(!preg_match("/^[A-Z]{2}[0-9]{4}$/",$codOp)){
                    echo "Código invalido, no cumple con las condiciones";
                    $validos = false;
                }

                if(!filter_var($num,FILTER_VALIDATE_INT) || $num > 20 || $num < 1){
                    echo "Número introducido invalido";
                    $validos = false;
                }

                if($ops == 0){
                    echo "Operación invalida";
                    $validos = false;
                }

                if($validos){

                    $resultadoOp = match(true){
                        $ops == 1 => sumaPares($num),
                        $ops == 2 => potenciaRecursiva($num),
                        $ops == 3 => esPrimo($num)
                    };

                    echo "<h2>Resultado de la operación:</h2>
                    <p>Código de la opreación:  $codOp </p>
                    <p>Valor calculado: $resultadoOp";
                }


            }
        }

        function sumaPares($num){
            $acum = 0;

            for($i = 1; $i <= $num; $i++){
                if($i % 2 == 0){
                    $acum += $i;
                }
            }
            return $acum;
        } 

        function potenciaRecursiva($exponente){
            if($exponente == 0){
                return 1;
            }
            return  2 * potenciaRecursiva($exponente - 1);
        }

        function esPrimo($num){
            $contadorDivisibles = 0;
            $primo = true;
            $cadenaPrimo = "";

            for($i = 1; $i <= $num; $i++){
                if($num == 1){
                    $primo = false;
                    break;
                }

                if($num % $i == 0){
                    $contadorDivisibles++;
                }

                if($contadorDivisibles > 2){
                    $primo = false;
                    break;
                }
            }


            if($primo){
                $cadenaPrimo = "Es primo";
            }else{
                $cadenaPrimo = "No es primo";
            }

            return $cadenaPrimo;
        }
    
    ?>
    
</body>

</html>