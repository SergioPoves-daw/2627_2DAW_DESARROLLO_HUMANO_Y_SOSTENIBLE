export class mLecturaPregunta {
    constructor() {
        this.motor = window.speechSynthesis;
        this.locucion = null;
    }

    disponible() {
        return Boolean(this.motor) && "SpeechSynthesisUtterance" in window;
    }

    estaLeyendo() {
        return this.locucion !== null;
    }

    // Usamos la voz española si está instalada en el navegador.
    leer(texto, alTerminar) {
        this.detener();

        const locucion = new SpeechSynthesisUtterance(texto);
        locucion.lang = "es-ES";
        for (const voz of this.motor.getVoices()) {
            if (voz.name === "Google español") {
                locucion.voice = voz;
                break;
            }
        }
        locucion.rate = 0.95;

        const modelo = this;
        function terminar() {
            // Si ya se está leyendo otra pregunta, su botón debe seguir activo.
            if (modelo.locucion !== locucion) {
                return;
            }
            modelo.locucion = null;
            alTerminar();
        }

        locucion.onend = terminar;
        locucion.onerror = terminar;
        this.locucion = locucion;
        try {
            this.motor.speak(locucion);
        } catch {
            terminar();
        }
    }

    detener() {
        if (!this.estaLeyendo()) {
            return;
        }
        this.locucion = null;
        this.motor.cancel();
    }
}
