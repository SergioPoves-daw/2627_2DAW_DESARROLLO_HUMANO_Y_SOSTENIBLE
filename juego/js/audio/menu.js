window.musica.reproducir("menu");

let navegando = false;

document.addEventListener("click", evento => {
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

    if (navegando) return;
    navegando = true;

    window.efectos.reproducir("boton");

    const destino = enlace.href;
    setTimeout(() => window.location.assign(destino), 170);
});

const opcionesAudio = document.getElementById("opcionesAudio");
const interruptor = document.getElementById("interruptorMusica");
const iconoMusica = interruptor.querySelector("img");

const controlMusica = document.getElementById("volumenMusica");
const nivelMusica = document.getElementById("nivelMusica");
const controlEfectos = document.getElementById("volumenEfectos");
const nivelEfectos = document.getElementById("nivelEfectos");

function actualizarControlesMusica() {
    const activada = window.musica.estaActivada();

    interruptor.setAttribute("aria-checked", String(activada));
    iconoMusica.src = activada ? "img/Sonido.png" : "img/sinSonido.png";

    controlMusica.value = Math.round(window.musica.obtenerVolumen() * 100);
    nivelMusica.value = controlMusica.value + " %";
}

function actualizarControlesEfectos() {
    controlEfectos.value = Math.round(window.efectos.obtenerVolumen() * 100);
    nivelEfectos.value = controlEfectos.value + " %";
}

interruptor.addEventListener("click", () => {
    window.efectos.reproducir("boton");
    window.musica.alternar();
    actualizarControlesMusica();
});

controlMusica.addEventListener("input", () => {
    window.musica.ajustarVolumen(controlMusica.valueAsNumber / 100);
    actualizarControlesMusica();
});

controlEfectos.addEventListener("input", () => {
    window.efectos.ajustarVolumen(controlEfectos.valueAsNumber / 100);
    actualizarControlesEfectos();
});

for (const boton of document.querySelectorAll("[data-abrir-audio]")) {
    boton.addEventListener("click", () => {
        window.efectos.reproducir("boton");
        opcionesAudio.showModal();
    });
}

opcionesAudio.addEventListener("close", () => {
    window.efectos.reproducir("boton");
});

window.addEventListener("pageshow", () => {
    navegando = false;
});

actualizarControlesMusica();
actualizarControlesEfectos();