import { mLecturaPregunta } from "../modelos/mLecturaPregunta.js";
import { vLecturaPregunta } from "../vistas/vLecturaPregunta.js";

class cLecturaPregunta {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;

        this.vista.boton.addEventListener("click", () => this.alternar());

        const observador = new MutationObserver(() => this.actualizar());
        observador.observe(this.vista.tarjeta, {
            attributes: true,
            attributeFilter: ["class"]
        });
        observador.observe(this.vista.enunciado, {
            childList: true,
            characterData: true,
            subtree: true
        });
        observador.observe(this.vista.respuestas, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ["disabled"]
        });

        window.addEventListener("pagehide", () => this.detener());
        this.actualizar();
    }

    actualizar() {
        this.detener();
        this.vista.boton.hidden = !this.vista.obtenerTexto();
    }

    alternar() {
        if (this.modelo.estaLeyendo()) {
            this.detener();
            return;
        }

        const texto = this.vista.obtenerTexto();
        if (!texto) return;

        this.vista.mostrarLecturaActiva(true);
        this.modelo.leer(texto, () => this.vista.mostrarLecturaActiva(false));
    }

    detener() {
        this.modelo.detener();
        this.vista.mostrarLecturaActiva(false);
    }
}

const tarjeta = document.getElementById("tarjetaPregunta");
const modelo = new mLecturaPregunta();

if (tarjeta && modelo.disponible()) {
    new cLecturaPregunta(modelo, new vLecturaPregunta(tarjeta));
}
