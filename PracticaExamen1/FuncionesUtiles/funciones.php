<?php
// ======================================================================
// FUNCIONES ÚTILES EN PHP (las que más suelen caer en los ejercicios)
// ----------------------------------------------------------------------
// Uso:  require_once "funciones.php";
// Si abres ESTE archivo directamente en el navegador verás una demostración
// de cada función (al final del archivo).
// ======================================================================


// ----------------------------------------------------------------------
// 1. NÚMEROS: PRIMOS, DIVISORES, PERFECTOS
// ----------------------------------------------------------------------

/** ¿Es primo? El 1 no es primo. Se prueba hasta la raíz cuadrada. */
function esPrimo(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

/** Primos entre 2 y $limite. */
function primosHasta(int $limite): array
{
    return array_values(array_filter(range(2, max(2, $limite)), "esPrimo"));
    // OJO: array_values reindexa (array_filter deja huecos en los índices)
}

/** Los $cantidad primeros primos (bucle while porque no sabemos hasta dónde hay que llegar). */
function primerosPrimos(int $cantidad): array
{
    $primos = [];
    $n = 2;
    while (count($primos) < $cantidad) {
        if (esPrimo($n)) {
            $primos[] = $n;
        }
        $n++;
    }
    return $primos;
}

/** Divisores de $n (de 1 a $n). */
function divisores(int $n): array
{
    $lista = [];
    for ($i = 1; $i <= $n; $i++) {
        if ($n % $i === 0) {
            $lista[] = $i;
        }
    }
    return $lista;
}

/** Número perfecto: la suma de sus divisores (sin él mismo) es igual al número. Ej.: 6 = 1+2+3 */
function esPerfecto(int $n): bool
{
    return $n > 1 && array_sum(divisores($n)) - $n === $n;
}

function esPar(int $n): bool
{
    return $n % 2 === 0;
}


// ----------------------------------------------------------------------
// 2. FACTORIAL, SUMAS, FIBONACCI Y POTENCIAS (iterativo y recursivo)
// ----------------------------------------------------------------------

/** Factorial iterativo. OJO: el acumulador de productos empieza en 1 (no en 0). Desde 21! hay overflow. */
function factorial(int $n): int|float
{
    $resultado = 1;
    for ($i = $n; $i > 1; $i--) {     // recorrido hacia atrás, como en la relación 1
        $resultado *= $i;
    }
    return $resultado;
}

/** Factorial recursivo: caso base n <= 1. */
function factorialRecursivo(int $n): int|float
{
    return $n <= 1 ? 1 : $n * factorialRecursivo($n - 1);
}

/** Suma de los $n primeros naturales. OJO: el acumulador de sumas empieza en 0. */
function sumaNPrimeros(int $n): int
{
    $suma = 0;
    for ($i = 1; $i <= $n; $i++) {
        $suma += $i;
    }
    return $suma;     // también: $n * ($n + 1) / 2
}

/** Los $n primeros términos de Fibonacci: 0, 1, 1, 2, 3, 5, 8... */
function fibonacci(int $n): array
{
    $serie = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }
    return array_slice($serie, 0, $n);
}

/** Término $n de Fibonacci con recursividad (lento para n grandes: repite cálculos). */
function fibonacciRecursivo(int $n): int
{
    return $n < 2 ? $n : fibonacciRecursivo($n - 1) + fibonacciRecursivo($n - 2);
}

/** Potencia recursiva: base^exp = base * base^(exp-1); caso base exp = 0 -> 1. */
function potenciaRecursiva(float $base, int $exp): float
{
    return $exp === 0 ? 1 : $base * potenciaRecursiva($base, $exp - 1);
}


// ----------------------------------------------------------------------
// 3. EUCLIDES: MCD, MCM Y DIVISIÓN ENTERA
// ----------------------------------------------------------------------

/** MCD por restas (el de la relación 1). */
function mcdRestas(int $a, int $b): int
{
    while ($a !== $b) {
        if ($a > $b) {
            $a -= $b;
        } else {
            $b -= $a;
        }
    }
    return $a;
}

/** MCD por restas, recursivo (el de la relación 3). */
function mcdRecursivo(int $a, int $b): int
{
    if ($a === $b) {
        return $a;
    }
    return $a > $b ? mcdRecursivo($a - $b, $b) : mcdRecursivo($a, $b - $a);
}

/** MCD con el resto (más rápido): mcd(a, b) = mcd(b, a % b) hasta que b sea 0. */
function mcd(int $a, int $b): int
{
    while ($b !== 0) {
        [$a, $b] = [$b, $a % $b];      // intercambio con desestructuración
    }
    return $a;
}

