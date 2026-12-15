class mPartidas {
    constructor() {
        this.url = "../administracion/index.php";
    }

    // Si ha caducado la sesión, volvemos al formulario de acceso.
    async listarPartidas() {
        const respuesta = await fetch(this.url + "?controlador=cPartidas&metodo=listarPartidas");

        if (respuesta.status === 401) {
            window.location.href = this.url + "?controlador=cUsuario&metodo=iniciarSesion";

            throw new Error("Debes iniciar sesión.");
        }
        if (!respuesta.ok) {
            throw new Error("Error al obtener las partidas.");
        }
        const partidas = await respuesta.json();
        return partidas;
    }
}
