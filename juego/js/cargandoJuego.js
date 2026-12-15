function iniciarCargaJuego() {
    const raiz = document.documentElement;
    raiz.classList.add("carga-juego-activa");

    function mostrarJuego() {
        clearTimeout(limite);
        raiz.classList.remove("carga-juego-activa");
    }

    // Si algún recurso falla o tarda demasiado, el juego sigue disponible.
    const limite = setTimeout(mostrarJuego, 4200);

    // Esperamos a que la imagen esté lista, incluso en navegadores sin decode.
    function esperarImagen(imagen) {
        if (typeof imagen.decode === "function") {
            return imagen.decode();
        }
        if (imagen.complete) {
            return Promise.resolve();
        }
        return new Promise(function (resolver) {
            function finalizar() {
                imagen.removeEventListener("load", finalizar);
                imagen.removeEventListener("error", finalizar);
                resolver();
            }
            imagen.addEventListener("load", finalizar);
            imagen.addEventListener("error", finalizar);
        });
    }

    // Buscamos también las imágenes de fondo que se cargan desde el CSS.
    function fondosDelJuego() {
        const fondos = getComputedStyle(document.body).backgroundImage;
        const cargas = [];
        const rutas = fondos.matchAll(/url\(["']?([^"')]+)["']?\)/g);
        for (const coincidencia of rutas) {
            const imagen = new Image();
            imagen.src = coincidencia[1];
            cargas.push(esperarImagen(imagen));
        }
        return cargas;
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (!raiz.classList.contains("carga-juego-activa")) {
            return;
        }
        const cargas = [];
        for (const imagen of document.images) {
            if (imagen.loading !== "lazy" && !imagen.closest("dialog")) {
                cargas.push(esperarImagen(imagen));
            }
        }

        let partida = Promise.resolve();
        if (typeof controladorMapa !== "undefined") {
            partida = controladorMapa.cargaJuego;
            cargas.push(partida);
        }
        if (typeof controladorPartidas !== "undefined") {
            cargas.push(controladorPartidas.cargaPartidas);
        }
        if (document.fonts) {
            cargas.push(document.fonts.ready);
        }

        // La pista del mapa se elige al recibir el bienestar de la partida.
        const musica = Promise.resolve(partida).then(function () {
            if (window.musica) {
                return window.musica.esperarCarga(1500);
            }
        });
        cargas.push(musica);
        for (const fondo of fondosDelJuego()) {
            cargas.push(fondo);
        }

        Promise.allSettled(cargas).then(mostrarJuego);
    }, { once: true });
}

iniciarCargaJuego();
