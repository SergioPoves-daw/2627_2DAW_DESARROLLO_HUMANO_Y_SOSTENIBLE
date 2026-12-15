(() => {
    const boton = document.querySelector("[data-pantalla-completa]");
    const aviso = document.getElementById("mensajePantallaCompleta");
    const raiz = document.documentElement;
    let temporizador;

    const pantallaActiva = () => Boolean(document.fullscreenElement || document.webkitFullscreenElement);

    function sincronizar() {
        boton.setAttribute("aria-pressed", String(pantallaActiva()));
    }

    function mostrarAviso(mensaje) {
        clearTimeout(temporizador);
        aviso.textContent = mensaje;
        aviso.hidden = false;
        temporizador = setTimeout(() => {
            aviso.hidden = true;
        }, 5000);
    }

    boton.addEventListener("pointerdown", () => boton.classList.add("pulsado"));
    window.addEventListener("pointerup", () => boton.classList.remove("pulsado"));
    window.addEventListener("pointercancel", () => boton.classList.remove("pulsado"));

    boton.addEventListener("click", async evento => {
        evento.stopPropagation();

        try {
            if (pantallaActiva()) {
                const salir = document.exitFullscreen || document.webkitExitFullscreen;
                await salir.call(document);
            } else {
                const entrar = document.fullscreenEnabled
                    ? raiz.requestFullscreen
                    : document.webkitFullscreenEnabled
                        ? raiz.webkitRequestFullscreen
                        : null;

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
    });

    document.addEventListener("fullscreenchange", sincronizar);
    document.addEventListener("webkitfullscreenchange", sincronizar);
    sincronizar();
})();
