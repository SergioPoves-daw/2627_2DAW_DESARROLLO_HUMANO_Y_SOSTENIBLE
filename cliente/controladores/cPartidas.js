class cPartidas
{
    constructor(modelo, vista)
    {
        this.modelo = modelo;
        this.vista = vista;

        this.vista.boton.addEventListener(
            "click", this.cargarPartidas.bind(this)
        );
    }

    async cargarPartidas()
    {
        try
        {
            let partidas = await this.modelo.obtenerPartidas();

            this.vista.mostrarPartidas(partidas);
        }
        catch (error)
        {
            this.vista.mostrarError(error.message);
        }
    }
}