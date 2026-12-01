// ======================================================================
// FUNCIONES ÚTILES EN JAVASCRIPT (equivalentes a funciones.php)
// ----------------------------------------------------------------------
// Uso en el HTML:  <script src="funciones.js" defer></script>
//
// Diferencias con PHP que conviene recordar:
//  - JS no tiene división entera: se usa Math.floor(a / b) (o Math.trunc para negativos).
//  - No hay paso por referencia de variables: un swap se hace con un array o con desestructuración.
//    Los arrays y objetos sí se pasan "por referencia": si la función los modifica, cambia el original.
//  - El "array asociativo" de PHP en JS es un OBJETO {clave: valor} (o un Map).
//  - Number.MAX_SAFE_INTEGER es 9007199254740991: a partir de 18! el factorial pierde precisión
//    (se puede usar BigInt: 25n).
// ======================================================================


// ----------------------------------------------------------------------
// 1. NÚMEROS: PRIMOS, DIVISORES, PERFECTOS
// ----------------------------------------------------------------------

function esPrimo(n) {
    if (n < 2) {
        return false;
    }
    for (let i = 2; i * i <= n; i++) {
        if (n % i === 0) {
            return false;
        }
    }
    return true;
}

/** Primos entre 2 y limite. Array.from({length: k}, (_, i) => ...) crea un array como range(). */
function primosHasta(limite) {
    return Array.from({ length: Math.max(0, limite - 1) }, (_, i) => i + 2).filter(esPrimo);
}

function primerosPrimos(cantidad) {
    const primos = [];
    let n = 2;
    while (primos.length < cantidad) {
        if (esPrimo(n)) {
            primos.push(n);
        }
        n++;
    }
    return primos;
}

function divisores(n) {
    const lista = [];
    for (let i = 1; i <= n; i++) {
        if (n % i === 0) {
            lista.push(i);
        }
    }
    return lista;
}

/** reduce suma todos los elementos: (acumulado, actual) => ..., valor inicial 0. */
function esPerfecto(n) {
    return n > 1 && divisores(n).reduce((suma, d) => suma + d, 0) - n === n;
}

function esPar(n) {
    return n % 2 === 0;
}


// ----------------------------------------------------------------------
// 2. FACTORIAL, SUMAS, FIBONACCI Y POTENCIAS
// ----------------------------------------------------------------------

function factorial(n) {
    let resultado = 1;
    for (let i = n; i > 1; i--) {
        resultado *= i;
    }
    return resultado;
}

function factorialRecursivo(n) {
    return n <= 1 ? 1 : n * factorialRecursivo(n - 1);
}

function sumaNPrimeros(n) {
    let suma = 0;
    for (let i = 1; i <= n; i++) {
        suma += i;
    }
    return suma;
}

function fibonacci(n) {
    const serie = [0, 1];
    for (let i = 2; i < n; i++) {
        serie.push(serie[i - 1] + serie[i - 2]);
    }
    return serie.slice(0, n);
}

function fibonacciRecursivo(n) {
    return n < 2 ? n : fibonacciRecursivo(n - 1) + fibonacciRecursivo(n - 2);
}

function potenciaRecursiva(base, exp) {
    return exp === 0 ? 1 : base * potenciaRecursiva(base, exp - 1);
}


// ----------------------------------------------------------------------
// 3. EUCLIDES: MCD, MCM Y DIVISIÓN ENTERA
// ----------------------------------------------------------------------

function mcdRestas(a, b) {
    while (a !== b) {
        if (a > b) {
            a -= b;
        } else {
            b -= a;
        }
    }
    return a;
}

function mcdRecursivo(a, b) {
    if (a === b) {
        return a;
    }
    return a > b ? mcdRecursivo(a - b, b) : mcdRecursivo(a, b - a);
}

function mcd(a, b) {
    while (b !== 0) {
        [a, b] = [b, a % b];
    }
    return a;
}

function mcm(a, b) {
    return (a * b) / mcd(a, b);
}

/** Devuelve un objeto {cociente, resto} (el equivalente al array asociativo de PHP). */
function divisionEuclides(dividendo, divisor) {
    let cociente = 0;
    while (dividendo >= divisor) {
        dividendo -= divisor;
        cociente++;
    }
    return { cociente: cociente, resto: dividendo };
}


// ----------------------------------------------------------------------
// 4. DÍGITOS Y CAMBIOS DE BASE
// ----------------------------------------------------------------------

function sumaDigitos(n) {
    let suma = 0;
    n = Math.abs(n);
    while (n > 0) {
        suma += n % 10;
        n = Math.floor(n / 10);       // OJO: sin Math.floor, 1234 / 10 = 123.4
    }
    return suma;
}

function invertirNumero(n) {
    let invertido = 0;
    while (n > 0) {
        invertido = invertido * 10 + (n % 10);
        n = Math.floor(n / 10);
    }
    return invertido;
}

