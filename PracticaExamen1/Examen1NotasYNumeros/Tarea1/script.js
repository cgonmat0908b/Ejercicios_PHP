// EXAMEN 1 · TAREA 1: validación del formulario con JavaScript

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    // Valores del formulario (OJO: .value SIEMPRE es un texto, aunque el input sea number)
    let nombre = document.getElementById("nombre").value;
    let email = document.getElementById("email").value;
    let nota1 = document.getElementById("nota1").value;
    let nota2 = document.getElementById("nota2").value;
    let nota3 = document.getElementById("nota3").value;
    let faltas = document.getElementById("faltas").value;

    // Si alguna comprobación falla se pone a false y no se envía el formulario
    let valido = true;

    // Nombre: que no esté vacío (trim quita los espacios)
    if (nombre.trim() == "") {
        alert("El nombre es obligatorio");
        valido = false;
    }

    // Email: con una expresión regular
    let patronEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!patronEmail.test(email)) {
        alert("El email no es válido");
        valido = false;
    }

    // Notas: las tres entre 0 y 10
    if (!notaValida(nota1) || !notaValida(nota2) || !notaValida(nota3)) {
        alert("Las notas deben ser números entre 0 y 10");
        valido = false;
    }

    // Faltas: número entero mayor o igual que 0
    let numFaltas = Number(faltas);
    if (faltas.trim() == "" || !Number.isInteger(numFaltas) || numFaltas < 0) {
        alert("Las faltas deben ser un número entero mayor o igual que 0");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();   // cancela el envío
    }
}

function notaValida(texto) {
    // OJO: Number("") devuelve 0 (no NaN), por eso primero se comprueba que no esté vacío
    let nota = Number(texto);
    return texto.trim() != "" && !isNaN(nota) && nota >= 0 && nota <= 10;
}
