class vPartidas
{
    constructor()
    {
        this.mensaje = document.getElementById("mensajePartidas");
    }


    mostrarPartidas(partidas)
    {
        for (let i = 1; i <= 4; i++)
        {
            const recuadro = document.getElementById("partida" + i);

            const nombre = recuadro.querySelector(".nombrePartida");

            nombre.textContent = "Bloque vacío";

            recuadro.classList.remove("partidaOcupada");

            recuadro.classList.add("partidaLibre");

            delete recuadro.dataset.idPartida;
        }


        for (let partida of partidas)
        {
            const recuadro = document.getElementById("partida" + partida.ranura);

            if (recuadro !== null)
            {
                const nombre = recuadro.querySelector(".nombrePartida");

                const fecha = this.formatearFecha(partida.ultimo_guardado);

                nombre.textContent = partida.nombre_usuario + " | " + fecha;

                recuadro.classList.remove("partidaLibre");

                recuadro.classList.add("partidaOcupada");

                recuadro.dataset.idPartida = partida.idPartida;
            }
        }
    }


    formatearFecha(fecha)
    {
        const partes = fecha.split(" ");

        const dia = partes[0].split("-");

        const hora = partes[1].substring(0, 5);

        return dia[2] + "/" + dia[1] + "/" + dia[0] + " - " + hora;
    }


    mostrarError(mensaje)
    {
        this.mensaje.textContent = mensaje;
    }
}