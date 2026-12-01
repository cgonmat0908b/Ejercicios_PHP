// EXAMEN 3 · TAREA 1: validación con JavaScript

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    let texto = document.getElementById("texto").value;
    let radio = document.querySelector('input[name="formato"]:checked');

    let valido = true;

    // Solo letras sin tildes y espacios (y que no esté vacío)
    let patron = /^[a-zA-Z ]+$/;
    if (texto.trim() == "" || !patron.test(texto.trim())) {
        alert("Escribe un texto solo con letras sin tildes y espacios");
        valido = false;
    }

    if (radio === null) {
        alert("Elige mayúsculas o minúsculas");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();
    }
}
