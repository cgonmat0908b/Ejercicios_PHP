<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="" method="post">
        <label for="texto">Introducir texto:</label><br>
        <textarea name="texto" id="texto"></textarea><br>

        <input type="checkbox" value="1" id="analizar" name="analizar">Analizar texto</input><br>
        <input type="checkbox" value="2" id="procesar" name="procesar">Procesar lista de palabras</input>
        
        <button type="submit">Enviar</button>
    </form>

    <?php  
    
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["texto"]) && (isset($_POST["analizar"]) || isset($_POST["procesar"]))){
                $texto = $_POST["texto"];
                $analizar = 0;
                $procesar = 0;

                if(isset($_POST["analizar"])){
                    $analizar = $_POST["analizar"];
                }

                if(isset($_POST["procesar"])){
                    $procesar = $_POST["procesar"];
                }

                if($analizar == 1){
                    $textoAnlizar = trim($texto, " ");
                    $caracteresPalabras = numCaracteresYPalabras($textoAnlizar);
                    $palindroma = palindroma($textoAnlizar);
                    $masLarga = palabraMasLarga($textoAnlizar);

                    echo '<div>
                        <h4>Resultado de aplicar los métodos:</h4>
                        <hr>
                        <p>Texto al revés: ' . htmlspecialchars($palindroma[0]) . ', ¿Es palíndromo? ' . ($palindroma[1] ? "Sí" : "No") . '</p>
                        <p>Número de palabras: ' . $caracteresPalabras[0] . ', Número de caracteres: ' . $caracteresPalabras[1] . '</p>
                        </div>';
                }
                if($procesar == 2){
                    $arrPalabras = explode(" ", $texto); 
                    $unicas = array_unique($arrPalabras);
                    $mayores4letras = array_filter($unicas, fn($palabra) => strlen($palabra) > 4);

                    $palabrasMayus = array_map(fn($palabra) => strtoupper($palabra), $mayores4letras);

                    burbuja($palabrasMayus);

                    echo "<ol>";
                    for($i = 0; $i < count($palabrasMayus); $i++){
                        echo "<li>" . $palabrasMayus[$i] . "</li>";
                    }
                    echo "</ol>";
                }
            }
        }

        function numCaracteresYPalabras(string $cadena){
            $arrayPalabras = explode(" ", $cadena);
            $numCaracteres = strlen($cadena);

            return [count($arrayPalabras), $numCaracteres];
        }

        function palindroma(string $cadena){
            $arrayPalabras = explode(" ", $cadena);
            $cadenaPalindroma = "";
            $esPalindroma = true;
                
            for($i = count($arrayPalabras) - 1; $i >= 0 ; $i--){
                for($f = strlen($arrayPalabras[$i]) - 1; $f >= 0; $f--){
                    $cadenaPalindroma .= $arrayPalabras[$i][$f];
                }
                if($i != 0){
                    $cadenaPalindroma .= " ";
                }
            }

            if(strtolower(str_replace(" ", "", $cadena)) !== strtolower(str_replace(" ", "", $cadenaPalindroma))){
                $esPalindroma = false;
            }

            return [$cadenaPalindroma,$esPalindroma];

        }

        function palabras(string $texto): array{
            $lista = [];
            foreach (explode(" ", trim($texto)) as $palabra) {
                if ($palabra != "") {
                    $lista[] = $palabra;
                }
            }
            return $lista;
        }

        function palabraMasLarga(string $texto): string{
            $masLarga = "";
            foreach (palabras($texto) as $palabra) {
                if (strlen($palabra) > strlen($masLarga)) {
                    $masLarga = $palabra;
                }
            }
            return $masLarga;
        }

        function swap(mixed &$a, mixed &$b): void{
            $aux = $a;
            $a = $b;
            $b = $aux;
        }

        function burbuja(array &$array): void{
            $n = count($array);
            for ($i = 0; $i < $n - 1; $i++) {
                for ($j = 0; $j < $n - 1 - $i; $j++) {      // cada pasada deja el mayor al final
                    if ($array[$j] > $array[$j + 1]) {
                        swap($array[$j], $array[$j + 1]);
                    }
                }
            }
        }

    ?>
</body>

</html>