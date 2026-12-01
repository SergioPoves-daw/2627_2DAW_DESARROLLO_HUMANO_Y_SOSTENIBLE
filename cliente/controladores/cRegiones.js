class cRegiones
{
    constructor(modelo, vista)
    {
        this.modelo = modelo;
        this.vista = vista;

        this.vista.boton.addEventListener(
            "click", this.cargarRegiones.bind(this)
        );
    }

    async cargarRegiones()
    {
        try
        {
            let regiones = await this.modelo.obtenerRegiones();

            this.vista.mostrarRegiones(regiones);
        }
        catch (error)
        {
            this.vista.mostrarError(error.message);
        }
    }
}