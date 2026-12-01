// MODELO 6: validación del formulario de registro

let formulario = document.querySelector("form");
formulario.addEventListener("submit", envio);

function envio(evento) {

    // Valores de los campos (siempre texto)
    let usuario = document.getElementById("usuario").value;
    let correo = document.getElementById("correo").value;
    let edad = document.getElementById("edad").value;
    let condiciones = document.getElementById("condiciones").checked;   // true o false

    let valido = true;

    // Usuario: entre 3 y 15 caracteres
    if (usuario.trim().length < 3 || usuario.trim().length > 15) {
        alert("El usuario debe tener entre 3 y 15 caracteres");
        valido = false;
    }

    // Email: expresión regular
    let patronEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!patronEmail.test(correo)) {
        alert("El email no es válido");
        valido = false;
    }

    // Edad: entero entre 18 y 99 (OJO: Number("") es 0, por eso se mira antes que no esté vacío)
    let numEdad = Number(edad);
    if (edad.trim() == "" || !Number.isInteger(numEdad) || numEdad < 18 || numEdad > 99) {
        alert("La edad debe ser un número entero entre 18 y 99");
        valido = false;
    }

    // Checkbox
    if (!condiciones) {
        alert("Tienes que aceptar las condiciones");
        valido = false;
    }

    if (!valido) {
        evento.preventDefault();
    }
}
