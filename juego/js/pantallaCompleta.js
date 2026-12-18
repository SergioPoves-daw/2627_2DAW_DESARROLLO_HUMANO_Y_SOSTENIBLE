function iniciarPantallaCompleta() {
    const boton = document.querySelector("[data-pantalla-completa]");
    const aviso = document.getElementById("mensajePantallaCompleta");
    const dentroDelJuego = window.frameElement?.id === "marcoPantallaCompleta";
    const documentoCompleto = dentroDelJuego ? window.parent.document : document;
    const raiz = documentoCompleto.documentElement;
    const pantallas = ["index.php", "continuar.html", "mapa.html", "guia.html", "ranking.php"];
    let marco;
    let temporizador;

    function pantallaActiva() {
        return Boolean(documentoCompleto.fullscreenElement || documentoCompleto.webkitFullscreenElement);
    }

    function sincronizar() {
        const activa = String(pantallaActiva());
        boton.setAttribute("aria-pressed", activa);
        marco?.contentDocument?.querySelector("[data-pantalla-completa]")?.setAttribute("aria-pressed", activa);
    }

    // El documento exterior conserva el modo completo mientras navega el marco.
    function abrirEnPantallaCompleta(destino) {
        if (dentroDelJuego || marco || !pantallaActiva() ||
            !window.matchMedia("(any-pointer: coarse)").matches) {
            return false;
        }

        const url = new URL(destino, location.href);
        const carpeta = new URL("./", location.href);
        if (url.origin !== carpeta.origin ||
            !pantallas.some(pantalla => carpeta.pathname + pantalla === url.pathname)) {
            return false;
        }

        window.musica?.suspender();
        marco = document.createElement("iframe");
        marco.id = "marcoPantallaCompleta";
        marco.title = "Impacto Global";
        marco.src = url.href;
        marco.addEventListener("load", sincronizar);
        for (const elemento of document.body.children) {
            elemento.inert = true;
        }
        document.body.append(marco);
        marco.focus();
        return true;
    }

    window.abrirEnPantallaCompleta = abrirEnPantallaCompleta;

    document.addEventListener("click", function (evento) {
        const enlace = evento.target.closest("a[href]");
        if (!enlace || evento.defaultPrevented || evento.button !== 0 ||
            evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey ||
            enlace.hasAttribute("download") || (enlace.target && enlace.target !== "_self")) {
            return;
        }
        if (abrirEnPantallaCompleta(enlace.href)) {
            evento.preventDefault();
        }
    });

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
                const salir = documentoCompleto.exitFullscreen || documentoCompleto.webkitExitFullscreen;
                await salir.call(documentoCompleto);
            } else {
                let entrar;
                if (documentoCompleto.fullscreenEnabled) {
                    entrar = raiz.requestFullscreen;
                } else if (documentoCompleto.webkitFullscreenEnabled) {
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
    if (!dentroDelJuego) {
        document.addEventListener("fullscreenchange", sincronizar);
        document.addEventListener("webkitfullscreenchange", sincronizar);
    }
    sincronizar();
}

iniciarPantallaCompleta();
