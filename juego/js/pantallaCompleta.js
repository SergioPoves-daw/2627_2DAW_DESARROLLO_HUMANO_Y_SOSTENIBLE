function iniciarPantallaCompleta() {
    const boton = document.querySelector("[data-pantalla-completa]");
    const aviso = document.getElementById("mensajePantallaCompleta");
    const raiz = document.documentElement;
    let temporizador;

    function pantallaActiva() {
        return Boolean(document.fullscreenElement || document.webkitFullscreenElement);
    }

    function sincronizar() {
        boton.setAttribute("aria-pressed", String(pantallaActiva()));
    }

    function mostrarAviso(mensaje) {
        clearTimeout(temporizador);
        aviso.textContent = mensaje;
        aviso.hidden = false;
        temporizador = setTimeout(function () {
            aviso.hidden = true;
        }, 5000);
    }

    function soltarBoton() {
        boton.classList.remove("pulsado");
    }

    // Algunos navegadores usan los métodos de pantalla completa de WebKit.
    async function cambiarPantalla(evento) {
        evento.stopPropagation();

        try {
            if (pantallaActiva()) {
                const salir = document.exitFullscreen || document.webkitExitFullscreen;
                await salir.call(document);
            } else {
                let entrar;
                if (document.fullscreenEnabled) {
                    entrar = raiz.requestFullscreen;
                } else if (document.webkitFullscreenEnabled) {
                    entrar = raiz.webkitRequestFullscreen;
                }

                if (!entrar) {
                    mostrarAviso("Este navegador no permite abrir el juego en pantalla completa.");
                    return;
                }

                await entrar.call(raiz);
            }
            aviso.hidden = true;
        } catch {
            mostrarAviso("No se pudo cambiar el modo de pantalla completa.");
        }
    }

    boton.addEventListener("pointerdown", function () {
        boton.classList.add("pulsado");
    });
    window.addEventListener("pointerup", soltarBoton);
    window.addEventListener("pointercancel", soltarBoton);
    boton.addEventListener("click", cambiarPantalla);
    document.addEventListener("fullscreenchange", sincronizar);
    document.addEventListener("webkitfullscreenchange", sincronizar);
    sincronizar();
}

iniciarPantallaCompleta();
