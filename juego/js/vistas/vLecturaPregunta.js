export class vLecturaPregunta {
    constructor(tarjeta) {
        this.tarjeta = tarjeta;
        this.enunciado = tarjeta.querySelector("#enunciadoPregunta");
        this.titulo = tarjeta.querySelector("#tituloPregunta");
        this.respuestas = tarjeta.querySelector("#respuestasMapa");

        this.boton = document.createElement("button");
        this.boton.type = "button";
        this.boton.className = "botonLectura";
        this.boton.hidden = true;
        this.mostrarLecturaActiva(false);
        this.respuestas.before(this.boton);
    }

    // Leemos solo las respuestas disponibles de la tarjeta visible.
    obtenerTexto() {
        if (!this.tarjeta.classList.contains("visible")) {
            return "";
        }
        const enunciado = this.enunciado.textContent.trim();

        const opciones = this.respuestas.querySelectorAll(".respuestaCaja[data-opcion]:not(:disabled)");
        if (!enunciado) return "";
        if (this.enunciado.hasAttribute("data-resumen")) {
            return this.titulo.textContent.trim() + ". " + enunciado;
        }
        if (opciones.length === 0) return "";
        const textos = [enunciado];
        for (const boton of opciones) {
            const texto = boton.textContent.trim();
            textos.push(texto.replace(/^([A-Z])\.\s*/, "Opción $1. "));
        }
        return textos.join("\n");
    }

    mostrarLecturaActiva(activa) {
        if (activa) {
            this.boton.textContent = "Detener lectura";
        } else {
            this.boton.textContent = this.enunciado.hasAttribute("data-resumen")
                ? "Escuchar resumen" : "Escuchar pregunta";
        }
    }
}
