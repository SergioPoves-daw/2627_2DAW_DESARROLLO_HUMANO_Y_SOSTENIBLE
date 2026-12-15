import { mLecturaPregunta } from "../modelos/mLecturaPregunta.js";
import { vLecturaPregunta } from "../vistas/vLecturaPregunta.js";

class cLecturaPregunta {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;

        this.vista.boton.addEventListener("click", this.alternar.bind(this));

        const observador = new MutationObserver(this.actualizar.bind(this));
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

        window.addEventListener("pagehide", this.detener.bind(this));
        this.actualizar();
    }

    // Al cambiar la pregunta detenemos la lectura de la anterior.
    actualizar() {
        this.detener();
        this.vista.boton.hidden = !this.vista.obtenerTexto();
    }

    // El mismo botón inicia o interrumpe la lectura.
    alternar() {
        if (this.modelo.estaLeyendo()) {
            this.detener();
            return;
        }

        const texto = this.vista.obtenerTexto();
        if (!texto) {
            return;
        }
        this.vista.mostrarLecturaActiva(true);
        const vista = this.vista;
        this.modelo.leer(texto, function () {
            vista.mostrarLecturaActiva(false);
        });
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
