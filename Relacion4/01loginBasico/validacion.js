function envio(){

    // Variables con las entradas del formulario
    let id = document.getElementById("id").value;
    let pass = document.getElementById("pass").value;

    // Es valido hasta que se demuestre lo contrario
    let valido = true;

    if(id.trim().length === 0){
        marcarError("id");                 // CAMBIO (línea 11)
        valido = false;
    }

    if(pass.trim().length === 0){
        marcarError("pass");               // CAMBIO (línea 16)
        valido = false;
    }

    return valido;
}


document.addEventListener("DOMContentLoaded",function(){
    document.getElementById("login").addEventListener("submit",function(event){
        let valido = envio();
        if(!valido){
            event.preventDefault();
        }
    });

    // CAMBIO (líneas 43-49): movidos dentro del DOMContentLoaded
    document.getElementById("id").addEventListener("change",function(){
        quitarError("id");                 // CAMBIO (línea 44)
    });

    document.getElementById("pass").addEventListener("change",function(){
        quitarError("pass");               // CAMBIO (línea 48)
    });
});

function marcarError(identificador){
    document.getElementById(identificador + 'Help').style.visibility = "visible";   // CAMBIO (línea 34)
    document.getElementById(identificador).style.borderColor="red";
}

function quitarError(identificador){
    document.getElementById(identificador + 'Help').style.visibility = "hidden";    // CAMBIO (línea 39)
    document.getElementById(identificador).style.borderColor="white";
}