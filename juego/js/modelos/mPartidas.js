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
    // Solicitamos una partida nueva en la ranura seleccionada.
    async crearPartida(ranura, idPartida) {
        const datos = new URLSearchParams();

        datos.append("ranura", ranura);

        if (idPartida) {
            datos.append("idPartida", idPartida);
        }

        const respuesta = await fetch("api/juegoMapa.php", {
            method: "POST",
            headers: {
                "X-Juego-Accion": "nueva"
            },
            body: datos
        });

        if (respuesta.status === 401) {
            window.location.href = this.url + "?controlador=cUsuario&metodo=iniciarSesion";
            throw new Error("Debes iniciar sesión.");
        }

        const juego = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(juego.error || "No se pudo crear la partida.");
        }

        return juego;
    }
}
