class cMapa {
    constructor(modelo, vista, controladorLogros, vistaLogros) {
        this.modelo = modelo;
        this.vista = vista;
        this.controladorLogros = controladorLogros; // Conexión con los logros para mandarle únicamente los datos necesarios

        this.vistaLogros = vistaLogros;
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
        this.rachaBienestar = 0;
        this.eligiendoRegion = false;
        // IDs de MySQL en el orden de los marcadores del mapa.
        this.idsRegionBD = [3, 9, 19, 4, 7, 1, 8, 2, 10, 11, 5, 13, 17, 16, 12, 14, 18, 6, 15];
        this.cargaJuego = this.cargarJuego();
        this.bienestarInicial = null;

        // Esperar a que la imagen esté cargada
        if (this.vista.imagen.complete &&
            this.vista.imagen.naturalWidth > 0) {
            this.redimensionar();
        } else {
            this.vista.imagen.addEventListener("load", this.redimensionar.bind(this));
        }

        this.animar();
    }

    // Conectamos el ratón, los controles táctiles y las tarjetas.
    iniciarEventos() {
        this.vista.contenedor.addEventListener("wheel", this.gestionarZoom.bind(this), { passive: false });

        const zoomTactil = document.getElementById("zoomTactil");
        if (zoomTactil) {
            zoomTactil.addEventListener("click", this.ampliarDesdeCentro.bind(this));
        }
        this.vista.contenedor.addEventListener("pointerdown", this.iniciarArrastre.bind(this));
        this.vista.contenedor.addEventListener("pointermove", this.arrastrarMapa.bind(this));
        this.vista.contenedor.addEventListener("pointerup", this.terminarArrastre.bind(this));
        this.vista.contenedor.addEventListener("pointercancel", this.terminarArrastre.bind(this));
        this.vista.contenedor.addEventListener("lostpointercapture", this.terminarArrastre.bind(this));
        window.addEventListener("blur", this.terminarArrastre.bind(this));

        window.addEventListener("resize", this.redimensionar.bind(this));

        this.vista.botones.addEventListener("click", this.seleccionarRegion.bind(this));

        document.addEventListener("click", this.comprobarClickFuera.bind(this));
        this.vista.botonEstadisticas.addEventListener("click", this.abrirEstadisticas.bind(this));
        const cerrar = document.getElementById("cerrarTarjetas");
        cerrar.addEventListener("click", this.cerrarTarjetas.bind(this));
        this.vistaLogros.boton.addEventListener("click", this.alternarLogros.bind(this));
        const cerrarLogros = () => {
            this.vistaLogros.mostrarCatalogo(false);
            this.vistaLogros.boton.focus();
        };
        this.vistaLogros.cerrar.addEventListener("click", cerrarLogros);
        this.vistaLogros.tarjeta.addEventListener("keydown", evento => {
            if (evento.key === "Escape") cerrarLogros();
        });
        this.iniciarSonidoTarjetas();
    }

    alternarLogros() {
        const abrir = !this.vistaLogros.tarjeta.classList.contains("visible");
        window.efectos.reproducir("boton");
        this.cerrarTarjetas();
        this.vista.ocultarEstadisticas();
        if (abrir) {
            this.vistaLogros.mostrarCatalogo(true);
            this.vistaLogros.cerrar.focus();
        }
    }

    abrirEstadisticas() {
        window.efectos.reproducir("boton");
        this.cerrarTarjetas();
        this.vista.alternarEstadisticas();
    }

    cerrarTarjetas() {
        this.regionAbierta = null;
        this.vista.ocultarTarjetas();
        this.vistaLogros.mostrarCatalogo(false);
    }

    // Reproducimos un solo sonido aunque cambien las dos tarjetas a la vez.
    iniciarSonidoTarjetas() {
        const pregunta = this.vista.tarjetaPregunta;
        const estadisticas = this.vista.tarjetaEstadisticas;
        const logros = this.vistaLogros.tarjeta;
        let logrosVisibles = logros.classList.contains("visible");
        let preguntaVisible = pregunta.classList.contains("visible");
        let estadisticasVisibles = estadisticas.classList.contains("visible");

        const observador = new MutationObserver(function () {
            const nuevaPregunta = pregunta.classList.contains("visible");
            const nuevasEstadisticas = estadisticas.classList.contains("visible");
            const nuevosLogros = logros.classList.contains("visible");
            if (nuevaPregunta !== preguntaVisible || nuevasEstadisticas !== estadisticasVisibles ||
                nuevosLogros !== logrosVisibles) {
                window.efectos.reproducir("tarjeta");
            }
            logrosVisibles = nuevosLogros;
            preguntaVisible = nuevaPregunta;
            estadisticasVisibles = nuevasEstadisticas;
        });

        const opciones = { attributes: true, attributeFilter: ["class"] };
        observador.observe(pregunta, opciones);
        observador.observe(estadisticas, opciones);
        observador.observe(logros, opciones);
    }

