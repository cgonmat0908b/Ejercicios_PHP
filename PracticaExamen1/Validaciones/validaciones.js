// =====================================================================
// VALIDACIONES BÁSICAS EN JAVASCRIPT
// ---------------------------------------------------------------------
// Cómo usarlas: pon este archivo ANTES que tu script en el HTML
//     <script src="validaciones.js" defer></script>
//     <script src="script.js" defer></script>
//
// Recuerda:
//  - .value SIEMPRE devuelve texto, aunque el input sea type="number".
//  - Number("") da 0 (¡no NaN!). Por eso primero se comprueba que no esté vacío.
//  - Mejor Number que parseInt: parseInt("3.5") da 3 y parseInt("12abc") da 12,
//    así que dejaría pasar datos incorrectos.
// =====================================================================


// ---------- TEXTO ----------

// El campo no está vacío (trim quita los espacios)
function textoRelleno(texto) {
    return texto.trim() != "";
}

// Solo letras y espacios (admite tildes y ñ). Se comprueba también que no sean solo espacios
function soloLetras(texto) {
    let patron = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;
    return texto.trim() != "" && patron.test(texto);
}

// Longitud entre un mínimo y un máximo
function longitudEntre(texto, min, max) {
    let largo = texto.trim().length;
    return largo >= min && largo <= max;
}


// ---------- NÚMEROS ENTEROS ----------

// Es un número entero ("5", "-3", "0" sí; "5.5", "abc", "" no)
function esEntero(texto) {
    let num = Number(texto);
    return texto.trim() != "" && Number.isInteger(num);
}

// Entero entre un mínimo y un máximo (ambos incluidos)
function enteroEntre(texto, min, max) {
    let num = Number(texto);
    return esEntero(texto) && num >= min && num <= max;
}

// Número natural: entero mayor o igual que 1
function esNatural(texto) {
    return esEntero(texto) && Number(texto) >= 1;
}


// ---------- NÚMEROS DECIMALES ----------

// Es un número, con o sin decimales ("7", "7.5" sí; "abc", "" no)
function esNumero(texto) {
    return texto.trim() != "" && !isNaN(texto);
}

// Número entre un mínimo y un máximo (por ejemplo una nota de 0 a 10)
function numeroEntre(texto, min, max) {
    let num = Number(texto);
    return esNumero(texto) && num >= min && num <= max;
}


// ---------- CHECKBOX, RADIO Y SELECT ----------

// Checkbox suelto marcado (se le pasa el id). .checked es true o false
function checkboxMarcado(id) {
    return document.getElementById(id).checked;
}

// Al menos un checkbox marcado de un grupo (se le pasa el name, por ejemplo "productos[]")
function algunoMarcado(nombre) {
    let marcados = document.querySelectorAll('input[name="' + nombre + '"]:checked');
    return marcados.length > 0;
}

// Hay un radio marcado del grupo (se le pasa el name). Si no hay ninguno, querySelector da null
function radioMarcado(nombre) {
    let radio = document.querySelector('input[name="' + nombre + '"]:checked');
    return radio !== null;
}

// Select con una opción elegida (la opción "Selecciona..." tiene value="")
function selectElegido(id) {
    return document.getElementById(id).value != "";
}


// ---------- FORMATOS ----------

// Email
function esEmail(email) {
    let patron = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return patron.test(email.trim());
}

// DNI: 8 números + la letra correcta
function esDni(dni) {
    dni = dni.trim().toUpperCase();

    let patron = /^[0-9]{8}[A-Z]$/;
    if (!patron.test(dni)) {
        return false;
    }

    let letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    let numero = Number(dni.substring(0, 8));   // los 8 primeros caracteres
    let letra = dni.charAt(8);                  // el último

    return letras.charAt(numero % 23) == letra;
}

// Teléfono: 9 números que empiezan por 6, 7, 8 o 9
function esTelefono(telefono) {
    let patron = /^[6789][0-9]{8}$/;
    return patron.test(telefono.trim());
}


// =====================================================================
// EJEMPLO COMPLETO (copia y adapta en tu script.js):
//
// let formulario = document.querySelector("form");
// formulario.addEventListener("submit", envio);
//
// function envio(evento) {
//
//     let nombre = document.getElementById("nombre").value;
//     let edad = document.getElementById("edad").value;
//
//     let valido = true;
//
//     if (!textoRelleno(nombre)) {
//         alert("El nombre es obligatorio");
//         valido = false;
//     }
//
//     if (!enteroEntre(edad, 18, 99)) {
//         alert("La edad debe estar entre 18 y 99");
//         valido = false;
//     }
//
//     if (!radioMarcado("operacion")) {
//         alert("Elige una operación");
//         valido = false;
//     }
//
//     if (!valido) {
//         evento.preventDefault();
//     }
// }
// =====================================================================

// (Solo para poder probar el archivo con Node; en el navegador no hace nada)
if (typeof module !== "undefined") {
    module.exports = { textoRelleno, soloLetras, longitudEntre, esEntero, enteroEntre, esNatural, esNumero, numeroEntre, esEmail, esDni, esTelefono };
}
