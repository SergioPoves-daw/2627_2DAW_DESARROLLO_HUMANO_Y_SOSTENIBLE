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
        this.banderasInfo = document.getElementById("banderasInfo");

        this.tituloPregunta = document.getElementById("tituloPregunta");
        this.enunciadoPregunta = document.getElementById("enunciadoPregunta");

        this.botonEstadisticas = document.getElementById("btnEstadisticas");
        this.tarjetaEstadisticas = document.getElementById("tarjetaEstadisticas");
        this.porcentajeGlobal = document.getElementById("porcentajeGlobal");
        this.listaEstadisticas = document.getElementById("listaEstadisticas");
        this.imagenBienestarGlobal = document.getElementById("imagenBienestarGlobal");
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
        this.mostrarBanderas([]);

        this.tituloPregunta.textContent = nombreRegion;
        this.enunciadoPregunta.textContent = "";

        this.tarjetaInfo.classList.add("visible");
        this.tarjetaPregunta.classList.add("visible");
    }

    mostrarBanderas(banderas) {
        const imagenes = banderas.map(({ archivo, pais }) => {
            const imagen = document.createElement("img");
            imagen.src = "img/banderas/" + encodeURIComponent(archivo);
            imagen.alt = "Bandera de " + pais;
            return imagen;
        });
        this.banderasInfo.replaceChildren(...imagenes);
        this.banderasInfo.hidden = imagenes.length === 0;
    }

    ocultarTarjetas() {
        this.tarjetaInfo.classList.remove("visible");
        this.tarjetaPregunta.classList.remove("visible");
    }

    obtenerEstadoRegion(region) {
        const estado = String(region.estado ?? "").trim().toLowerCase();
        if (estado === "completada" || estado === "completado") {
            const bienestar = Number(region.bienestar_actual ?? region.bienestar_inicial);
            if (bienestar > 70) return {color: "verde", texto: "Completado bien", resultado: "bien"};
            if (bienestar >= 40) return {color: "naranja", texto: "Completado regular", resultado: "regular"};
            return {color: "rojo", texto: "Completado mal", resultado: "mal"};
        }
        if (estado === "bloqueada" || estado === "bloqueado") {
            return {color: "negro", texto: "Bloqueado"};
        }
        if (estado === "desbloqueable") return {color: "gris", texto: "Desbloqueable"};
        if (region.respondidos > 0) return {color: "blanco", texto: "En curso · " + region.respondidos + "/4"};
        return {color: "blanco", texto: "Desbloqueado"};
    }

    formatearPuntos(puntos) {
        return (puntos > 0 ? "+" : "") + puntos.toLocaleString("es-ES") + " puntos";
    }

    mostrarAvisoPuntos(cambios, solucionada) {
        if (solucionada) {
            const avisoRegion = document.getElementById("avisoRegion");
            const estado = this.obtenerEstadoRegion(solucionada);
            const bienestar = Number(solucionada.bienestar_actual).toLocaleString("es-ES");
            const mensaje = document.createElement("strong");
            mensaje.className = "avisoRegionTexto";
            mensaje.dataset.bienestar = estado.color;
            mensaje.textContent = "Región solucionada " + estado.resultado + " con " + bienestar + "% de bienestar";
            clearTimeout(this.temporizadorRegion);
            avisoRegion.replaceChildren(mensaje);
            this.temporizadorRegion = setTimeout(() => avisoRegion.replaceChildren(), 4500);
        }


        const aviso = document.getElementById("avisoPuntos");
        clearTimeout(this.temporizadorAviso);
        const filas = cambios.map(({nombre, puntos}) => {
            const fila = document.createElement("div");
            fila.className = "avisoPuntosFila";
            fila.dataset.signo = puntos > 0 ? "positivo" : puntos < 0 ? "negativo" : "neutro";
            const cifra = document.createElement("strong");
            cifra.textContent = this.formatearPuntos(puntos);
            const region = document.createElement("span");
            region.textContent = nombre;
            fila.append(cifra, region);
            return fila;
        });
        if (!filas.length) {
            const fila = document.createElement("div");
            fila.className = "avisoPuntosFila";
            fila.textContent = "0 puntos · Sin cambios de bienestar";
            filas.push(fila);
        }
        aviso.replaceChildren(...filas);
        this.temporizadorAviso = setTimeout(() => aviso.replaceChildren(), 2000);
    }

    mostrarHistorial(preguntas, decisiones) {
        const historial = document.getElementById("historialRespuestas");
        const lista = document.getElementById("listaRespuestasAnteriores");
        lista.replaceChildren();

        for (const pregunta of preguntas) {
            const decision = decisiones[pregunta.idProblema];
            if (!decision) continue;
            const opcion = pregunta.opciones.find(respuesta => respuesta.idSolucion === decision.idSolucion);
            const fila = document.createElement("li");
            const enunciado = document.createElement("p");
            enunciado.textContent = pregunta.enunciado;
            const respuesta = document.createElement("strong");
            respuesta.textContent = "Elegiste " + opcion.opcion + ". " + opcion.texto;
            const efectos = document.createElement("p");
            efectos.textContent = decision.cambios.length
                ? decision.cambios.map(({nombre, puntos}) => nombre + " · " + this.formatearPuntos(puntos)).join(" / ")
                : "Sin cambios de bienestar";
            fila.append(enunciado, respuesta, efectos);
            lista.append(fila);
        }

        historial.hidden = lista.childElementCount === 0;
        if (historial.hidden) historial.open = false;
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
            const estado = this.obtenerEstadoRegion(region);
            const bloqueada = estado.color === "negro" || estado.color === "gris";
            tarjeta.className = "regionEstadistica";
            tarjeta.classList.toggle("bloqueada", bloqueada);

            const nombre = document.createElement("strong");
            nombre.textContent = region.nombre;

            const indicador = document.createElement("span");
            indicador.className = "estadoRegion";
            indicador.dataset.bienestar = estado.color;
            indicador.textContent = estado.texto;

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
    actualizarBarraBienestar(media)
    {
        if (!this.imagenBienestarGlobal || !Number.isFinite(media))
        {
            return;
        }
        let bienestar = Math.max(0, Math.min(100, media));
        let intervalo = Math.floor(bienestar / 10) * 10;
        this.imagenBienestarGlobal.src = "img/bienestar_" + intervalo + ".png";
        this.imagenBienestarGlobal.alt = "Bienestar global: " + bienestar.toFixed(2) + "%";
    }
    alternarEstadisticas() {
        const visible = this.tarjetaEstadisticas.classList.toggle("visible");
        this.tarjetaEstadisticas.setAttribute("aria-hidden", String(!visible));
    }

    mostrarLogro() {
        
    }
}