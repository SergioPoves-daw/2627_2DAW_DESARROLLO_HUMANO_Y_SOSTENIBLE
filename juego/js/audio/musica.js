window.musica = (() => {
    const carpeta = new URL("archivos/", document.currentScript.src);

    const pistas = {
        menu: "Impacto Global - Horizonte común (menú).wav",
        verde: "Impacto Global - El mapa florece (mapa verde).wav",
        naranja: "Impacto Global - Equilibrio incierto (mapa naranja).wav",
        rojo: "Impacto Global - Punto crítico (mapa rojo).wav",
        cierreVerde: "Impacto Global - Cierre verde.opus",
        cierreNaranja: "Impacto Global - Cierre naranja.opus",
        cierreRojo: "Impacto Global - Cierre rojo.opus"
    };

    const claveVolumen = "impactoGlobal.volumenMusica";
    const claveUltimoVolumen = "impactoGlobal.ultimoVolumenMusica";
    const clavePosicionMenu = "impactoGlobal.posicionMusicaMenu";
    const audio = new Audio();

    audio.loop = true;
    audio.preload = "auto";

    let pistaActual = null;
    let esperaInicio = null;
    let regresoAlMapa = null;

    function leerVolumen(clave, predeterminado) {
        try {
            const guardado = localStorage.getItem(clave);

            if (guardado !== null) {
                const valor = Number(guardado);

                if (Number.isFinite(valor) && valor >= 0 && valor <= 1) {
                    return valor;
                }
            }
        } catch {
            // El almacenamiento puede estar desactivado.
        }

        return predeterminado;
    }

    audio.volume = leerVolumen(claveVolumen, 0.30);

    let ultimoVolumen = audio.volume
        || leerVolumen(claveUltimoVolumen, 0.30)
        || 0.30;

    function estaActivada() {
        return audio.volume > 0;
    }

    function intentarReproducir() {
        if (pistaActual !== null && esperaInicio === null && audio.paused && estaActivada()) {
            audio.play().catch(() => {
                // Si el navegador bloquea el inicio, se reintenta al pulsar.
            });
        }
    }

    function restaurarPosicionMenu() {
        try {
            const valor = sessionStorage.getItem(clavePosicionMenu);
            const posicion = Number(valor);
            if (valor !== null && Number.isFinite(posicion) && posicion >= 0) {
                audio.currentTime = Number.isFinite(audio.duration) && audio.duration > 0
                    ? posicion % audio.duration
                    : posicion;
            }
        } catch {
            // Si no se puede recuperar la posición, la pista empieza desde el inicio.
        }
    }

    window.addEventListener("pagehide", () => {
        if (pistaActual !== "menu") return;
        try {
            sessionStorage.setItem(clavePosicionMenu, String(audio.currentTime));
        } catch {
            // La navegación sigue funcionando sin almacenamiento de sesión.
        }
    });

    window.addEventListener("pageshow", evento => {
        if (!evento.persisted || pistaActual !== "menu") return;
        restaurarPosicionMenu();
        audio.volume = leerVolumen(claveVolumen, audio.volume);
        if (estaActivada()) {
            ultimoVolumen = audio.volume;
            intentarReproducir();
        } else {
            audio.pause();
        }
    });

    document.addEventListener("click", intentarReproducir);

    function reproducir(pista, espera = 0, posicion = 0) {
        if (!Object.hasOwn(pistas, pista)) return;

        if (pistaActual !== pista) {
            clearTimeout(esperaInicio);
            esperaInicio = null;
            audio.pause();
            pistaActual = pista;
            audio.src = new URL(pistas[pista], carpeta).href;
            if (pista === "menu") restaurarPosicionMenu();
            else if (posicion > 0) audio.currentTime = posicion;

            if (espera > 0) {
                esperaInicio = setTimeout(() => {
                    esperaInicio = null;
                    intentarReproducir();
                }, espera);
            }
        }

        intentarReproducir();
    }

    function ajustarVolumen(valor) {
        if (!Number.isFinite(valor)) return;

        audio.volume = Math.max(0, Math.min(1, valor));

        if (estaActivada()) {
            ultimoVolumen = audio.volume;
            intentarReproducir();
        } else {
            audio.pause();
        }

        try {
            localStorage.setItem(claveVolumen, String(audio.volume));
            localStorage.setItem(claveUltimoVolumen, String(ultimoVolumen));
        } catch {
            // El ajuste sigue activo en esta página.
        }
    }

    return {
        reproducir,

        reproducirMapa(bienestar) {
            if (!Number.isFinite(bienestar)) return;

            reproducir(
                bienestar > 70 ? "verde" : bienestar >= 40 ? "naranja" : "rojo"
            );
        },

        reproducirFinal(color, espera) {
            const finales = { verde: "cierreVerde", naranja: "cierreNaranja", rojo: "cierreRojo" };
            if (!Object.hasOwn(finales, color)) return;

            if (["verde", "naranja", "rojo"].includes(pistaActual)) {
                regresoAlMapa = { pista: pistaActual, posicion: audio.currentTime };
            }
            reproducir(finales[color], espera);
        },

        volverAlMapa(color) {
            const anterior = regresoAlMapa;
            regresoAlMapa = null;
            reproducir(anterior?.pista ?? color, 0, anterior?.posicion ?? 0);
        },

        esperarCarga(limite) {
            if (!pistaActual || !estaActivada() || audio.readyState >= 2 || audio.error) {
                return Promise.resolve();
            }

            return new Promise(resolver => {
                const terminar = () => {
                    clearTimeout(temporizador);
                    audio.removeEventListener("loadeddata", terminar);
                    audio.removeEventListener("error", terminar);
                    resolver();
                };
                const temporizador = setTimeout(terminar, limite);
                audio.addEventListener("loadeddata", terminar);
                audio.addEventListener("error", terminar);
            });
        },

        obtenerVolumen: () => audio.volume,
        ajustarVolumen,
        estaActivada,

        alternar() {
            ajustarVolumen(estaActivada() ? 0 : ultimoVolumen);
        }
    };
})();