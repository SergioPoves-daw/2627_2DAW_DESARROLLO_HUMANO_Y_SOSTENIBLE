(() => {
    const raiz = document.documentElement;
    raiz.classList.add("carga-juego-activa");

    function mostrarJuego() {
        clearTimeout(limite);
        raiz.classList.remove("carga-juego-activa");
    }

    // Si algún recurso falla o tarda demasiado, el juego sigue disponible.
    const limite = setTimeout(mostrarJuego, 4200);

    function esperarImagen(imagen) {
        if (typeof imagen.decode === "function") return imagen.decode();
        if (imagen.complete) return Promise.resolve();

        return new Promise(resolver => {
            const finalizar = () => {
                imagen.removeEventListener("load", finalizar);
                imagen.removeEventListener("error", finalizar);
                resolver();
            };
            imagen.addEventListener("load", finalizar);
            imagen.addEventListener("error", finalizar);
        });
    }

    function fondosDelJuego() {
        const fondos = getComputedStyle(document.body).backgroundImage;
        return Array.from(fondos.matchAll(/url\(["']?([^"')]+)["']?\)/g), ([, ruta]) => {
            const imagen = new Image();
            imagen.src = ruta;
            return esperarImagen(imagen);
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        if (!raiz.classList.contains("carga-juego-activa")) return;

        const imagenes = Array.from(document.images)
            .filter(imagen => imagen.loading !== "lazy" && !imagen.closest("dialog"))
            .map(esperarImagen);
        const partida = typeof controladorMapa === "undefined"
            ? Promise.resolve()
            : controladorMapa.cargaJuego;
        const partidasGuardadas = typeof controladorPartidas === "undefined"
            ? undefined
            : controladorPartidas.cargaPartidas;
        const musica = Promise.resolve(partida).then(() => window.musica?.esperarCarga(1500));

        Promise.allSettled([
            document.fonts?.ready,
            partida,
            partidasGuardadas,
            musica,
            ...imagenes,
            ...fondosDelJuego()
        ]).then(mostrarJuego);
    }, { once: true });
})();
