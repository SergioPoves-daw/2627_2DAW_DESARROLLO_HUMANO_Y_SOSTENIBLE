class cMapa {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;

        // INFORME REGIONAL. La vista se encarga del diálogo, la imagen y la barra de bienestar.
        this.vistaInforme = new vInformeRegion();
        this.vistaFinal = new vResultadoFinal();

        this.arrastrando = false;

        this.anteriorX = 0;
        this.anteriorY = 0;

        this.puntero = null;

        this.vista.mostrarRegiones(this.modelo.obtenerRegiones());

        this.iniciarEventos();

        this.regionAbierta = null;
        this.enviandoRespuesta = false;
        this.eligiendoRegion = false;
        // IDs de MySQL en el orden de los marcadores del mapa.
        this.idsRegionBD = [3, 9, 19, 4, 7, 1, 8, 2, 10, 11, 5, 13, 17, 16, 12, 14, 18, 6, 15];
        this.cargaJuego = this.cargarJuego();

        // Esperar a que la imagen esté cargada

        if (this.vista.imagen.complete &&
            this.vista.imagen.naturalWidth > 0) {
            this.redimensionar();
        }
        else {
            this.vista.imagen.addEventListener("load", this.redimensionar.bind(this));
        }

        this.animar();
    }


    iniciarEventos() {
        // RUEDA DEL RATON
        this.vista.contenedor.addEventListener("wheel", this.gestionarZoom.bind(this), { passive: false });

        document.getElementById("zoomTactil")?.addEventListener("click", evento => {
            const boton = evento.target.closest("button[data-zoom]");
            if (!boton) return;

            evento.stopPropagation();
            const { clientWidth, clientHeight } = this.vista.contenedor;
            if (!clientWidth || !clientHeight) return;

            this.modelo.cambiarZoom(
                Number(boton.dataset.zoom),
                clientWidth / 2,
                clientHeight / 2
            );
        });
        // COMENZAR ARRASTRE
        this.vista.contenedor.addEventListener("pointerdown", this.iniciarArrastre.bind(this));
        // MOVER MAPA
        this.vista.contenedor.addEventListener("pointermove", this.arrastrarMapa.bind(this));
        // TERMINAR ARRASTRE
        this.vista.contenedor.addEventListener("pointerup", this.terminarArrastre.bind(this));
        this.vista.contenedor.addEventListener("pointercancel", this.terminarArrastre.bind(this));
        this.vista.contenedor.addEventListener("lostpointercapture", this.terminarArrastre.bind(this));
        window.addEventListener("blur", this.terminarArrastre.bind(this));
        // CAMBIAR TAMAÑO DE LA VENTANA
        window.addEventListener("resize", this.redimensionar.bind(this));
        // SELECCIONAR REGION
        this.vista.botones.addEventListener("click", this.seleccionarRegion.bind(this));
        //OCULTA TARJETA AL PICNHAR FUERA
        document.addEventListener("click", this.comprobarClickFuera.bind(this));
        this.vista.botonEstadisticas.addEventListener("click", () => {
            window.efectos.reproducir("boton");
            this.regionAbierta = null;
            this.vista.ocultarTarjetas();
            this.vista.alternarEstadisticas();
        });
        document.getElementById("cerrarTarjetas").addEventListener("click", () => {
            this.regionAbierta = null;
            this.vista.ocultarTarjetas();
        });
        this.iniciarSonidoTarjetas();
    }

    iniciarSonidoTarjetas() {
        const tarjetas = [this.vista.tarjetaPregunta, this.vista.tarjetaEstadisticas];
        const visibilidad = () => tarjetas.map(tarjeta => tarjeta.classList.contains("visible"));
        let anterior = visibilidad();
        const observador = new MutationObserver(() => {
            const actual = visibilidad();
            if (actual.some((visible, indice) => visible !== anterior[indice])) {
                window.efectos.reproducir("tarjeta");
            }
            anterior = actual;
        });
        for (const tarjeta of tarjetas) {
            observador.observe(tarjeta, { attributes: true, attributeFilter: ["class"] });
        }
    }

    comprobarClickFuera(evento) {

        // INFORME REGIONAL. Un clic en el diálogo cuenta como parte de la tarjeta y conserva la región abierta.

        if (
            evento.target.closest(".botonRegion") ||
            evento.target.closest(".tarjetaMapa") ||
            evento.target.closest("#tarjetaEstadisticas") ||
            evento.target.closest("#btnEstadisticas, #informeRegion")
        ) {
            return;
        }

        this.vista.ocultarTarjetas();

        this.regionAbierta = null;

        this.vista.tarjetaEstadisticas.classList.remove("visible");

        this.vista.tarjetaEstadisticas.setAttribute("aria-hidden", "true");

    }

    gestionarZoom(evento) {
        if (evento.target.closest(".tarjetaMapa, #tarjetaEstadisticas")) {
            return;
        }
        evento.preventDefault();
        let raton = this.vista.obtenerPosicionRaton(evento);
        let delta = evento.deltaY;
        // Normalizar la velocidad de la rueda
        if (evento.deltaMode === 1) {
            delta *= 16;
        }
        else if (evento.deltaMode === 2) {
            delta *= this.vista.contenedor.clientHeight;
        }

        this.modelo.cambiarZoom(delta, raton.x, raton.y);
    }


    iniciarArrastre(evento) {
        // Solo boton izquierdo
        if (evento.button !== 0 || this.arrastrando) {
            return;
        }
        // Permitir los clics y el desplazamiento dentro de las tarjetas.
        if (evento.target.closest(".botonRegion, .tarjetaMapa, #tarjetaEstadisticas")) {
            return;
        }
        evento.preventDefault();

        this.arrastrando = true;

        this.anteriorX = evento.clientX;
        this.anteriorY = evento.clientY;

        this.puntero = evento.pointerId;

        this.vista.contenedor.setPointerCapture(evento.pointerId);

        this.vista.mostrarArrastre();
    }


    arrastrarMapa(evento) {
        if (!this.arrastrando || evento.pointerId !== this.puntero) {
            return;
        }

        let deltaX = evento.clientX - this.anteriorX;

        let deltaY = evento.clientY - this.anteriorY;

        this.anteriorX = evento.clientX;
        this.anteriorY = evento.clientY;

        this.modelo.moverMapa(deltaX, deltaY);
    }


    terminarArrastre(evento) {
        if (evento && evento.pointerId !== undefined && evento.pointerId !== this.puntero) {
            return;
        }

        let puntero = this.puntero;

        this.arrastrando = false;
        this.puntero = null;

        if (puntero !== null && this.vista.contenedor.hasPointerCapture(puntero)) {
            this.vista.contenedor.releasePointerCapture(puntero);
        }

        this.vista.ocultarArrastre();
    }


    redimensionar() {
        let dimensiones = this.vista.obtenerDimensiones();
        if (dimensiones.anchoImagen === 0 || dimensiones.altoImagen === 0 || dimensiones.ancho === 0 || dimensiones.alto === 0) {
            return;
        }
        let tamaño = this.modelo.configurarDimensiones(dimensiones.ancho, dimensiones.alto, dimensiones.anchoImagen, dimensiones.altoImagen);
        this.vista.cambiarDimensiones(tamaño.ancho, tamaño.alto);
    }


    async pedirJuego(opciones) {
        const respuesta = await fetch("api/juegoMapa.php", opciones);
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error || "No se pudo cargar el juego.");
        }
        return datos;
    }

    async cargarJuego() {
        try {
            const url = new URL(window.location.href);
            const nueva = url.searchParams.get("nueva") === "1";
            const opciones = nueva
                ? { method: "POST", headers: { "X-Juego-Accion": "nueva" } }
                : undefined;

            this.actualizarJuego(await this.pedirJuego(opciones));
            if (nueva) {
                url.searchParams.delete("nueva");
                window.history.replaceState(null, "", url);
            }
        } catch (error) {
            this.errorJuego = error.message;
            this.vista.porcentajeGlobal.textContent = "—";
            this.vista.listaEstadisticas.textContent = error.message;
        }
    }

    actualizarJuego(juego) {
        this.juego = juego;
        document.getElementById("mensajeMapa").textContent =
            juego.regionActiva === null && juego.ultimaRegion === null
                ? "Elige dónde empezar a mejorar el mundo"
                : "";
        const regiones = Object.values(juego.regiones);
        const media = regiones.length
            ? regiones.reduce((total, region) => total + Number(region.bienestar_actual), 0) / regiones.length
            : 0;
        this.vista.mostrarEstadisticas(regiones);
        for (const boton of this.vista.botones.querySelectorAll(".botonRegion")) {
            const idRegion = this.idsRegionBD[Number(boton.dataset.id) - 1];
            const region = juego.regiones[idRegion];

            if (!region) continue;
            const estado = this.vista.obtenerEstadoRegion(region);
            boton.dataset.bienestar = estado.color;
            boton.setAttribute("aria-disabled", String(estado.color === "negro"));
            boton.setAttribute("aria-label", region.nombre + " · " + estado.texto);
        }
        document.getElementById("textoBienestarGlobal").textContent =
            "Bienestar global · " + Math.round(media) + "%";
        document.getElementById("barraBienestarGlobal").value = media;
        this.vista.actualizarBarraBienestar(media);
        window.musica.reproducirMapa(media);
        this.vistaFinal.actualizar(regiones, media, juego.token);
    }

    async seleccionarRegion(evento) {
        const boton = evento.target.closest(".botonRegion");
        if (!boton || this.eligiendoRegion || boton.getAttribute("aria-disabled") === "true") return;

        const idRegion = this.idsRegionBD[Number(boton.dataset.id) - 1];
        if (!idRegion) return;

        window.efectos.reproducir("region");
        this.eligiendoRegion = true;
        try {
            await this.cargaJuego;
            const region = this.juego?.regiones[idRegion];
            if (!region) throw new Error(this.errorJuego || "Región no disponible.");
            if (region.estado === "bloqueada") return;

            if (region.estado !== "completada" && this.juego.regionActiva !== idRegion) {
                this.actualizarJuego(await this.pedirJuego({
                    method: "POST",
                    headers: {
                        "X-Juego-Accion": "elegir",
                        "X-Juego-Token": this.juego.token
                    },
                    body: new URLSearchParams({ idRegion })
                }));
            }

            this.regionAbierta = idRegion;
            this.vista.tarjetaEstadisticas.classList.remove("visible");
            this.vista.tarjetaEstadisticas.setAttribute("aria-hidden", "true");
            this.vista.mostrarTarjetas(region.nombre);
            document.getElementById("historialRespuestas").open = false;
            this.pintarPregunta(idRegion);
            this.vista.tarjetaPregunta.scrollTop = 0;
        } catch (error) {
            document.getElementById("mensajeMapa").textContent = error.message;
        } finally {
            this.eligiendoRegion = false;
        }
    }

    pintarPregunta(idRegion) {
        const contenedor = document.getElementById("respuestasMapa");
        const resultado = document.getElementById("resultadoRespuesta");
        const progreso = document.getElementById("progresoPreguntas");
        contenedor.replaceChildren();
        resultado.textContent = "";
        progreso.textContent = "";

        const region = this.juego?.regiones[idRegion];
        if (!region) {
            this.vista.enunciadoPregunta.textContent = this.errorJuego || "Región no disponible.";
            return;
        }

        const preguntas = this.juego.preguntas[idRegion];
        const decisiones = this.juego.decisiones[idRegion] ?? {};
        const pregunta = preguntas[region.respondidos];

        this.vista.tituloInfo.textContent = region.nombre;
        this.vista.contenidoInfo.textContent = region.contexto;
        this.vista.mostrarBanderas(region.banderas ?? []);
        this.vista.tituloPregunta.textContent = region.nombre;
        this.vista.mostrarHistorial(preguntas, decisiones);

        if (!pregunta) {
            progreso.textContent = region.respondidos + "/" + preguntas.length + " problemas resueltos";
            const estado = this.vista.obtenerEstadoRegion(region);
            this.vista.enunciadoPregunta.textContent = estado.texto + " · " + region.bienestar_actual + "% de bienestar";

            // INFORME REGIONAL. Permite volver a abrir el resultado guardado desde una región completada.
            if (region.informe) {
                contenedor.append(this.vistaInforme.crearBoton(region.informe));
            }
            return;
        }

        progreso.textContent = "Problema " + (region.respondidos + 1) + " de " + preguntas.length;
        this.vista.enunciadoPregunta.textContent = pregunta.enunciado;

        for (const opcion of pregunta.opciones) {
            const boton = document.createElement("button");
            boton.type = "button";
            boton.className = "respuestaCaja";
            // INFORME REGIONAL. Distingue las opciones que puede leer el narrador del botón que abre el informe.
            boton.dataset.opcion = opcion.opcion;
            boton.textContent = opcion.opcion + ". " + opcion.texto;
            boton.disabled = this.enviandoRespuesta;
            boton.addEventListener("click", evento => {
                evento.stopPropagation();
                this.responder(idRegion, pregunta.idProblema, opcion.idSolucion);
            });
            contenedor.append(boton);
        }
    }

    async responder(idRegion, idProblema, idSolucion) {
        if (this.enviandoRespuesta || this.juego.decisiones[idRegion]?.[idProblema]) {
            return;
        }

        window.efectos.reproducir("respuesta");
        this.enviandoRespuesta = true;
        this.pintarPregunta(idRegion);
        document.getElementById("resultadoRespuesta").textContent =
            "Aplicando consecuencias…";

        let mensajeError = "";

        try {
            const juego = await this.pedirJuego({
                method: "POST",
                headers: { "X-Juego-Token": this.juego.token },
                body: new URLSearchParams({ idRegion, idProblema, idSolucion })
            });

            this.actualizarJuego(juego);

            const decision = juego.decisiones[idRegion][idProblema];
            const region = juego.regiones[idRegion];
            const solucionada = region.respondidos === juego.preguntas[idRegion].length
                ? region
                : null;

            this.vista.mostrarAvisoPuntos(decision.cambios, solucionada);

            if (solucionada && !this.vistaFinal.disponible) {
                const color = solucionada.informe?.color
                    ?? this.vista.obtenerEstadoRegion(solucionada).color;

                window.efectos.reproducir(color);
            }
        } catch (error) {
            mensajeError = error.message;
        } finally {
            this.enviandoRespuesta = false;

            if (this.regionAbierta !== null) {
                this.pintarPregunta(this.regionAbierta);
                this.vista.tarjetaPregunta.scrollTop = 0;

                if (mensajeError && this.regionAbierta === idRegion) {
                    document.getElementById("resultadoRespuesta").textContent = mensajeError;
                }
            }
        }
    }

    animar() {
        let datos = this.modelo.actualizarMovimiento();
        this.vista.actualizarMapa(datos);
        requestAnimationFrame(this.animar.bind(this));
    }


}