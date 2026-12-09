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
        this.vista.botonEstadisticas.addEventListener("click", async evento => {
            evento.stopPropagation();

            if (!this.modelo.regionesEstadisticas) {
                try {
                    const respuesta = await fetch(
                        "../servidor/index.php?controlador=cRegiones&metodo=listarRegiones"
                    );

                    if (!respuesta.ok) {
                        throw new Error("No se pudieron cargar las regiones");
                    }

                    this.modelo.regionesEstadisticas = await respuesta.json();
                    this.vista.mostrarEstadisticas(this.modelo.regionesEstadisticas);
                } catch (error) {
                    this.vista.porcentajeGlobal.textContent = "Error";
                    this.vista.listaEstadisticas.textContent = error.message;
                }
            }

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

        this.vista.tarjetaEstadisticas.classList.remove("visible");

        this.vista.tarjetaEstadisticas.setAttribute("aria-hidden", "true");

    }

    gestionarZoom(evento) {
        if (evento.target.closest("#tarjetaEstadisticas")) {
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
        // No arrastrar al pulsar una region
        if (evento.target.closest(".botonRegion")) {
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


    seleccionarRegion(evento) {
        let boton = evento.target.closest(".botonRegion");

        if (boton === null) {
            return;
        }

        let idRegion = Number(boton.dataset.id);

        let region = this.modelo.obtenerRegiones().find(
            function (r) {
                return r.id === idRegion;
            }
        );

        if (!region) {
            return;
        }

        this.vista.mostrarTarjetas(region.nombre);
    }
    animar() {
        let datos = this.modelo.actualizarMovimiento();
        this.vista.actualizarMapa(datos);
        requestAnimationFrame(this.animar.bind(this));
    }


}