/** Mínimo común múltiplo: a * b / mcd(a, b). */
function mcm(int $a, int $b): int
{
    return intdiv($a * $b, mcd($a, $b));
}

/**
 * División entera por restas sucesivas (algoritmo de Euclides para la división).
 * Devuelve un array asociativo con cociente y resto.
 */
function divisionEuclides(int $dividendo, int $divisor): array
{
    $cociente = 0;
    while ($dividendo >= $divisor) {
        $dividendo -= $divisor;
        $cociente++;
    }
    return ["cociente" => $cociente, "resto" => $dividendo];
}


// ----------------------------------------------------------------------
// 4. DÍGITOS Y CAMBIOS DE BASE
// ----------------------------------------------------------------------

/** Suma de las cifras: 1234 -> 10. */
function sumaDigitos(int $n): int
{
    $suma = 0;
    $n = abs($n);
    while ($n > 0) {
        $suma += $n % 10;           // última cifra
        $n = intdiv($n, 10);        // quitar la última cifra
    }
    return $suma;
}

/** Número al revés: 1234 -> 4321. */
function invertirNumero(int $n): int
{
    $invertido = 0;
    while ($n > 0) {
        $invertido = $invertido * 10 + $n % 10;
        $n = intdiv($n, 10);
    }
    return $invertido;
}

/** Capicúa: se lee igual al revés (12321). */
function esCapicua(int $n): bool
{
    return $n >= 0 && invertirNumero($n) === $n;
}

/**
 * Decimal a cualquier base de 2 a 16 (sin decbin/dechex). do-while para que el 0 dé "0".
 * Versión con array_push y array_reverse, como pedía la relación 1.
 */
function decimalABase(int $n, int $base = 2): string
{
    $digitos = "0123456789ABCDEF";
    $restos = [];
    do {
        array_push($restos, $digitos[$n % $base]);
        $n = intdiv($n, $base);
    } while ($n > 0);
    return implode("", array_reverse($restos));     // los restos se leen al revés
}

/** De cualquier base (2 a 16) a decimal: cada cifra por base^posición (sin bindec/hexdec). */
function baseADecimal(string $numero, int $base = 2): int
{
    $digitos = "0123456789ABCDEF";
    $numero = strtoupper($numero);
    $resultado = 0;
    for ($i = 0; $i < strlen($numero); $i++) {
        $resultado = $resultado * $base + strpos($digitos, $numero[$i]);
    }
    return $resultado;
}


// ----------------------------------------------------------------------
// 5. ECUACIONES, TRIÁNGULOS Y NOTAS (relación 1)
// ----------------------------------------------------------------------

/**
 * Ecuación ax² + bx + c = 0. Devuelve un array con las soluciones reales (0, 1 o 2).
 * Contempla a = 0 (ecuación de primer grado) y evita dividir por cero.
 */
function ecuacionSegundoGrado(float $a, float $b, float $c): array
{
    if ($a == 0) {
        return $b == 0 ? [] : [-$c / $b];          // OJO: si a y b son 0 no hay ecuación
    }
    $discriminante = $b ** 2 - 4 * $a * $c;
    if ($discriminante < 0) {
        return [];                                  // sin soluciones reales
    }
    if ($discriminante == 0) {
        return [-$b / (2 * $a)];
    }
    $raiz = sqrt($discriminante);
    return [(-$b + $raiz) / (2 * $a), (-$b - $raiz) / (2 * $a)];
}

/** Tipo de triángulo según sus lados. Comprueba primero que el triángulo exista. */
function tipoTriangulo(float $a, float $b, float $c): string
{
    if ($a <= 0 || $b <= 0 || $c <= 0 || $a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
        return "No es un triángulo";
    }
    if ($a == $b && $b == $c) {
        return "Equilátero";
    }
    if ($a == $b || $a == $c || $b == $c) {
        return "Isósceles";
    }
    return "Escaleno";
}

/** Nota numérica entera a texto con match (valores concretos separados por comas). */
function notaATexto(int $nota): string
{
    return match ($nota) {
        1, 2, 3, 4 => "Suspenso",
        5          => "Suficiente",
        6          => "Bien",
        7, 8       => "Notable",
        9, 10      => "Sobresaliente",
        default    => "Nota no válida",
    };
}


