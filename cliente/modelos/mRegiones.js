class mRegiones{
    constructor()
    {
        this.mRegiones=[];
    }

    async obtenerRegiones()
    {
        let respuesta= await fetch("../servidor/index.php?controlador=cRegiones&metodo=listarRegiones");
        if (!respuesta.ok)
        {
            throw new Error("Error al obtener las regiones");
        }

        this.regiones = await respuesta.json();

        return this.regiones;
    }
}