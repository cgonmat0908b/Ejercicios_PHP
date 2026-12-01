<?php
// =====================================================================
// VALIDACIONES BÁSICAS EN PHP
// ---------------------------------------------------------------------
// Cómo usarlas:
//     include "validaciones.php";
//     if (!enteroEntre($_POST["edad"], 18, 99)) {
//         echo "<p>La edad no es válida</p>";
//     }
//
// Recuerda:
//  - Todo lo que llega de un formulario es TEXTO ("7", no 7).
//  - Comprueba primero con isset que el campo existe.
//  - Valida en PHP aunque ya lo hayas hecho en JavaScript (el JS se puede saltar).
// =====================================================================


// ---------- TEXTO ----------

// El campo no está vacío (trim quita los espacios del principio y del final)
function textoRelleno($texto) {
    return trim($texto) != "";
}

// Solo letras y espacios (admite tildes y ñ). La "u" del final es para que entienda las tildes.
// Se comprueba también que no sean solo espacios
function soloLetras($texto) {
    return trim($texto) != "" && preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/u", $texto) == 1;
}

// Longitud entre un mínimo y un máximo de letras.
// OJO: strlen cuenta cada letra con tilde o ñ como 2 ("niño" da 5).
// Úsala con textos sin tildes, o deja un poco de margen en el máximo
function longitudEntre($texto, $min, $max) {
    $largo = strlen(trim($texto));
    return $largo >= $min && $largo <= $max;
}


// ---------- NÚMEROS ENTEROS ----------

// Es un número entero ("5", "-3", "0" sí; "5.5", "abc", "" no)
// OJO: se compara con === false porque si el número es 0, filter_var devuelve 0
function esEntero($valor) {
    return filter_var($valor, FILTER_VALIDATE_INT) !== false;
}

// Entero entre un mínimo y un máximo (ambos incluidos)
function enteroEntre($valor, $min, $max) {
    return esEntero($valor) && $valor >= $min && $valor <= $max;
}

// Número natural: entero mayor o igual que 1
function esNatural($valor) {
    return esEntero($valor) && $valor >= 1;
}


// ---------- NÚMEROS DECIMALES ----------

// Es un número, con o sin decimales ("7", "7.5" sí; "abc", "" no).
// OJO: el decimal tiene que ir con PUNTO. Un input type="number" ya lo envía con punto
function esNumero($valor) {
    return is_numeric($valor);
}

// Número entre un mínimo y un máximo (por ejemplo una nota de 0 a 10)
function numeroEntre($valor, $min, $max) {
    return is_numeric($valor) && $valor >= $min && $valor <= $max;
}


// ---------- CHECKBOX, RADIO Y SELECT ----------

// Checkbox suelto: si NO está marcado, el navegador no lo envía. Por eso basta con isset
function checkboxMarcado($nombreCampo) {
    return isset($_POST[$nombreCampo]);
}

// Checkboxes con name="algo[]": llega un ARRAY; tiene que existir, ser un array y tener al menos uno.
// OJO: en PHP se pone el name SIN corchetes: algunoMarcado("productos")
function algunoMarcado($nombreCampo) {
    return isset($_POST[$nombreCampo]) && is_array($_POST[$nombreCampo]) && count($_POST[$nombreCampo]) > 0;
}

// Radio o select: el valor tiene que ser uno de los permitidos.
// Los permitidos se escriben como TEXTO, porque del formulario siempre llega texto.
// Ejemplo: opcionValida($_POST["base"], ["2", "8", "16"])
// OJO: el true hace la comparación exacta; sin él, "02" se daría por bueno como "2"
function opcionValida($valor, $permitidos) {
    return in_array($valor, $permitidos, true);
}


// ---------- FORMATOS ----------

// Email
function esEmail($email) {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

// DNI: 8 números + la letra correcta.
// La letra es la que está en la posición (número % 23) de esta cadena
function esDni($dni) {
    $dni = strtoupper(trim($dni));

    if (!preg_match("/^[0-9]{8}[A-Z]$/", $dni)) {
        return false;
    }

    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    $numero = substr($dni, 0, 8);      // los 8 primeros caracteres
    $letra = substr($dni, 8, 1);       // el último

    return $letras[$numero % 23] == $letra;
}

// Teléfono: 9 números que empiezan por 6, 7, 8 o 9
function esTelefono($telefono) {
    return preg_match("/^[6789][0-9]{8}$/", trim($telefono)) == 1;
}


// ---------- PARA MOSTRAR DATOS DEL USUARIO ----------

// Siempre que se haga echo de algo que ha escrito el usuario.
// Convierte < y > en texto, así un <script> no se ejecuta
function limpiar($texto) {
    return htmlspecialchars(trim($texto));
}


// =====================================================================
// EJEMPLO COMPLETO (copia y adapta):
//
// if (isset($_POST["nombre"], $_POST["edad"], $_POST["email"])) {
//
//     $valido = true;
//
//     if (!textoRelleno($_POST["nombre"])) {
//         echo "<p class='text-danger'>El nombre es obligatorio</p>";
//         $valido = false;
//     }
//
//     if (!enteroEntre($_POST["edad"], 18, 99)) {
//         echo "<p class='text-danger'>La edad debe estar entre 18 y 99</p>";
//         $valido = false;
//     }
//
//     if (!esEmail($_POST["email"])) {
//         echo "<p class='text-danger'>El email no es válido</p>";
//         $valido = false;
//     }
//
//     if ($valido) {
//         echo "<p>Hola " . limpiar($_POST["nombre"]) . "</p>";
//     }
// }
// =====================================================================