// ----------------------------------------------------------------------
// 6. CADENAS
// OJO: estas funciones están pensadas para textos SIN tildes ni ñ.
// strlen, strtolower y strtoupper trabajan letra a letra con las letras normales (a-z),
// pero una "á" o una "ñ" ocupan 2 posiciones y no las cambian de mayúscula a minúscula.
// ----------------------------------------------------------------------

/** Invierte una cadena recorriéndola desde la última letra hasta la primera. */
function invertirCadena(string $texto): string
{
    $alReves = "";
    for ($i = strlen($texto) - 1; $i >= 0; $i--) {
        $alReves .= $texto[$i];         // $texto[$i] es la letra que está en la posición $i
    }
    return $alReves;
}

/** Quita los espacios: se separa por espacios y se vuelve a unir sin nada en medio. */
function quitarEspacios(string $texto): string
{
    return implode("", explode(" ", $texto));
}

/** Palíndromo: se lee igual al revés sin contar espacios ni mayúsculas. */
function esPalindromo(string $texto): bool
{
    $limpio = strtolower(quitarEspacios($texto));
    return $limpio != "" && $limpio == invertirCadena($limpio);
}

/** Separa en palabras. Si hay dos espacios seguidos, explode crea una "palabra" vacía: se salta. */
function palabras(string $texto): array
{
    $lista = [];
    foreach (explode(" ", trim($texto)) as $palabra) {
        if ($palabra != "") {
            $lista[] = $palabra;
        }
    }
    return $lista;
}

function contarPalabras(string $texto): int
{
    return count(palabras($texto));
}

/** Palabras en orden inverso: "hola que tal" -> "tal que hola". */
function invertirPalabras(string $texto): string
{
    return implode(" ", array_reverse(palabras($texto)));
}

/** Palabra más larga (la primera si hay empate). */
function palabraMasLarga(string $texto): string
{
    $masLarga = "";
    foreach (palabras($texto) as $palabra) {
        if (strlen($palabra) > strlen($masLarga)) {
            $masLarga = $palabra;
        }
    }
    return $masLarga;
}

/** Cuántas veces aparece cada vocal: array asociativo ["a" => 3, "e" => 1, ...]. */
function contarVocales(string $texto): array
{
    $vocales = ["a" => 0, "e" => 0, "i" => 0, "o" => 0, "u" => 0];
    $texto = strtolower($texto);

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];
        if (isset($vocales[$letra])) {      // ¿existe esa clave? solo si la letra es una vocal
            $vocales[$letra]++;
        }
    }
    return $vocales;
}

/** Frecuencia de cada palabra, de más a menos repetida: ["la" => 3, "casa" => 2, ...]. */
function frecuenciaPalabras(string $texto): array
{
    // array_count_values cuenta cuántas veces se repite cada valor del array
    $frecuencias = array_count_values(palabras(strtolower($texto)));
    arsort($frecuencias);
    return $frecuencias;
}

/** Primera letra de cada palabra en mayúscula: ucwords. */
function capitalizar(string $texto): string
{
    return ucwords(strtolower($texto));
}


// ----------------------------------------------------------------------
// 7. ARRAYS: SWAP, INVERTIR, ORDENAR (paso por referencia), MÁXIMO, MEDIA
// ----------------------------------------------------------------------

/** Intercambia dos variables. OJO: el & hace que se modifiquen las variables originales. */
function swap(mixed &$a, mixed &$b): void
{
    $aux = $a;
    $a = $b;
    $b = $aux;
}

/** Invierte un array usando swap: intercambia el primero con el último, el segundo con el penúltimo... */
function invertirArray(array &$array): void
{
    $n = count($array);
    for ($i = 0; $i < intdiv($n, 2); $i++) {
        swap($array[$i], $array[$n - 1 - $i]);
    }
}

/**
 * Ordenación por burbuja (ascendente). Funciona con números y con strings.
 * OJO: con strings compara por código de carácter: "Álvarez" quedaría después de "Ruíz".
 * Para ordenar bien palabras con tilde haría falta quitarlas antes de comparar.
 */
function burbuja(array &$array): void
{
    $n = count($array);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - 1 - $i; $j++) {      // cada pasada deja el mayor al final
            if ($array[$j] > $array[$j + 1]) {
                swap($array[$j], $array[$j + 1]);
            }
        }
    }
}

/** Máximo sin usar max() (por si lo piden "a mano"). */
function maximo(array $numeros): int|float
{
    $max = reset($numeros);         // reset devuelve el primer elemento (sirve también en asociativos)
    foreach ($numeros as $numero) {
        if ($numero > $max) {
            $max = $numero;
        }
    }
    return $max;
}

