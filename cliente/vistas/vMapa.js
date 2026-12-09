class vMapa {
    constructor() {
        this.contenedor = document.getElementById("contenedorMapa");

        this.mapa = document.getElementById("mapaZoom");

        this.imagen = document.getElementById("imagenMapa");

        this.botones = document.getElementById("botonesRegiones");
        this.tarjetaInfo = document.getElementById("tarjetaInfo");
        this.tarjetaPregunta = document.getElementById("tarjetaPregunta");

        this.tituloInfo = document.getElementById("tituloInfo");
        this.contenidoInfo = document.getElementById("contenidoInfo");

        this.tituloPregunta = document.getElementById("tituloPregunta");
        this.enunciadoPregunta = document.getElementById("enunciadoPregunta");

        this.botonEstadisticas = document.getElementById("btnEstadisticas");
        this.tarjetaEstadisticas = document.getElementById("tarjetaEstadisticas");
        this.porcentajeGlobal = document.getElementById("porcentajeGlobal");
        this.listaEstadisticas = document.getElementById("listaEstadisticas");
    }
    mostrarRegiones(regiones) {
        this.botones.innerHTML = "";
        for (let region of regiones) {
            let boton = document.createElement("button");
            boton.type = "button";
            boton.classList.add("botonRegion");
            boton.dataset.id = region.id;
            boton.title = region.nombre;
            boton.setAttribute("aria-label", region.nombre);
            boton.style.left = region.x + "%";
            boton.style.top = region.y + "%";
            this.botones.appendChild(boton);
        }
    }
    actualizarMapa(datos) {
        this.mapa.style.transform = "translate(" + datos.x + "px, " + datos.y + "px) scale(" + datos.zoom + ")";
    }
    cambiarDimensiones(ancho, alto) {
        this.mapa.style.width = ancho + "px";
        this.mapa.style.height = alto + "px";
    }
    obtenerDimensiones() {
        return { ancho: this.contenedor.clientWidth, alto: this.contenedor.clientHeight, anchoImagen: this.imagen.naturalWidth, altoImagen: this.imagen.naturalHeight };
    }
    obtenerPosicionRaton(evento) {
        let rect = this.contenedor.getBoundingClientRect();
        return { x: evento.clientX - rect.left, y: evento.clientY - rect.top };
    }
    mostrarArrastre() {
        this.contenedor.classList.add("arrastrando");
    }
    ocultarArrastre() {
        this.contenedor.classList.remove("arrastrando");
    }
    mostrarTarjetas(nombreRegion) {
        this.tituloInfo.textContent = nombreRegion;
        this.contenidoInfo.textContent = "";

        this.tituloPregunta.textContent = nombreRegion;
        this.enunciadoPregunta.textContent = "";

        this.tarjetaInfo.classList.add("visible");
        this.tarjetaPregunta.classList.add("visible");
    }

    ocultarTarjetas() {
        this.tarjetaInfo.classList.remove("visible");
        this.tarjetaPregunta.classList.remove("visible");
    }

    mostrarEstadisticas(regiones) {
        const porcentajes = regiones
            .map(r => Number(r.bienestar_inicial))
            .filter(Number.isFinite);

        const media = porcentajes.length
            ? porcentajes.reduce((total, valor) => total + valor, 0) / porcentajes.length
            : 0;

        this.porcentajeGlobal.textContent = Math.round(media) + "%";
        this.listaEstadisticas.innerHTML = "";

        for (const region of regiones) {
            const tarjeta = document.createElement("article");
            const estado = String(region.estado || "").toLowerCase();
            const desbloqueada = !estado || estado === "desbloqueada" || estado === "completada";

            tarjeta.className = "regionEstadistica" +
                (desbloqueada ? "" : " bloqueada");

            const nombre = document.createElement("strong");
            nombre.textContent = region.nombre;

            const porcentaje = document.createElement("div");
            porcentaje.className = "porcentaje";
            porcentaje.textContent = desbloqueada
                ? Number(region.bienestar_inicial) + "%"
                : "—";

            tarjeta.append(nombre, porcentaje);
            this.listaEstadisticas.appendChild(tarjeta);
        }
    }

    alternarEstadisticas() {
        const visible = this.tarjetaEstadisticas.classList.toggle("visible");
        this.tarjetaEstadisticas.setAttribute("aria-hidden", String(!visible));
    }
}