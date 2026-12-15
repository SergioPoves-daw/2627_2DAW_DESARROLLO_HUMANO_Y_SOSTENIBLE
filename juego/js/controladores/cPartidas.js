class cPartidas
{
    constructor()
    {
        this.modelo = new mPartidas();

        this.vista = new vPartidas();

        this.partidas = [];


        this.cargaPartidas = this.cargarPartidas();

        this.eventos();
    }


    async cargarPartidas()
    {
        try
        {
            this.partidas = await this.modelo.listarPartidas();

            this.vista.mostrarPartidas(this.partidas);
        }
        catch (error)
        {
            this.vista.mostrarError(error.message);
        }
    }


    eventos()
    {
        for (let i = 1; i <= 4; i++)
        {
            const recuadro = document.getElementById("partida" + i);

            recuadro.addEventListener("click", () =>
            {
                if (recuadro.dataset.idPartida)
                {
                    this.continuarPartida(recuadro.dataset.idPartida);
                }
            });
        }
    }


    continuarPartida(idPartida)
    {
        for (let partida of this.partidas)
        {
            if (partida.idPartida == idPartida)
            {
                if (partida.estado_juego === null)
                {
                    this.vista.mostrarError("Esta partida no tiene progreso guardado.");

                    return;
                }

                window.location.href = "mapa.html?idPartida=" + idPartida;

                return;
            }
        }
    }
}