/** Media aritmética. */
function media(array $numeros): float
{
    return count($numeros) === 0 ? 0 : array_sum($numeros) / count($numeros);
}

/** Pinta un array (normal o asociativo) como tabla HTML de dos columnas. */
function arrayATabla(array $datos, string $titulo1 = "Clave", string $titulo2 = "Valor"): string
{
    $html = "<table class='table table-sm'><thead><tr><th>$titulo1</th><th>$titulo2</th></tr></thead><tbody>";
    foreach ($datos as $clave => $valor) {
        $valor = is_array($valor) ? implode(", ", $valor) : $valor;
        $html .= "<tr><td>" . htmlspecialchars((string) $clave) . "</td><td>" . htmlspecialchars((string) $valor) . "</td></tr>";
    }
    return $html . "</tbody></table>";
}


// ----------------------------------------------------------------------
// 8. FECHAS EN ESPAÑOL
// ----------------------------------------------------------------------

/** Nombre del día de la semana. date("w") devuelve 0 (domingo) a 6 (sábado). */
function diaSemana(?int $timestamp = null): string
{
    $dias = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
    return $dias[date("w", $timestamp ?? time())];
}

/** Nombre del mes. date("n") devuelve 1 a 12 -> se resta 1 para el índice del array. */
function nombreMes(?int $timestamp = null): string
{
    $meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio",
              "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
    return $meses[date("n", $timestamp ?? time()) - 1];
}

/** "viernes, 4 de diciembre de 2026". */
function fechaEnEspanol(?int $timestamp = null): string
{
    $t = $timestamp ?? time();
    return diaSemana($t) . ", " . date("j", $t) . " de " . nombreMes($t) . " de " . date("Y", $t);
}


// ----------------------------------------------------------------------
// 9. ALEATORIOS
// ----------------------------------------------------------------------

/** Dado normal o trucado (el 6 sale el triple: pesos 1,1,1,1,1,3 -> total 8). */
function lanzarDado(bool $trucado = false): int
{
    if (!$trucado) {
        return random_int(1, 6);
    }
    $valor = random_int(1, 8);
    return $valor >= 6 ? 6 : $valor;
}

/**
 * Elige una opción al azar según su peso. $opciones es un array asociativo opción => peso.
 * Ej.: elegirPonderado(["Gazpachuelo" => 1, "Salmorejo" => 1, "Ajo Blanco" => 2])
 * -> el Ajo Blanco sale el doble de veces.
 */
function elegirPonderado(array $opciones): string
{
    $tirada = random_int(1, array_sum($opciones));
    foreach ($opciones as $opcion => $peso) {
        $tirada -= $peso;
        if ($tirada <= 0) {
            return $opcion;
        }
    }
    return array_key_last($opciones);
}

/** Simula $n tiradas y devuelve las frecuencias cara => veces. */
function frecuenciasDado(int $n, bool $trucado = false): array
{
    $frecuencias = array_fill_keys(range(1, 6), 0);
    for ($i = 0; $i < $n; $i++) {
        $frecuencias[lanzarDado($trucado)]++;
    }
    return $frecuencias;
}


// ======================================================================
// DEMOSTRACIÓN: solo se ejecuta si se abre este archivo directamente
// ======================================================================
if (realpath(__FILE__) !== realpath($_SERVER["SCRIPT_FILENAME"])) {
    return;
}

$burbujaEj = ['Pérez', 'García', 'López', 'Márquez', 'Díaz'];
burbuja($burbujaEj);
$invertidoEj = [1, 2, 3, 4, 5];
invertirArray($invertidoEj);
$x = 1;
$y = 2;
swap($x, $y);
$div = divisionEuclides(17, 5);
$texto = "La casa de la pradera y la casa del lago";

