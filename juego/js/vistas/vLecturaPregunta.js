export class vLecturaPregunta {
    constructor(tarjeta) {
        this.tarjeta = tarjeta;
        this.enunciado = tarjeta.querySelector("#enunciadoPregunta");
        this.respuestas = tarjeta.querySelector("#respuestasMapa");

        this.boton = document.createElement("button");
        this.boton.type = "button";
        this.boton.className = "botonLectura";
        this.boton.hidden = true;
        this.mostrarLecturaActiva(false);
        this.respuestas.before(this.boton);
    }

    obtenerTexto() {
        if (!this.tarjeta.classList.contains("visible")) return "";

        const enunciado = this.enunciado.textContent.trim();
        // INFORME REGIONAL. Lee únicamente opciones de respuesta, aunque el informe comparta su estilo.
        const opciones = Array.from(
            this.respuestas.querySelectorAll(".respuestaCaja[data-opcion]:not(:disabled)")
        );
        if (!enunciado || opciones.length === 0) return "";

        const textos = opciones.map(boton =>
            boton.textContent.trim().replace(/^([A-Z])\.\s*/, "Opción $1. ")
        );

        return [enunciado, ...textos].join("\n");
    }

    mostrarLecturaActiva(activa) {
        this.boton.textContent = activa ? "Detener lectura" : "Escuchar pregunta";
    }
}
