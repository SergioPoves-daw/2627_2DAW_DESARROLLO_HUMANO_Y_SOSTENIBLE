class mPartidas
{
    constructor()
    {
        this.partidas = [];
    }

    async obtenerPartidas()
    {
        let respuesta = await fetch("../servidor/index.php?controlador=cPartidas&metodo=listarPartidas");

        if (!respuesta.ok)
        {
            if (respuesta.status === 401)
            {
                throw new Error("Tienes que iniciar sesión");
            }

            throw new Error("Error al obtener las partidas");
        }

        this.partidas = await respuesta.json();

        return this.partidas;
    }
}