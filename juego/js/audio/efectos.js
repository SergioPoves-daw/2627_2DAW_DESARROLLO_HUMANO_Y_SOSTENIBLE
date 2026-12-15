window.efectos = (() => {
    const carpeta = new URL("archivos/", document.currentScript.src);
    const sonidos = {
        boton: "Impacto Global - Pulsacion de boton.wav",
        tarjeta: "Impacto Global - Deslizamiento de tarjeta.wav",
        region: "Impacto Global - Seleccion de region.wav",
        respuesta: "Impacto Global - Pulsacion de respuesta.wav",
        naranja: "Impacto Global - Resultado naranja.wav",
        verde: "Impacto Global - Resultado verde.wav",
        rojo: "Impacto Global - Resultado rojo.wav",
        finalVerde: "Impacto Global - Final verde.wav",
        finalNaranja: "Impacto Global - Final naranja.wav",
        finalRojo: "Impacto Global - Final rojo.wav"
    };
    const clave = "impactoGlobal.volumenEfectos";
    let volumen = 0.65;
    const audios = Object.fromEntries(Object.entries(sonidos).map(([id, archivo]) => {
        const audio = new Audio(new URL(archivo, carpeta).href);
        audio.preload = "auto";
        return [id, audio];
    }));

    try {
        const guardado = localStorage.getItem(clave);
        if (guardado !== null) aplicarVolumen(Number(guardado));
    } catch {
        // El volumen predeterminado también funciona sin almacenamiento.
    }

    function aplicarVolumen(valor) {
        if (!Number.isFinite(valor)) return;
        volumen = Math.max(0, Math.min(1, valor));
        for (const audio of Object.values(audios)) audio.volume = volumen;
    }

    function reproducir(id) {
        if (!Object.hasOwn(audios, id) || volumen === 0) return;
        const audio = audios[id];
        audio.volume = volumen;
        audio.currentTime = 0;
        audio.play().catch(() => {});
    }

    return {
        reproducir,
        obtenerVolumen: () => volumen,
        ajustarVolumen(valor) {
            aplicarVolumen(valor);
            try {
                localStorage.setItem(clave, String(volumen));
            } catch {
                // Se conserva el ajuste durante la sesión de esta página.
            }
        }
    };
})();