$demo = [
    "Números" => [
        "esPrimo(97)"            => esPrimo(97) ? "true" : "false",
        "primosHasta(30)"        => implode(", ", primosHasta(30)),
        "primerosPrimos(8)"      => implode(", ", primerosPrimos(8)),
        "divisores(28)"          => implode(", ", divisores(28)),
        "esPerfecto(28)"         => esPerfecto(28) ? "true" : "false",
        "factorial(10)"          => factorial(10),
        "factorialRecursivo(20)" => factorialRecursivo(20),
        "factorial(21) (overflow)" => factorial(21),
        "sumaNPrimeros(100)"     => sumaNPrimeros(100),
        "fibonacci(10)"          => implode(", ", fibonacci(10)),
        "fibonacciRecursivo(10)" => fibonacciRecursivo(10),
        "potenciaRecursiva(2, 10)" => potenciaRecursiva(2, 10),
    ],
    "Euclides y bases" => [
        "mcdRestas(48, 18)"      => mcdRestas(48, 18),
        "mcdRecursivo(48, 18)"   => mcdRecursivo(48, 18),
        "mcd(48, 18)"            => mcd(48, 18),
        "mcm(4, 6)"              => mcm(4, 6),
        "divisionEuclides(17, 5)" => "cociente {$div['cociente']}, resto {$div['resto']}",
        "sumaDigitos(1234)"      => sumaDigitos(1234),
        "invertirNumero(1234)"   => invertirNumero(1234),
        "esCapicua(12321)"       => esCapicua(12321) ? "true" : "false",
        "decimalABase(0, 2)"     => decimalABase(0, 2),
        "decimalABase(10, 2)"    => decimalABase(10, 2),
        "decimalABase(255, 16)"  => decimalABase(255, 16),
        "decimalABase(64, 8)"    => decimalABase(64, 8),
        "baseADecimal('FF', 16)" => baseADecimal("FF", 16),
        "baseADecimal('1010', 2)" => baseADecimal("1010", 2),
    ],
    "Relación 1" => [
        "ecuacionSegundoGrado(1, -5, 6)" => implode(" y ", ecuacionSegundoGrado(1, -5, 6)),
        "ecuacionSegundoGrado(1, 0, 1)"  => count(ecuacionSegundoGrado(1, 0, 1)) . " soluciones reales",
        "ecuacionSegundoGrado(0, 2, -4)" => implode(", ", ecuacionSegundoGrado(0, 2, -4)),
        "tipoTriangulo(3, 3, 5)"  => tipoTriangulo(3, 3, 5),
        "tipoTriangulo(1, 2, 10)" => tipoTriangulo(1, 2, 10),
        "notaATexto(8)"           => notaATexto(8),
        "notaATexto(11)"          => notaATexto(11),
    ],
    "Cadenas" => [
        "invertirCadena('Hola Mundo')" => invertirCadena("Hola Mundo"),
        "esPalindromo('Dabale arroz a la zorra el abad')" => esPalindromo("Dabale arroz a la zorra el abad") ? "true" : "false",
        "contarPalabras(\$texto)"      => contarPalabras($texto),
        "invertirPalabras('hola que tal')" => invertirPalabras("hola que tal"),
        "palabraMasLarga(\$texto)"     => palabraMasLarga($texto),
        "contarVocales('Murcielago')"  => json_encode(contarVocales("Murcielago")),
        "frecuenciaPalabras(\$texto)"  => json_encode(array_slice(frecuenciaPalabras($texto), 0, 3, true)),
        "capitalizar('aNGEL de la MONTANA')" => capitalizar("aNGEL de la MONTANA"),
    ],
    "Arrays" => [
        "swap(\$x=1, \$y=2)"     => "\$x = $x, \$y = $y",
        "invertirArray([1..5])"  => implode(", ", $invertidoEj),
        "burbuja([...apellidos])" => implode(", ", $burbujaEj),
        "maximo([3, 9, 2])"      => maximo([3, 9, 2]),
        "media([4, 6, 8])"       => media([4, 6, 8]),
    ],
    "Fechas y aleatorios" => [
        "fechaEnEspanol()"       => fechaEnEspanol(),
        "fechaEnEspanol(mktime(0,0,0,12,4,2026))" => fechaEnEspanol(mktime(0, 0, 0, 12, 4, 2026)),
        "lanzarDado(true)"       => lanzarDado(true),
        "elegirPonderado([...])" => elegirPonderado(["Gazpachuelo" => 1, "Salmorejo" => 1, "Ajo Blanco" => 2]),
        "frecuenciasDado(6000, true)" => json_encode(frecuenciasDado(6000, true)),
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Demostración de funciones.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <main class="container py-4">
        <h1 class="h3 text-primary">Demostración de funciones.php</h1>
        <div class="row">
            <?php foreach ($demo as $grupo => $lista): ?>
                <div class="col-lg-6">
                    <h2 class="h5 mt-4"><?= $grupo ?></h2>
                    <table class="table table-sm bg-white">
                        <tbody>
                            <?php foreach ($lista as $llamada => $resultado): ?>
                                <tr><td class="w-50"><code><?= htmlspecialchars($llamada) ?></code></td><td class="text-break"><?= htmlspecialchars((string) $resultado) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
