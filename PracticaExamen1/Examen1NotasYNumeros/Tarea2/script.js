// EXAMEN 1 · TAREA 2: validación con JavaScript

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    let texto = document.getElementById("num").value;
    let num = Number(texto);

    // Si no hay ningún radio marcado, querySelector devuelve null
    let radio = document.querySelector('input[name="operacion"]:checked');

    let valido = true;

    // OJO: se usa Number y no parseInt, porque parseInt("3.5") da 3 y lo daría por bueno
    if (texto.trim() == "" || !Number.isInteger(num) || num < 1) {
        alert("Escribe un número entero mayor que 0");
        valido = false;
    }

    if (radio === null) {
        alert("Elige una operación");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();
    }
}
