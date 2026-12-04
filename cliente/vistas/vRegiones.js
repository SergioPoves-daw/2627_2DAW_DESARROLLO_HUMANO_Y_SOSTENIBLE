class vRegiones
{
    constructor()
    {
        this.boton = document.getElementById("btnRegiones");
        this.lista = document.getElementById("listaRegiones");
    }

    mostrarRegiones(regiones)
    {
        this.lista.innerHTML = "";

        for (let region of regiones)
        {
            let li = document.createElement("li");

            li.textContent = region.nombre + " - " +
                region.bienestar_inicial + "%";

            this.lista.appendChild(li);
        }
    }

    mostrarError(mensaje)
    {
        this.lista.textContent = mensaje;
    }
}