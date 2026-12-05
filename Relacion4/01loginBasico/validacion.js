let formulario = document.querySelector("form");

formulario.addEventListener("submit", envio);

function envio(evento){

    // Variables con las entradas del formulario
    let id = document.getElementById("id").value;
    let pass = document.getElementById("pass").value;

    // Es valido hasta que se demuestre lo contrario
    let valido = true

    if(id === null || id.trim().length === 0){
        alert("Id invalido.");
        valido = false;
    }

    if(pass === null || pass.trim().length === 0){
        alert("Contraseña invalida.");
        valido = false;
    }

    if(!valido){
        evento.preventDefault();
    }
}