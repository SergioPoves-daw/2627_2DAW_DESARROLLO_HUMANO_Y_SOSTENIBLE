class cMapa {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;

        this.arrastrando = false;

        this.anteriorX = 0;
        this.anteriorY = 0;

        this.puntero = null;

        this.vista.mostrarRegiones(this.modelo.obtenerRegiones());

        this.iniciarEventos();

        this.regionAbierta = null;
        this.enviandoRespuesta = false;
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
            this.regionAbierta = null;
            this.vista.ocultarTarjetas();
            this.vista.alternarEstadisticas();
        });
    }

    comprobarClickFuera(evento) {

        // NO CERRAR AL PULSAR UNA REGION O TARJETA

        if (
            evento.target.closest(".botonRegion") ||
            evento.target.closest(".tarjetaMapa") ||
            evento.target.closest("#tarjetaEstadisticas") ||
            evento.target.closest("#btnEstadisticas")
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
        const respuesta = await fetch("../servidor/juegoMapa.php", opciones);
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error || "No se pudo cargar el juego.");
        }

        return datos;
    }

    async cargarJuego() {
        try {
            this.actualizarJuego(await this.pedirJuego());
        } catch (error) {
            this.errorJuego = error.message;
            this.vista.porcentajeGlobal.textContent = "—";
            this.vista.listaEstadisticas.textContent = error.message;
        }
    }


    actualizarJuego(juego) {
        this.juego = juego;
        const regiones = Object.values(juego.regiones);
        const media = regiones.length
            ? regiones.reduce((total, region) => total + Number(region.bienestar_actual), 0) / regiones.length
            : 0;

        this.vista.mostrarEstadisticas(regiones);
        for (const boton of this.vista.botones.querySelectorAll(".botonRegion")) {
            const idRegion = this.idsRegionBD[Number(boton.dataset.id) - 1];
            const region = juego.regiones[idRegion];

            if (!region || !juego.decisiones[idRegion]) {
                delete boton.dataset.bienestar;
                continue;
            }

            const bienestar = Number(region.bienestar_actual);
            boton.dataset.bienestar = bienestar > 70 ? "verde" : bienestar >= 40 ? "naranja" : "rojo";
        }
        document.getElementById("textoBienestarGlobal").textContent =
            "Bienestar global · " + Math.round(media) + "%";
        document.getElementById("barraBienestarGlobal").value = media;
    }

    async seleccionarRegion(evento) {
        const boton = evento.target.closest(".botonRegion");
        if (!boton) return;

        // IDs de MySQL en el orden de los marcadores actuales.
        const idsRegionBD = [3, 9, 19, 4, 7, 1, 8, 2, 10, 11, 5, 13, 17, 16, 12, 14, 18, 6, 15];
        const idRegion = this.idsRegionBD[Number(boton.dataset.id) - 1];
        if (!idRegion) return;

        this.regionAbierta = idRegion;
        this.vista.tarjetaEstadisticas.classList.remove("visible");
        this.vista.tarjetaEstadisticas.setAttribute("aria-hidden", "true");
        this.vista.mostrarTarjetas(boton.title);
        this.vista.tarjetaPregunta.scrollTop = 0;
        document.getElementById("respuestasMapa").replaceChildren();
        document.getElementById("resultadoRespuesta").textContent = "";
        this.vista.enunciadoPregunta.textContent = "Cargando pregunta…";

        await this.cargaJuego;

        if (this.regionAbierta === idRegion) {
            this.pintarPregunta(idRegion);
        }
    }

    pintarPregunta(idRegion) {
        const contenedor = document.getElementById("respuestasMapa");
        const resultado = document.getElementById("resultadoRespuesta");
        contenedor.replaceChildren();
        resultado.textContent = "";

        const region = this.juego?.regiones[idRegion];
        if (!region) {
            this.vista.enunciadoPregunta.textContent = this.errorJuego || "Región no disponible.";
            return;
        }

        const pregunta = this.juego.preguntas[idRegion];
        const decision = this.juego.decisiones[idRegion];

        this.vista.tituloInfo.textContent = region.nombre;
        this.vista.contenidoInfo.textContent = region.contexto;
        this.vista.tituloPregunta.textContent = region.nombre;
        this.vista.enunciadoPregunta.textContent =
            pregunta?.enunciado || "Esta región todavía no tiene una pregunta con respuestas.";

        if (!pregunta) return;

        for (const opcion of pregunta.opciones) {
            const boton = document.createElement("button");
            boton.type = "button";
            boton.className = "respuestaCaja";
            boton.textContent = opcion.opcion + ". " + opcion.texto;
            boton.disabled = Boolean(decision) || this.enviandoRespuesta;
            if (decision?.idSolucion === opcion.idSolucion) {
                boton.classList.add("respuestaSeleccionada");
                boton.textContent += " · Seleccionada";
            }
            boton.addEventListener("click", () => this.responder(idRegion, opcion.idSolucion));
            contenedor.append(boton);
        }

        if (decision) {
            const cambios = decision.cambios.map(({ nombre, puntos }) => {
                const signo = puntos > 0 ? "+" : "";
                return nombre + " · " + signo + puntos + " puntos";
            });
            resultado.textContent = cambios.length
                ? ["Consecuencias de tu respuesta", ...cambios].join("\n")
                : "Respuesta guardada. Esta opción no cambia el bienestar.";
        }
    }

    async responder(idRegion, idSolucion) {
        if (this.enviandoRespuesta || this.juego.decisiones[idRegion]) return;

        this.enviandoRespuesta = true;
        this.pintarPregunta(idRegion);
        document.getElementById("resultadoRespuesta").textContent = "Aplicando consecuencias…";
        let mensajeError = "";

        try {
            const juego = await this.pedirJuego({
                method: "POST",
                headers: { "X-Juego-Token": this.juego.token },
                body: new URLSearchParams({ idRegion, idSolucion })
            });
            this.actualizarJuego(juego);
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