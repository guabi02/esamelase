const audio = document.getElementById("audio");

function detener(){

    audio.pause();
}

function pista1(){

    detener();

    audio.currentTime = 0;

    audio.play();

    setTimeout(() => {

        detener();

    }, 10000);
}

function pista2(){

    document.getElementById("info").innerHTML =
        window.PISTA;
}

function pista3(){

    detener();

    audio.currentTime = 15;

    audio.play();
}



function mostrarRespuesta(btn){

    document.getElementById("info").innerHTML =
        window.RESPUESTA;

    const img = btn.querySelector("img");

    img.src = "iconos/lverificado.png";
}
