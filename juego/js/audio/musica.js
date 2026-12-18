function iniciarMusica() {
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

    // Usamos el valor guardado solo si está entre cero y uno.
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

    let ultimoVolumen = audio.volume;
    if (ultimoVolumen === 0) {
        ultimoVolumen = leerVolumen(claveUltimoVolumen, 0.30);
        if (ultimoVolumen === 0) {
            ultimoVolumen = 0.30;
        }
    }

    function estaActivada() {
        return audio.volume > 0;
    }

    // Esperamos a que termine el efecto de cierre antes de iniciar la música.
    function intentarReproducir() {
        if (pistaActual !== null && esperaInicio === null && audio.paused && estaActivada()) {
            audio.play().catch(function () {
                // El siguiente clic permite volver a intentarlo.
            });
        }
    }

    // Recuperamos el punto de la canción guardado al salir del menú.
    function restaurarPosicionMenu() {
        try {
            const valor = sessionStorage.getItem(clavePosicionMenu);
            const posicion = Number(valor);
            if (valor !== null && Number.isFinite(posicion) && posicion >= 0) {
                if (Number.isFinite(audio.duration) && audio.duration > 0) {
                    audio.currentTime = posicion % audio.duration;
                } else {
                    audio.currentTime = posicion;
                }
            }
        } catch {
            // Si no se puede recuperar la posición, la pista empieza desde el inicio.
        }
    }

    function guardarPosicionMenu() {
        if (pistaActual !== "menu") {
            return;
        }
        try {
            sessionStorage.setItem(clavePosicionMenu, String(audio.currentTime));
        } catch {
            // La navegación sigue funcionando sin almacenamiento de sesión.
        }
    }

    window.addEventListener("pagehide", guardarPosicionMenu);

    window.addEventListener("pageshow", function (evento) {
        if (!evento.persisted || pistaActual !== "menu") {
            return;
        }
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

    // Solo cambiamos el archivo cuando cambia la pista.
    function reproducir(pista, espera = 0, posicion = 0) {
        if (!Object.hasOwn(pistas, pista)) {
            return;
        }
        if (pistaActual !== pista) {
            clearTimeout(esperaInicio);
            esperaInicio = null;
            audio.pause();
            pistaActual = pista;
            audio.src = new URL(pistas[pista], carpeta).href;
            if (pista === "menu") {
                restaurarPosicionMenu();
            } else if (posicion > 0) {
                audio.currentTime = posicion;
            }

            if (espera > 0) {
                esperaInicio = setTimeout(function () {
                    esperaInicio = null;
                    intentarReproducir();
                }, espera);
            }
        }

        intentarReproducir();
    }

    function ajustarVolumen(valor) {
        if (!Number.isFinite(valor)) {
            return;
        }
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

        suspender() {
            guardarPosicionMenu();
            clearTimeout(esperaInicio);
            esperaInicio = null;
            pistaActual = null;
            audio.pause();
        },

        reproducirMapa(bienestar) {
            if (!Number.isFinite(bienestar)) {
                return;
            }
            if (bienestar > 70) {
                reproducir("verde");
            } else if (bienestar >= 40) {
                reproducir("naranja");
            } else {
                reproducir("rojo");
            }
        },

        // Guardamos la posición para reanudar la música cuando se cierre el resultado.
        reproducirFinal(color, espera) {
            const finales = { verde: "cierreVerde", naranja: "cierreNaranja", rojo: "cierreRojo" };
            if (!Object.hasOwn(finales, color)) {
                return;
            }
            if (["verde", "naranja", "rojo"].includes(pistaActual)) {
                regresoAlMapa = { pista: pistaActual, posicion: audio.currentTime };
            }
            reproducir(finales[color], espera);
        },

        volverAlMapa(color) {
            const anterior = regresoAlMapa;
            regresoAlMapa = null;
            if (anterior) {
                reproducir(anterior.pista, 0, anterior.posicion);
            } else {
                reproducir(color);
            }
        },

        // Esperamos a que haya audio disponible, con un tiempo máximo de espera.
        esperarCarga(limite) {
            if (!pistaActual || !estaActivada() || audio.readyState >= 2 || audio.error) {
                return Promise.resolve();
            }

            return new Promise(function (resolver) {
                function terminar() {
                    clearTimeout(temporizador);
                    audio.removeEventListener("loadeddata", terminar);
                    audio.removeEventListener("error", terminar);
                    resolver();
                }
                const temporizador = setTimeout(terminar, limite);
                audio.addEventListener("loadeddata", terminar);
                audio.addEventListener("error", terminar);
            });
        },

        obtenerVolumen() {
            return audio.volume;
        },
        ajustarVolumen,
        estaActivada,

        // Al quitar el silencio recuperamos el último volumen que se escuchaba.
        alternar() {
            if (estaActivada()) {
                ajustarVolumen(0);
            } else {
                ajustarVolumen(ultimoVolumen);
            }
        }
    };
}

window.musica = iniciarMusica();
