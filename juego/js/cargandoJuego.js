function iniciarCargaJuego() {
    const raiz = document.documentElement; // Selecciona el <html>
    raiz.classList.add("carga-juego-activa"); // Le aplica esta clase

    function mostrarJuego() { // Se ejecuta cuando termina la carga o cuando pasan los 4,2 segundos
        clearTimeout(limite); // Cancelar temporizador
        raiz.classList.remove("carga-juego-activa"); // Elimina la clase una vez cargada
    }

    // Si algún recurso falla o tarda demasiado, el juego sigue disponible.
    // Si el juego tarda mucho en cargar, se mostrará igualmente a los 4,2 segundos
    const limite = setTimeout(mostrarJuego, 4200);

    // Esperamos a que la imagen esté lista, incluso en navegadores sin decode.
    function esperarImagen(imagen) {
        if (typeof imagen.decode === "function") { // Verificar que exista la función decode
            return imagen.decode(); // Si existe la imagen descargada y decodificada, devuelve la promesa
        }
        if (imagen.complete) { // Si ya ha cargado
            return Promise.resolve(); // Devuelve la promesa resuelta
        }
        return new Promise(function (resolver) { // resolver indica si la promesa ha terminado
            function finalizar() {
                imagen.removeEventListener("load", finalizar); // Elimina el evento "load"
                imagen.removeEventListener("error", finalizar); // Elimina el evento "error"
                resolver(); // Resuelve la promesa
            }
            imagen.addEventListener("load", finalizar); // "load" si la imagen carga correctamente
            imagen.addEventListener("error", finalizar); // "error" si la imagen falla al cargar
        });
    }

    // Buscamos también las imágenes de fondo que se cargan desde el CSS.
    function fondosDelJuego() {
        // Selecciona el body, obtiene su CSS aplicado y el valor de background image (url("fondo1.jpg") por ejemplo)
        const fondos = getComputedStyle(document.body).backgroundImage;
        const cargas = [];

        // Extrae todas las URLs que encuentre dentro de fondos
        const rutas = fondos.matchAll(/url\(["']?([^"')]+)["']?\)/g);
        for (const coincidencia of rutas) { // Recorre todas las rutas
            const imagen = new Image(); // Crea el objeto de la imagen
            imagen.src = coincidencia[1]; // Establece su dirección y la carga
            cargas.push(esperarImagen(imagen)); // Guardar promesa
        }
        return cargas;
    }

    // DOMContentLoaded se ejecuta cuando la página ha terminado de cargar
    document.addEventListener("DOMContentLoaded", function () {
        if (!raiz.classList.contains("carga-juego-activa")) { // Si <html> no tiene esta clase, sale de la función (termina la pantalla de carga)
            return;
        }
        const cargas = [];

        // Recorrer todas las imágenes
        for (const imagen of document.images) {
            // Excluye imágenes con carga diferida y las que están dentro de un <dialog>
            if (imagen.loading !== "lazy" && !imagen.closest("dialog")) {
                cargas.push(esperarImagen(imagen)); // Añadir la imagen al array de cargas
            }
        }

        // Esperar a que cargue el mapa
        let partida = Promise.resolve();
        if (typeof controladorMapa !== "undefined") { // Si existe el controlador del Mapa
            partida = controladorMapa.cargaJuego; // Guarda la promesa
            cargas.push(partida);
        }
        if (typeof controladorPartidas !== "undefined") { // Si existe el controlador de Partidas
            cargas.push(controladorPartidas.cargaPartidas); // Guarda la promesa
        }
        if (document.fonts) { // Esperar las fuentes
            cargas.push(document.fonts.ready);
        }

        // La pista del mapa se elige al recibir el bienestar de la partida.
        const musica = Promise.resolve(partida).then(function () { // Se asegura de trabajar con una promesa
            if (window.musica) { // Si existe la musica, la espera como máximo 1,5 segundos
                return window.musica.esperarCarga(1500);
            }
        });
        cargas.push(musica);

        // Añadir los fondos del CSS
        for (const fondo of fondosDelJuego()) {
            cargas.push(fondo);
        }

        // Esperar todos los recursos, fallen o se resuelvan, y entonces muestra el juego
        Promise.allSettled(cargas).then(mostrarJuego);
    }, { once: true }); // El evento DOMContentLoaded sólo se ejecuta 1 vez
}

iniciarCargaJuego();
