class cPartidas {
    constructor() {
        this.modelo = new mPartidas();

        this.vista = new vPartidas();

        this.partidas = [];

        this.cargaPartidas = this.cargarPartidas();

        this.eventos();
    }

    // Mostramos las partidas cuando termina la petición al panel.
    async cargarPartidas() {
        try {
            this.partidas = await this.modelo.listarPartidas();

            this.vista.mostrarPartidas(this.partidas);
        } catch (error) {
            this.vista.mostrarError(error.message);
        }
    }

    eventos() {
        for (let i = 1; i <= 4; i++) {
            const recuadro = document.getElementById("partida" + i);

            recuadro.addEventListener("click", this.seleccionarPartida.bind(this));
        }
    }

    seleccionarPartida(evento) {
        const idPartida = evento.currentTarget.dataset.idPartida;
        if (idPartida) {
            this.continuarPartida(idPartida);
        }
    }

    // Comprobamos que hay progreso guardado antes de abrir el mapa.
    continuarPartida(idPartida) {
        for (const partida of this.partidas) {
            if (partida.idPartida == idPartida) {
                if (partida.estado_juego === null) {
                    this.vista.mostrarError("Esta partida no tiene progreso guardado.");
                    return;
                }

                window.location.href = "mapa.html?idPartida=" + idPartida;
                return;
            }
        }
    }
}
