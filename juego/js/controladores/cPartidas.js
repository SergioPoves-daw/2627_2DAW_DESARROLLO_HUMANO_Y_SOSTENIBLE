class cPartidas {
    constructor() {
        this.modelo = new mPartidas();
        this.vista = new vPartidas();

        this.partidas = [];

        const url = new URL(window.location.href);
        this.nueva = url.searchParams.get("nueva") === "1";
        this.creando = false;

        this.vista.mostrarTitulo(this.nueva);

        this.cargaPartidas = this.cargarPartidas();

        this.eventos();
    }

    // Mostramos las partidas cuando termina la petición al panel.
    async cargarPartidas() {
        try {
            this.partidas = await this.modelo.listarPartidas();

            this.vista.mostrarPartidas(this.partidas);
            this.cargadas = true;
        } catch (error) {
            this.vista.mostrarError(error.message);
        }
    }

    eventos() {
        for (let i = 1; i <= 4; i++) {
            const recuadro = document.getElementById("partida" + i);

            recuadro.dataset.ranura = i;

            recuadro.addEventListener("click", this.seleccionarPartida.bind(this));
        }
    }

   async seleccionarPartida(evento) {
        const recuadro = evento.currentTarget;
        const ranura = recuadro.dataset.ranura;

        await this.cargaPartidas;

        if (!this.cargadas || this.creando) {
            return;
        }

        const idPartida = recuadro.dataset.idPartida;

        if (this.nueva) {
            this.nuevaPartida(ranura, idPartida);
        } else if (idPartida) {
            this.continuarPartida(idPartida);
        }
    }

    // Creamos una partida en la ranura seleccionada.
    async nuevaPartida(ranura, idPartida) {
        if (idPartida) {
            const confirmar = confirm(
                "¿Quieres sobrescribir la partida de la ranura " + ranura +
                "? Se perderá todo el progreso guardado."
            );

            if (!confirmar) {
                return;
            }
        }

        this.creando = true;

        try {
            const juego = await this.modelo.crearPartida(ranura, idPartida);

            window.location.href = "mapa.html?idPartida=" + juego.idPartida + "&nueva=1";
        } catch (error) {
            this.vista.mostrarError(error.message);
            this.creando = false;
        }
    }
    // Comprobamos que hay progreso guardado antes de abrir el mapa.
    continuarPartida(idPartida) {
        for (const partida of this.partidas) {
            if (partida.idPartida == idPartida) {
                if (!Number(partida.tieneProgreso)) {
                    this.vista.mostrarError("Esta partida no tiene progreso guardado.");
                    return;
                }

                window.location.href = "mapa.html?idPartida=" + idPartida;
                return;
            }
        }
    }
}