function esCapicua(n) {
    return n >= 0 && invertirNumero(n) === n;
}

/** Decimal a base 2-16 a mano (en JS también existe n.toString(2) / n.toString(16)). */
function decimalABase(n, base = 2) {
    const digitos = "0123456789ABCDEF";
    let resultado = "";
    do {
        resultado = digitos[n % base] + resultado;
        n = Math.floor(n / base);
    } while (n > 0);
    return resultado;
}

/** De base 2-16 a decimal a mano (en JS también existe parseInt("FF", 16)). */
function baseADecimal(numero, base = 2) {
    const digitos = "0123456789ABCDEF";
    let resultado = 0;
    for (const cifra of numero.toUpperCase()) {
        resultado = resultado * base + digitos.indexOf(cifra);
    }
    return resultado;
}


// ----------------------------------------------------------------------
// 5. ECUACIONES, TRIÁNGULOS Y NOTAS
// ----------------------------------------------------------------------

function ecuacionSegundoGrado(a, b, c) {
    if (a === 0) {
        return b === 0 ? [] : [-c / b];
    }
    const discriminante = b ** 2 - 4 * a * c;
    if (discriminante < 0) {
        return [];
    }
    if (discriminante === 0) {
        return [-b / (2 * a)];
    }
    const raiz = Math.sqrt(discriminante);
    return [(-b + raiz) / (2 * a), (-b - raiz) / (2 * a)];
}

function tipoTriangulo(a, b, c) {
    if (a <= 0 || b <= 0 || c <= 0 || a + b <= c || a + c <= b || b + c <= a) {
        return "No es un triángulo";
    }
    if (a === b && b === c) {
        return "Equilátero";
    }
    if (a === b || a === c || b === c) {
        return "Isósceles";
    }
    return "Escaleno";
}

/** En JS no hay match: switch con varios case seguidos (sin break entre ellos) o un objeto. */
function notaATexto(nota) {
    switch (nota) {
        case 1: case 2: case 3: case 4:
            return "Suspenso";
        case 5:
            return "Suficiente";
        case 6:
            return "Bien";
        case 7: case 8:
            return "Notable";
        case 9: case 10:
            return "Sobresaliente";
        default:
            return "Nota no válida";
    }
    // OJO: switch en JS compara con === : notaATexto("5") (string) iría al default
}


// ----------------------------------------------------------------------
// 6. CADENAS
// ----------------------------------------------------------------------

/** En JS split("") ya respeta la ñ y las tildes; [...texto] también separa en caracteres. */
function invertirCadena(texto) {
    return [...texto].reverse().join("");
}

/** normalize("NFD") separa la letra de su tilde y el replace elimina las tildes (la ñ se protege). */
function quitarTildes(texto) {
    return texto.replace(/ñ/g, "\u0001").replace(/Ñ/g, "\u0002")
        .normalize("NFD").replace(/[̀-ͯ]/g, "")
        .replace(/\u0001/g, "ñ").replace(/\u0002/g, "Ñ");
}

function esPalindromo(texto) {
    const limpio = quitarTildes(texto).toLowerCase().replace(/[^a-z0-9ñ]/g, "");
    return limpio !== "" && limpio === invertirCadena(limpio);
}

/** \p{L} = cualquier letra (con el flag u). filter(Boolean) quita las cadenas vacías. */
function palabras(texto) {
    return texto.replace(/[^\p{L}\p{N}\s]/gu, "").split(/\s+/).filter(Boolean);
}

function contarPalabras(texto) {
    return palabras(texto).length;
}

function invertirPalabras(texto) {
    return palabras(texto).reverse().join(" ");
}

function palabraMasLarga(texto) {
    let masLarga = "";
    for (const palabra of palabras(texto)) {
        if (palabra.length > masLarga.length) {
            masLarga = palabra;
        }
    }
    return masLarga;
}

/** Devuelve un objeto {a: 3, e: 1, i: 0, o: 2, u: 1}. */
function contarVocales(texto) {
    const vocales = { a: 0, e: 0, i: 0, o: 0, u: 0 };
    for (const letra of quitarTildes(texto).toLowerCase()) {
        if (letra in vocales) {           // "in" comprueba si la clave existe en el objeto
            vocales[letra]++;
        }
    }
    return vocales;
}

/** Frecuencias ordenadas de más a menos: array de pares [palabra, veces]. */
function frecuenciaPalabras(texto) {
    const frecuencias = {};
    for (const palabra of palabras(texto.toLowerCase())) {
        frecuencias[palabra] = (frecuencias[palabra] || 0) + 1;   // si no existe, empieza en 0
    }
    // Object.entries convierte {la: 3} en [["la", 3]]; sort con función de comparación (b - a = descendente)
    return Object.entries(frecuencias).sort((a, b) => b[1] - a[1]);
}