    // El informe también forma parte de la región abierta.
    comprobarClickFuera(evento) {
        const interior = ".botonRegion, .tarjetaMapa, #tarjetaEstadisticas, #btnEstadisticas, #btnLogros, #informeRegion";
        if (!evento.target.closest(interior)) {
            this.cerrarTarjetas();
            this.vista.ocultarEstadisticas();
        }
    }

    // Los botones táctiles usan el centro del mapa como referencia.
    ampliarDesdeCentro(evento) {
        const boton = evento.target.closest("button[data-zoom]");
        if (!boton) {
            return;
        }
        evento.stopPropagation();

        const ancho = this.vista.contenedor.clientWidth;
        const alto = this.vista.contenedor.clientHeight;
        if (ancho && alto) {
            this.modelo.cambiarZoom(Number(boton.dataset.zoom), ancho / 2, alto / 2);
        }
    }

    // Convertimos el giro de la rueda a píxeles antes de cambiar la escala.
    gestionarZoom(evento) {
        if (evento.target.closest(".tarjetaMapa, #tarjetaEstadisticas")) {
            return;
        }
        evento.preventDefault();
        const raton = this.vista.obtenerPosicionRaton(evento);
        let delta = evento.deltaY;

        if (evento.deltaMode === 1) {
            delta *= 16;
        } else if (evento.deltaMode === 2) {
            delta *= this.vista.contenedor.clientHeight;
        }

        this.modelo.cambiarZoom(delta, raton.x, raton.y);
    }

