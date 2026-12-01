// EXAMEN 2 · TAREA 1: validación del pedido con JavaScript

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    let cliente = document.getElementById("cliente").value;
    let formaEnvio = document.getElementById("envio").value;

    // querySelectorAll devuelve TODOS los checkbox marcados; .length dice cuántos hay
    let marcados = document.querySelectorAll('input[name="productos[]"]:checked');

    let valido = true;

    if (cliente.trim() == "") {
        alert("Escribe el nombre del cliente");
        valido = false;
    }

    if (marcados.length == 0) {
        alert("Elige al menos un producto");
        valido = false;
    }

    // Si se deja "Selecciona forma de envío", el valor es ""
    if (formaEnvio == "") {
        alert("Elige una forma de envío");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();
    }
}
