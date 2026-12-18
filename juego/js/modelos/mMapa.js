class mMapa {
    constructor() {
        this.zoom = 1;
        this.zoomObjetivo = 1;
        this.zoomMinimo = 1;
        this.zoomMaximo = 4;
        this.suavidad = 0.18;
        this.sensibilidad = 0.0015;

        this.x = 0;
        this.y = 0;

        this.objetivoX = 0;
        this.objetivoY = 0;

        this.anchoContenedor = 0;
        this.altoContenedor = 0;
        this.anchoMapa = 0;
        this.altoMapa = 0;
        // Posiciones de los marcadores en porcentajes del mapa.
        this.regiones = [
            { id: 1, nombre: "América del Norte", x: 16, y: 29 },
            { id: 2, nombre: "América Central", x: 23, y: 51 },
            { id: 3, nombre: "América del Sur", x: 27, y: 70 },

            { id: 4, nombre: "Europa Septentrional", x: 49, y: 21 },
            { id: 5, nombre: "Europa Occidental", x: 44, y: 30 },
            { id: 6, nombre: "Europa Meridional", x: 46, y: 38 },
            { id: 7, nombre: "Europa Oriental", x: 56, y: 27 },

            { id: 8, nombre: "África Septentrional", x: 47, y: 47 },
            { id: 9, nombre: "África Occidental", x: 41, y: 57 },
            { id: 10, nombre: "África Central", x: 50, y: 64 },
            { id: 11, nombre: "África Oriental", x: 57, y: 62 },
            { id: 12, nombre: "África Meridional", x: 50, y: 81 },

            { id: 13, nombre: "Asia Septentrional", x: 78, y: 19 },
            { id: 14, nombre: "Asia Central", x: 69, y: 34 },
            { id: 15, nombre: "Asia Occidental", x: 60, y: 44 },
            { id: 16, nombre: "Asia Meridional", x: 70, y: 49 },
            { id: 17, nombre: "Asia Oriental", x: 81, y: 40 },
            { id: 18, nombre: "Sudeste Asiático", x: 82, y: 64 },

            { id: 19, nombre: "Oceanía", x: 88, y: 80 }
        ];
    }

    // Realizamos las peticiones al servidor del juego.
    async pedirJuego(opciones) {
        const respuesta = await fetch("api/juegoMapa.php", opciones);
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error || "No se pudo cargar el juego.");
        }

        return datos;
    }

    // Cargamos la partida seleccionada.
    async cargarJuego(idPartida) {
        let opciones;

        if (idPartida !== null) {
            opciones = {
                method: "POST",
                headers: { "X-Juego-Accion": "cargar" },
                body: new URLSearchParams({ idPartida })
            };
        }

        return await this.pedirJuego(opciones);
    }

    // Seleccionamos una región.
    async elegirRegion(idRegion, token) {
        return await this.pedirJuego({
            method: "POST",
            headers: {
                "X-Juego-Accion": "elegir",
                "X-Juego-Token": token
            },
            body: new URLSearchParams({ idRegion })
        });
    }

    // Enviamos una respuesta a un problema.
    async enviarRespuesta(idRegion, idProblema, idSolucion, token) {
        return await this.pedirJuego({
            method: "POST",
            headers: { "X-Juego-Token": token },
            body: new URLSearchParams({
                idRegion,
                idProblema,
                idSolucion
            })
        });
    }


    obtenerRegiones() {
        return this.regiones;
    }

    // Ajustamos el mapa sin cambiar sus proporciones.
    configurarDimensiones(ancho, alto, anchoMapa, altoMapa) {
        this.anchoContenedor = ancho;
        this.altoContenedor = alto;

        const escala = Math.min(ancho / anchoMapa, alto / altoMapa);
        this.anchoMapa = anchoMapa * escala;
        this.altoMapa = altoMapa * escala;
        this.zoom = 1;
        this.zoomObjetivo = 1;
        // Centrar el mapa
        this.x = (ancho - this.anchoMapa) / 2;
        this.y = (alto - this.altoMapa) / 2;
        this.objetivoX = this.x;
        this.objetivoY = this.y;
        return {ancho: this.anchoMapa, alto: this.altoMapa};
    }

    // Limitamos el aumento y mantenemos fijo el punto elegido.
    cambiarZoom(delta, ratonX, ratonY) {
        const zoomAnterior = this.zoomObjetivo;
        this.zoomObjetivo *= Math.exp(-delta * this.sensibilidad);
        this.zoomObjetivo = Math.max(this.zoomMinimo, Math.min(this.zoomMaximo, this.zoomObjetivo));
        const proporcion = this.zoomObjetivo / zoomAnterior;

        this.objetivoX = ratonX - (ratonX - this.objetivoX) * proporcion;
        this.objetivoY = ratonY - (ratonY - this.objetivoY) * proporcion;
        this.limitarMovimiento();
    }

    moverMapa(deltaX, deltaY) {
        this.objetivoX += deltaX;
        this.objetivoY += deltaY;
        this.limitarMovimiento();
    }

    // Centramos el mapa si cabe o frenamos el desplazamiento al llegar al borde.
    limitarMovimiento() {
        const ancho = this.anchoMapa * this.zoomObjetivo;
        const alto = this.altoMapa * this.zoomObjetivo;
        // Limitar eje horizontal
        if (ancho <= this.anchoContenedor) {
            this.objetivoX = (this.anchoContenedor - ancho) / 2;
        } else {
            const minimoX = this.anchoContenedor - ancho;

            this.objetivoX = Math.max(minimoX, Math.min(0, this.objetivoX));
        }
        // Limitar eje vertical
        if (alto <= this.altoContenedor) {
            this.objetivoY = (this.altoContenedor - alto) / 2;
        } else {
            const minimoY = this.altoContenedor - alto;
            this.objetivoY = Math.max(minimoY, Math.min(0, this.objetivoY));
        }
    }

    // Recorremos una parte de la distancia pendiente para suavizar el movimiento.
    actualizarMovimiento() {
        this.zoom += (this.zoomObjetivo - this.zoom) * this.suavidad;
        this.x += (this.objetivoX - this.x) * this.suavidad;
        this.y += (this.objetivoY - this.y) * this.suavidad;
        return {zoom: this.zoom, x: this.x, y: this.y};
    }
}