function capitalizar(texto) {
    return texto.toLowerCase().replace(/(^|\s)\p{L}/gu, (letra) => letra.toUpperCase());
}


// ----------------------------------------------------------------------
// 7. ARRAYS
// ----------------------------------------------------------------------

/**
 * Swap: en JS los números se pasan por VALOR, así que no se pueden intercambiar dos variables
 * desde una función. Se intercambian dos posiciones de un array (los arrays sí se modifican).
 */
function swap(array, i, j) {
    [array[i], array[j]] = [array[j], array[i]];     // desestructuración
}

function invertirArray(array) {
    const n = array.length;
    for (let i = 0; i < Math.floor(n / 2); i++) {
        swap(array, i, n - 1 - i);
    }
}

/** Burbuja: modifica el array recibido. localeCompare ordena strings en español (Álvarez antes que Bueno). */
function burbuja(array) {
    const n = array.length;
    for (let i = 0; i < n - 1; i++) {
        for (let j = 0; j < n - 1 - i; j++) {
            const mayor = typeof array[j] === "string"
                ? array[j].localeCompare(array[j + 1], "es") > 0
                : array[j] > array[j + 1];
            if (mayor) {
                swap(array, j, j + 1);
            }
        }
    }
}

/**
 * OJO: array.sort() sin función ordena como TEXTO: [10, 9, 1].sort() da [1, 10, 9].
 * Para números: array.sort((a, b) => a - b).
 */
function ordenarNumeros(array) {
    return [...array].sort((a, b) => a - b);     // [...array] hace una copia para no tocar el original
}

function maximo(numeros) {
    let max = numeros[0];
    for (const n of numeros) {
        if (n > max) {
            max = n;
        }
    }
    return max;                // también: Math.max(...numeros)
}

function media(numeros) {
    return numeros.length === 0 ? 0 : numeros.reduce((s, n) => s + n, 0) / numeros.length;
}


// ----------------------------------------------------------------------
// 8. FECHAS EN ESPAÑOL
// ----------------------------------------------------------------------

/** getDay() devuelve 0 (domingo) a 6 (sábado). */
function diaSemana(fecha = new Date()) {
    return ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"][fecha.getDay()];
}

/** OJO: getMonth() devuelve 0 (enero) a 11 (diciembre). */
function nombreMes(fecha = new Date()) {
    return ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio",
        "agosto", "septiembre", "octubre", "noviembre", "diciembre"][fecha.getMonth()];
}

function fechaEnEspanol(fecha = new Date()) {
    return `${diaSemana(fecha)}, ${fecha.getDate()} de ${nombreMes(fecha)} de ${fecha.getFullYear()}`;
}


// ----------------------------------------------------------------------
// 9. ALEATORIOS
// ----------------------------------------------------------------------

/** Entero aleatorio entre min y max (ambos incluidos). Math.random() da un decimal en [0, 1). */
function aleatorio(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function lanzarDado(trucado = false) {
    if (!trucado) {
        return aleatorio(1, 6);
    }
    const valor = aleatorio(1, 8);
    return valor >= 6 ? 6 : valor;
}

/** opciones: objeto {opción: peso}. Ej.: elegirPonderado({Gazpachuelo: 1, Salmorejo: 1, "Ajo Blanco": 2}) */
function elegirPonderado(opciones) {
    const total = Object.values(opciones).reduce((s, p) => s + p, 0);
    let tirada = aleatorio(1, total);
    for (const [opcion, peso] of Object.entries(opciones)) {
        tirada -= peso;
        if (tirada <= 0) {
            return opcion;
        }
    }
}

function frecuenciasDado(n, trucado = false) {
    const frecuencias = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0, 6: 0 };
    for (let i = 0; i < n; i++) {
        frecuencias[lanzarDado(trucado)]++;
    }
    return frecuencias;
}

// Solo para poder probar el archivo con Node. En el navegador se ignora.
if (typeof module !== "undefined") {
    module.exports = { esPrimo, primosHasta, primerosPrimos, divisores, esPerfecto, esPar, factorial, factorialRecursivo,
        sumaNPrimeros, fibonacci, fibonacciRecursivo, potenciaRecursiva, mcdRestas, mcdRecursivo, mcd, mcm, divisionEuclides,
        sumaDigitos, invertirNumero, esCapicua, decimalABase, baseADecimal, ecuacionSegundoGrado, tipoTriangulo, notaATexto,
        invertirCadena, quitarTildes, esPalindromo, palabras, contarPalabras, invertirPalabras, palabraMasLarga, contarVocales,
        frecuenciaPalabras, capitalizar, swap, invertirArray, burbuja, ordenarNumeros, maximo, media, diaSemana, nombreMes,
        fechaEnEspanol, aleatorio, lanzarDado, elegirPonderado, frecuenciasDado };
}
