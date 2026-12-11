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

    leer(texto, alTerminar) {
        this.detener();

        const locucion = new SpeechSynthesisUtterance(texto);
        locucion.lang = "es-ES";
        const voz = this.motor.getVoices().find(voz => voz.name === "Google español");
        if (voz) locucion.voice = voz;
        locucion.rate = 0.95;

        const terminar = () => {
            if (this.locucion !== locucion) return;
            this.locucion = null;
            alTerminar();
        };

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
        if (!this.estaLeyendo()) return;
        this.locucion = null;
        this.motor.cancel();
    }
}
