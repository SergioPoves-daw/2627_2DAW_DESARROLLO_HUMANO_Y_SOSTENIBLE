const opcionesAudio = document.getElementById("opcionesAudio");
const interruptor = document.getElementById("interruptorMusica");
const iconoMusica = interruptor.querySelector("img");

const controlMusica = document.getElementById("volumenMusica");
const nivelMusica = document.getElementById("nivelMusica");
const controlEfectos = document.getElementById("volumenEfectos");
const nivelEfectos = document.getElementById("nivelEfectos");
let navegando = false;

// Damos tiempo al sonido del botón sin interferir en los clics con teclas especiales.
function pulsarEnlace(evento) {
    const enlace = evento.target.closest(
        "#ctnBotonesPrincipales a, #ctnBotonesSecundarios a"
    );

    if (
        !enlace ||
        evento.defaultPrevented ||
        evento.button !== 0 ||
        evento.ctrlKey ||
        evento.metaKey ||
        evento.shiftKey ||
        evento.altKey ||
        (enlace.target && enlace.target !== "_self") ||
        window.efectos.obtenerVolumen() === 0
    ) {
        return;
    }

    if (enlace.closest("#ctnBotonesSecundarios")) {
        window.efectos.reproducir("boton");
        return;
    }

    evento.preventDefault();

    if (navegando) {
        return;
    }
    navegando = true;

    window.efectos.reproducir("boton");

    const destino = enlace.href;
    setTimeout(function () {
        if (!window.abrirEnPantallaCompleta?.(destino)) {
            window.location.assign(destino);
        }
    }, 170);
}

// Sincronizamos el icono, el interruptor y el porcentaje de volumen.
function actualizarControlesMusica() {
    const activada = window.musica.estaActivada();

    interruptor.setAttribute("aria-checked", String(activada));
    if (activada) {
        iconoMusica.src = "img/Sonido.png";
    } else {
        iconoMusica.src = "img/sinSonido.png";
    }

    controlMusica.value = Math.round(window.musica.obtenerVolumen() * 100);
    nivelMusica.value = controlMusica.value + " %";
}

function actualizarControlesEfectos() {
    controlEfectos.value = Math.round(window.efectos.obtenerVolumen() * 100);
    nivelEfectos.value = controlEfectos.value + " %";
}

// Iniciamos la música y conectamos los controles del menú.
window.musica.reproducir("menu");
document.addEventListener("click", pulsarEnlace);

interruptor.addEventListener("click", function () {
    window.efectos.reproducir("boton");
    window.musica.alternar();
    actualizarControlesMusica();
});

controlMusica.addEventListener("input", function () {
    window.musica.ajustarVolumen(controlMusica.valueAsNumber / 100);
    actualizarControlesMusica();
});

controlEfectos.addEventListener("input", function () {
    window.efectos.ajustarVolumen(controlEfectos.valueAsNumber / 100);
    actualizarControlesEfectos();
});

for (const boton of document.querySelectorAll("[data-abrir-audio]")) {
    boton.addEventListener("click", function () {
        window.efectos.reproducir("boton");
        opcionesAudio.showModal();
    });
}

opcionesAudio.addEventListener("close", function () {
    window.efectos.reproducir("boton");
});

window.addEventListener("pageshow", function () {
    navegando = false;
});

actualizarControlesMusica();
actualizarControlesEfectos();
