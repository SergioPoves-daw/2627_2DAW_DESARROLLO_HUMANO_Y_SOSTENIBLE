function iniciarEfectos() {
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
    // Preparamos cada efecto una vez para poder repetirlo en cada pulsación.
    const audios = {};
    for (const id of Object.keys(sonidos)) {
        const ruta = new URL(sonidos[id], carpeta);
        const audio = new Audio(ruta.href);
        audio.preload = "auto";
        audios[id] = audio;
    }

    try {
        const guardado = localStorage.getItem(clave);
        if (guardado !== null) {
            aplicarVolumen(Number(guardado));
        }
    } catch {
        // El volumen predeterminado también funciona sin almacenamiento.
    }

    // Aplicamos el mismo volumen a todos los efectos.
    function aplicarVolumen(valor) {
        if (!Number.isFinite(valor)) {
            return;
        }
        volumen = Math.max(0, Math.min(1, valor));
        for (const audio of Object.values(audios)) {
            audio.volume = volumen;
        }
    }

    // Reiniciamos el efecto aunque todavía esté sonando.
    function reproducir(id, intensidad = 1) {
        if (!Object.hasOwn(audios, id) || volumen === 0) {
            return;
        }
        const audio = audios[id];
        audio.volume = volumen * intensidad;
        audio.currentTime = 0;
        audio.play().catch(function () {
            // Si el navegador bloquea el audio, el juego sigue funcionando.
        });
    }

    return {
        reproducir,
        obtenerVolumen() {
            return volumen;
        },
        ajustarVolumen(valor) {
            aplicarVolumen(valor);
            try {
                localStorage.setItem(clave, String(volumen));
            } catch {
                // Se conserva el ajuste durante la sesión de esta página.
            }
        }
    };
}

window.efectos = iniciarEfectos();
