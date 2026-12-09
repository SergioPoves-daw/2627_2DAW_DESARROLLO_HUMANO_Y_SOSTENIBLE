class vPartidas
{
    constructor()
    {
        this.boton = document.getElementById("btnPartidas");
        this.lista = document.getElementById("listaPartidas");
    }

    mostrarPartidas(partidas)
    {
        this.lista.innerHTML = "";

        if (partidas.length === 0)
        {
            this.lista.textContent = "No tienes partidas";
            return;
        }

        for (let partida of partidas)
        {
            let li = document.createElement("li");

            li.textContent =
                "Partida: " + partida.idPartida +
                " | Fecha: " + partida.fecha +
                " | Modo: " + partida.modo_inicio;

            this.lista.appendChild(li);
        }
    }

    mostrarError(mensaje)
    {
        this.lista.textContent = mensaje;
    }
}