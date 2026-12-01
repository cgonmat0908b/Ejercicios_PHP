// EXAMEN 2 · TAREA 2: validación con JavaScript

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    let texto1 = document.getElementById("num1").value;
    let texto2 = document.getElementById("num2").value;
    let num1 = Number(texto1);
    let num2 = Number(texto2);

    // .checked es true si el checkbox está marcado
    let mcd = document.getElementById("mcd").checked;
    let division = document.getElementById("division").checked;

    let valido = true;

    if (texto1.trim() == "" || !Number.isInteger(num1) || num1 < 1) {
        alert("El número 1 debe ser un entero mayor que 0");
        valido = false;
    }

    if (texto2.trim() == "" || !Number.isInteger(num2) || num2 < 1) {
        alert("El número 2 debe ser un entero mayor que 0");
        valido = false;
    }

    if (!mcd && !division) {
        alert("Marca al menos una operación");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();
    }
}
