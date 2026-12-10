class vMapa {
    constructor() {
        this.contenedor = document.getElementById("contenedorMapa");

        this.mapa = document.getElementById("mapaZoom");
        this.imagenBienestarGlobal = document.getElementById("imagenBienestarGlobal");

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
    actualizarBarraBienestar(intervalo, bienestar)
    {
        this.imagenBienestarGlobal.src = "img/bienestar_" + intervalo + ".png";
        this.imagenBienestarGlobal.alt = "Bienestar global: " + bienestar.toFixed(2) + "%";
    }

    mostrarEstadisticas(regiones) {
        const porcentajes = regiones
            .map(region => Number(region.bienestar_actual ?? region.bienestar_inicial ?? NaN))
            .filter(Number.isFinite);

        const media = porcentajes.length
            ? porcentajes.reduce((total, valor) => total + valor, 0) / porcentajes.length
            : 0;

        this.porcentajeGlobal.textContent = Math.round(media) + "%";
        this.listaEstadisticas.innerHTML = "";

        for (const region of regiones) {
            const tarjeta = document.createElement("article");
            const estado = String(region.estado ?? "").trim().toLowerCase();
            const completada = estado === "completada" || estado === "completado";
            const bloqueada = estado === "bloqueada" || estado === "bloqueado";
            tarjeta.className = "regionEstadistica";
            tarjeta.classList.toggle("completada", completada);
            tarjeta.classList.toggle("bloqueada", bloqueada);

            const nombre = document.createElement("strong");
            nombre.textContent = region.nombre;

            const indicador = document.createElement("span");
            indicador.className = "estadoRegion";
            indicador.textContent = completada ? "Completado" : bloqueada ? "Bloqueado" : "Desbloqueado";

            const bienestar = Number(region.bienestar_actual ?? region.bienestar_inicial ?? NaN);
            const disponible = !bloqueada && Number.isFinite(bienestar);
            const progreso = document.createElement("section");
            progreso.className = "progresoRegion";

            const barra = document.createElement("progress");
            barra.className = "barraRegion";
            barra.max = 100;
            barra.value = disponible ? Math.min(100, Math.max(0, bienestar)) : 0;
            barra.setAttribute("aria-label", "Bienestar de " + region.nombre);
            if (!disponible) barra.setAttribute("aria-hidden", "true");

            const porcentaje = document.createElement("span");
            porcentaje.className = "porcentaje";
            porcentaje.setAttribute("aria-hidden", "true");
            porcentaje.textContent = disponible ? barra.value + "%" : "—";

            progreso.append(barra, porcentaje);
            tarjeta.append(nombre, indicador, progreso);
            this.listaEstadisticas.appendChild(tarjeta);
        }
    }

    alternarEstadisticas() {
        const visible = this.tarjetaEstadisticas.classList.toggle("visible");
        this.tarjetaEstadisticas.setAttribute("aria-hidden", String(!visible));
    }
}