    // El mapa sigue recibiendo el movimiento aunque el puntero salga del contenedor.
    iniciarArrastre(evento) {
        // Solo iniciamos el arrastre con el botón principal.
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

    // Aplicamos solo el desplazamiento desde el último movimiento.
    arrastrarMapa(evento) {
        if (!this.arrastrando || evento.pointerId !== this.puntero) {
            return;
        }

        const deltaX = evento.clientX - this.anteriorX;

        const deltaY = evento.clientY - this.anteriorY;
        this.anteriorX = evento.clientX;
        this.anteriorY = evento.clientY;

        this.modelo.moverMapa(deltaX, deltaY);
    }

    // Soltamos el puntero al terminar o interrumpir el arrastre.
    terminarArrastre(evento) {
        if (evento && evento.pointerId !== undefined && evento.pointerId !== this.puntero) {
            return;
        }

        const puntero = this.puntero;

        this.arrastrando = false;
        this.puntero = null;

        if (puntero !== null && this.vista.contenedor.hasPointerCapture(puntero)) {
            this.vista.contenedor.releasePointerCapture(puntero);
        }

        this.vista.ocultarArrastre();
    }

    // Necesitamos las medidas de la imagen y del contenedor para centrar el mapa.
    redimensionar() {
        const dimensiones = this.vista.obtenerDimensiones();
        if (dimensiones.anchoImagen === 0 || dimensiones.altoImagen === 0 || dimensiones.ancho === 0 || dimensiones.alto === 0) {
            return;
        }
        const tamaño = this.modelo.configurarDimensiones(
            dimensiones.ancho,
            dimensiones.alto,
            dimensiones.anchoImagen,
            dimensiones.altoImagen
        );
        this.vista.cambiarDimensiones(tamaño.ancho, tamaño.alto);
    }

    // Leemos también el mensaje JSON cuando el servidor devuelve un error.
    async pedirJuego(opciones) {
        const respuesta = await fetch("api/juegoMapa.php", opciones);
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error || "No se pudo cargar el juego.");
        }
        return datos;
    }

    // Cargamos la partida seleccionada.
    async cargarJuego() {
        try {
            // Conocer el id de la partida para localizarla
            const url = new URL(window.location.href);
            const idPartida = url.searchParams.get("idPartida");
            this.idPartida = idPartida;
            
            const nueva = url.searchParams.get("nueva") === "1";

            let opciones;

            if (idPartida !== null) {
                opciones = {
                    method: "POST",
                    headers: { "X-Juego-Accion": "cargar" },
                    body: new URLSearchParams({ idPartida })
                };
            }

            const juego = await this.pedirJuego(opciones);

            // Guardar el bienestar inicial solo una vez
            if (this.bienestarInicial === null) {
                // Guardar el bienestar inicial de cada región
                this.bienestarInicial = Object.values(juego.regiones).map(region => ({
                    nombre: region.nombre,
                    bienestar: Number(region.bienestar_inicial)
                }));
            }

            this.rachaBienestar = nueva ? 0 : this.controladorLogros.obtenerRacha(idPartida);
            this.actualizarJuego(juego);

            // Desbloquear el logro al comenzar una partida nueva.
            if (nueva && idPartida !== null) {
                this.controladorLogros.logros("inicio", [], null, idPartida);

                // Actualizar la lista de logros con el primero que acabo de desbloquear
                const logros = this.controladorLogros.obtenerLogrosObtenidos(idPartida);
                this.vistaFinal.mostrarLogros(logros);
                this.vistaLogros.actualizarCatalogo(logros);

                url.searchParams.delete("nueva");
                window.history.replaceState(null, "", url);
            }

        } catch (error) {
            this.errorJuego = error.message;
            this.vista.porcentajeGlobal.textContent = "—";
            this.vista.listaEstadisticas.textContent = error.message;
        }
    }

    // La media del mapa determina el indicador, la música y el resultado final.
    actualizarJuego(juego, regionesAnteriores) {
        this.juego = juego;
        const regiones = Object.values(juego.regiones);
        let suma = 0;
        for (const region of regiones) {
            suma += Number(region.bienestar_actual);
        }
        let media = 0;
        if (regiones.length > 0) {
            media = suma / regiones.length;
        }

        this.vista.actualizarRegiones(juego, this.idsRegionBD, media, regionesAnteriores);
        this.vista.mostrarEstadisticas(regiones, media);
        window.musica.reproducirMapa(media);

        // LLevar además los logros a la vista final para la caja de logros desbloqueados
        // Obtener la dirección actual de la página, extrae el ID de la partida de la URL y con obtenerLogrosObtenidos busca en
        // localStorage los logros de esa partida (donde coincida el idPartida que devuelve new URL)
        const logros = this.controladorLogros.obtenerLogrosObtenidos(new URL(window.location.href).searchParams.get("idPartida"));
        this.vistaFinal.actualizar(regiones, media, juego.token, logros);
        this.vistaLogros.actualizarCatalogo(logros);
    }

    // Las regiones completadas se pueden consultar sin volver a elegirlas.
    async seleccionarRegion(evento) {
        const boton = evento.target.closest(".botonRegion");
        if (!boton || this.eligiendoRegion || boton.getAttribute("aria-disabled") === "true") {
            return;
        }
        const idRegion = this.idsRegionBD[Number(boton.dataset.id) - 1];
        if (!idRegion) {
            return;
        }
        window.efectos.reproducir("region");
        this.eligiendoRegion = true;
        try {
            await this.cargaJuego;
            const region = this.juego && this.juego.regiones[idRegion];

            if (!region) {
                throw new Error(this.errorJuego || "Región no disponible.");
            }
            if (region.estado === "bloqueada") {
                return;
            }

            if (region.estado !== "completada" && this.juego.regionActiva !== idRegion) {
                const juego = await this.pedirJuego({
                    method: "POST",
                    headers: {
                        "X-Juego-Accion": "elegir",
                        "X-Juego-Token": this.juego.token
                    },
                    body: new URLSearchParams({ idRegion })
                });
                this.actualizarJuego(juego);
            }

            this.regionAbierta = idRegion;
            this.vistaLogros.mostrarCatalogo(false);
            this.vista.ocultarEstadisticas();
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

    // Según el progreso, ofrecemos respuestas o el informe ya guardado.
    pintarPregunta(idRegion) {
        const region = this.juego && this.juego.regiones[idRegion];
        if (!region) {
            this.vista.mostrarErrorPregunta(this.errorJuego || "Región no disponible.");
            return;
        }

        const preguntas = this.juego.preguntas[idRegion];
        let decisiones = this.juego.decisiones[idRegion];
        if (decisiones == null) {
            decisiones = {};
        }

        this.vista.mostrarPregunta(region, preguntas, decisiones);
        const pregunta = preguntas[region.respondidos];
        if (pregunta) {
            const responder = this.responder.bind(this, idRegion, pregunta.idProblema);
            this.vista.mostrarOpciones(pregunta.opciones, this.enviandoRespuesta, responder);
        } else if (region.informe) {
            const boton = this.vistaInforme.crearBoton(region.informe);
            this.vista.respuestas.append(boton);
        }
    }

    // Bloqueamos las opciones mientras el servidor guarda la decisión.
    async responder(idRegion, idProblema, idSolucion) {
        const decisiones = this.juego.decisiones[idRegion];
        if (this.enviandoRespuesta || (decisiones && decisiones[idProblema])) {
            return;
        }

        window.efectos.reproducir("respuesta");
        this.enviandoRespuesta = true;
        this.pintarPregunta(idRegion);
        this.vista.resultado.textContent = "Aplicando consecuencias…";

        let mensajeError = "";

        try {
            const juego = await this.pedirJuego({
                method: "POST",
                headers: { "X-Juego-Token": this.juego.token },
                body: new URLSearchParams({ idRegion, idProblema, idSolucion })
            });

            this.actualizarJuego(juego, this.juego.regiones);

            const decision = juego.decisiones[idRegion][idProblema];
            const region = juego.regiones[idRegion];
            let solucionada = null;
            if (region.respondidos === juego.preguntas[idRegion].length) {
                solucionada = region;
            }

            // Los puntos aplicados ya respetan los límites de bienestar de cada región.
            const sumaPuntos = decision.cambios.reduce((total, cambio) => total + Number(cambio.puntos), 0);
            const balance = Math.round(sumaPuntos * 100);
            this.rachaBienestar = balance > 0 ? this.rachaBienestar + 1 : 0;
            this.vista.mostrarAvisoPuntos(decision.cambios, solucionada, this.rachaBienestar);

            if (!solucionada) {
                const tono = balance > 0 ? "verde" : balance < 0 ? "rojo" : "naranja";
                window.efectos.reproducir(tono, 0.3);
            }

            if (solucionada && !this.vistaFinal.disponible) {
                let color;
                if (solucionada.informe && solucionada.informe.color != null) {
                    color = solucionada.informe.color;
                } 
                else {
                    color = this.vista.obtenerEstadoRegion(solucionada).color;
                }

                window.efectos.reproducir(color);
            }

            // Cada respuesta cuenta para las rachas, pero solo una región completada suma un color.
            let colorRegion = null;
            if (solucionada) {
                colorRegion = this.vista.obtenerEstadoRegion(solucionada).color;
            }

            const resultados = this.obtenerResultadosBienestar();
            const datos = {
                problemasResueltos: Object.values(this.juego.decisiones).reduce(
                    (total, decisiones) => total + Object.keys(decisiones).length, 0
                ),
                bienestarGlobal: resultados.bienestarGlobal,
                bienestarRegiones: resultados.bienestarRegiones,
                bienestarInicialRegiones: this.bienestarInicial,
                cambios: decision.cambios,
                balance,
                regionCompletada: Boolean(solucionada),
                mapaAbierto: Object.values(juego.regiones).every(region => region.estado !== "bloqueada"),
                regionesSolucionadas: Object.values(this.juego.regiones)
                    .filter(region => region.estado === "completada")
                    .map(region => region.nombre),
                colorRegion
            };

            let estadoPartida = "";
            if (this.vistaFinal.disponible) {
                estadoPartida = "fin";
            }
            this.controladorLogros.logros(estadoPartida, datos, colorRegion, this.idPartida);

            // Recuperar todos los logros de la partida.
            const logros = this.controladorLogros.obtenerLogrosObtenidos(this.idPartida);

            // Actualizar los iconos de la pantalla final.
            this.vistaFinal.mostrarLogros(logros);
            this.vistaLogros.actualizarCatalogo(logros);
        } catch (error) {
            mensajeError = error.message;
        } finally {
            this.enviandoRespuesta = false;

            if (this.regionAbierta !== null) {
                this.pintarPregunta(this.regionAbierta);
                this.vista.tarjetaPregunta.scrollTop = 0;

                if (mensajeError && this.regionAbierta === idRegion) {
                    this.vista.resultado.textContent = mensajeError;
                }
            }
        }
    }

    // Obtener el bienestar de cada región
    obtenerResultadosBienestar() {
        const regiones = Object.values(this.juego.regiones);

        // Obtener el bienestar global (empieza desde 0 y va calculando el total con el bienestar de cada región. Acaba dividiendo el total entre todas las regiones que hay)
        const bienestarGlobal = regiones.reduce((total, region) => total + Number(region.bienestar_actual), 0) / regiones.length;

        // Obtener el bienestar de cada región y guardarlo en un map
        const bienestarPorRegion = regiones.map(region => ({nombre: region.nombre, bienestar: Number(region.bienestar_actual)}));

        return {
            bienestarGlobal: Number(bienestarGlobal.toFixed(2)),
            bienestarRegiones: bienestarPorRegion
        };
    }

    animar() {
        const datos = this.modelo.actualizarMovimiento();
        this.vista.actualizarMapa(datos);
        requestAnimationFrame(this.animar.bind(this));
    }
}