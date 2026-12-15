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

        this.respuestas = document.getElementById("respuestasMapa");
        this.resultado = document.getElementById("resultadoRespuesta");
        this.progreso = document.getElementById("progresoPreguntas");
        this.tituloPregunta = document.getElementById("tituloPregunta");
        this.enunciadoPregunta = document.getElementById("enunciadoPregunta");

        this.botonEstadisticas = document.getElementById("btnEstadisticas");
        this.tarjetaEstadisticas = document.getElementById("tarjetaEstadisticas");
        this.porcentajeGlobal = document.getElementById("porcentajeGlobal");
        this.listaEstadisticas = document.getElementById("listaEstadisticas");
        this.imagenBienestarGlobal = document.getElementById("imagenBienestarGlobal");
    }

    // Situamos cada marcador según sus coordenadas en porcentaje.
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

    // Relacionamos el orden de los marcadores con los identificadores de la base de datos.
    actualizarRegiones(juego, idsRegionBD, media) {
        const mensaje = document.getElementById("mensajeMapa");
        if (juego.regionActiva === null && juego.ultimaRegion === null) {
            mensaje.textContent = "Elige dónde empezar a mejorar el mundo";
        } else {
            mensaje.textContent = "";
        }

        for (const boton of this.botones.querySelectorAll(".botonRegion")) {
            const idRegion = idsRegionBD[Number(boton.dataset.id) - 1];
            const region = juego.regiones[idRegion];

            if (!region) {
                continue;
            }
            const estado = this.obtenerEstadoRegion(region);
            boton.dataset.bienestar = estado.color;
            boton.setAttribute("aria-disabled", String(estado.color === "negro"));
            boton.setAttribute("aria-label", region.nombre + " · " + estado.texto);
        }
        document.getElementById("textoBienestarGlobal").textContent =
            "Bienestar global · " + Math.round(media) + "%";
        document.getElementById("barraBienestarGlobal").value = media;
        this.actualizarBarraBienestar(media);
    }

    actualizarMapa(datos) {
        this.mapa.style.transform = "translate(" + datos.x + "px, " + datos.y + "px) scale(" + datos.zoom + ")";
    }

    cambiarDimensiones(ancho, alto) {
        this.mapa.style.width = ancho + "px";
        this.mapa.style.height = alto + "px";
    }

    obtenerDimensiones() {
        return {
            ancho: this.contenedor.clientWidth,
            alto: this.contenedor.clientHeight,
            anchoImagen: this.imagen.naturalWidth,
            altoImagen: this.imagen.naturalHeight
        };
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

    mostrarErrorPregunta(mensaje) {
        this.respuestas.replaceChildren();
        this.resultado.textContent = "";
        this.progreso.textContent = "";
        this.enunciadoPregunta.textContent = mensaje;
    }

    // Mostramos el enunciado o el resumen cuando ya no quedan preguntas.
    mostrarPregunta(region, preguntas, decisiones) {
        this.respuestas.replaceChildren();
        this.resultado.textContent = "";
        const pregunta = preguntas[region.respondidos];

        this.tituloInfo.textContent = region.nombre;
        this.contenidoInfo.textContent = region.contexto;
        this.mostrarBanderas(region.banderas || []);
        this.tituloPregunta.textContent = region.nombre;
        this.mostrarHistorial(preguntas, decisiones);

        if (!pregunta) {
            this.progreso.textContent = region.respondidos + "/" + preguntas.length + " problemas resueltos";
            const estado = this.obtenerEstadoRegion(region);
            this.enunciadoPregunta.textContent = estado.texto + " · " + region.bienestar_actual + "% de bienestar";
            return;
        }

        this.progreso.textContent = "Problema " + (region.respondidos + 1) + " de " + preguntas.length;
        this.enunciadoPregunta.textContent = pregunta.enunciado;
    }

    // Cada botón comunica al controlador el identificador de su respuesta.
    mostrarOpciones(opciones, enviandoRespuesta, responder) {
        for (const opcion of opciones) {
            const boton = document.createElement("button");
            boton.type = "button";
            boton.className = "respuestaCaja";
            // Distingue las opciones que puede leer el narrador del botón que abre el informe.
            boton.dataset.opcion = opcion.opcion;
            boton.textContent = opcion.opcion + ". " + opcion.texto;
            boton.disabled = enviandoRespuesta;
            boton.addEventListener("click", function (evento) {
                evento.stopPropagation();
                responder(opcion.idSolucion);
            });
            this.respuestas.append(boton);
        }
    }

    mostrarBanderas(banderas) {
        this.banderasInfo.replaceChildren();
        for (const bandera of banderas) {
            const imagen = document.createElement("img");
            imagen.src = "img/banderas/" + encodeURIComponent(bandera.archivo);
            imagen.alt = "Bandera de " + bandera.pais;
            this.banderasInfo.append(imagen);
        }
        this.banderasInfo.hidden = banderas.length === 0;
    }

    ocultarTarjetas() {
        this.tarjetaInfo.classList.remove("visible");
        this.tarjetaPregunta.classList.remove("visible");
    }

    // Solo las regiones terminadas reciben un color según su bienestar.
    obtenerEstadoRegion(region) {
        const estado = String(region.estado || "").trim().toLowerCase();
        if (estado === "completada" || estado === "completado") {
            let bienestar = region.bienestar_actual;
            if (bienestar == null) {
                bienestar = region.bienestar_inicial;
            }
            bienestar = Number(bienestar);
            if (bienestar > 70) {
                return {color: "verde", texto: "Completado bien", resultado: "bien"};
            }
            if (bienestar >= 40) {
                return {color: "naranja", texto: "Completado regular", resultado: "regular"};
            }
            return {color: "rojo", texto: "Completado mal", resultado: "mal"};
        }
        if (estado === "bloqueada" || estado === "bloqueado") {
            return {color: "negro", texto: "Bloqueado"};
        }
        if (estado === "desbloqueable") {
            return {color: "gris", texto: "Desbloqueable"};
        }
        if (region.respondidos > 0) {
            return {color: "blanco", texto: "En curso · " + region.respondidos + "/4"};
        }
        return {color: "blanco", texto: "Desbloqueado"};
    }

    formatearPuntos(puntos) {
        let signo = "";
        if (puntos > 0) {
            signo = "+";
        }
        return signo + puntos.toLocaleString("es-ES") + " puntos";
    }

    // Separamos el balance de la región de los cambios de cada respuesta.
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
            this.temporizadorRegion = setTimeout(function () {
                avisoRegion.replaceChildren();
            }, 4500);
        }

        const aviso = document.getElementById("avisoPuntos");
        clearTimeout(this.temporizadorAviso);
        aviso.replaceChildren();
        for (const cambio of cambios) {
            const puntos = cambio.puntos;
            const fila = document.createElement("div");
            fila.className = "avisoPuntosFila";
            if (puntos > 0) {
                fila.dataset.signo = "positivo";
            } else if (puntos < 0) {
                fila.dataset.signo = "negativo";
            } else {
                fila.dataset.signo = "neutro";
            }
            const cifra = document.createElement("strong");
            cifra.textContent = this.formatearPuntos(puntos);
            const region = document.createElement("span");
            region.textContent = cambio.nombre;
            fila.append(cifra, region);
            aviso.append(fila);
        }

        if (cambios.length === 0) {
            const fila = document.createElement("div");
            fila.className = "avisoPuntosFila";
            fila.textContent = "0 puntos · Sin cambios de bienestar";
            aviso.append(fila);
        }

        this.temporizadorAviso = setTimeout(function () {
            aviso.replaceChildren();
        }, 2000);
    }

    // Buscamos la opción que eligió el jugador en cada pregunta respondida.
    mostrarHistorial(preguntas, decisiones) {
        const historial = document.getElementById("historialRespuestas");
        const lista = document.getElementById("listaRespuestasAnteriores");
        lista.replaceChildren();

        for (const pregunta of preguntas) {
            const decision = decisiones[pregunta.idProblema];
            if (!decision) {
                continue;
            }
            let opcion;
            for (const alternativa of pregunta.opciones) {
                if (alternativa.idSolucion === decision.idSolucion) {
                    opcion = alternativa;
                    break;
                }
            }
            const fila = document.createElement("li");
            const enunciado = document.createElement("p");
            enunciado.textContent = pregunta.enunciado;
            const respuesta = document.createElement("strong");
            respuesta.textContent = "Elegiste " + opcion.opcion + ". " + opcion.texto;
            const efectos = document.createElement("p");
            const textos = [];
            for (const cambio of decision.cambios) {
                textos.push(cambio.nombre + " · " + this.formatearPuntos(cambio.puntos));
            }
            if (textos.length > 0) {
                efectos.textContent = textos.join(" / ");
            } else {
                efectos.textContent = "Sin cambios de bienestar";
            }
            fila.append(enunciado, respuesta, efectos);
            lista.append(fila);
        }

        historial.hidden = lista.childElementCount === 0;
        if (historial.hidden) {
            historial.open = false;
        }
    }

    // Calculamos la media con los valores disponibles y creamos una tarjeta por región.
    mostrarEstadisticas(regiones) {
        let suma = 0;
        let cantidad = 0;
        this.listaEstadisticas.replaceChildren();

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

            let bienestar = NaN;
            if (region.bienestar_actual != null) {
                bienestar = Number(region.bienestar_actual);
            } else if (region.bienestar_inicial != null) {
                bienestar = Number(region.bienestar_inicial);
            }

            // Las regiones bloqueadas también cuentan para la media.
            if (Number.isFinite(bienestar)) {
                suma += bienestar;
                cantidad++;
            }
            const disponible = !bloqueada && Number.isFinite(bienestar);
            const progreso = document.createElement("section");
            progreso.className = "progresoRegion";

            const barra = document.createElement("progress");
            barra.className = "barraRegion";
            barra.max = 100;
            barra.value = 0;
            if (disponible) {
                barra.value = Math.min(100, Math.max(0, bienestar));
            }
            barra.setAttribute("aria-label", "Bienestar de " + region.nombre);
            if (!disponible) {
                barra.setAttribute("aria-hidden", "true");
            }
            const porcentaje = document.createElement("span");
            porcentaje.className = "porcentaje";
            porcentaje.setAttribute("aria-hidden", "true");
            if (disponible) {
                porcentaje.textContent = barra.value + "%";
            } else {
                porcentaje.textContent = "—";
            }

            progreso.append(barra, porcentaje);
            tarjeta.append(nombre, indicador, progreso);
            this.listaEstadisticas.appendChild(tarjeta);
        }

        let media = 0;
        if (cantidad > 0) {
            media = suma / cantidad;
        }
        this.porcentajeGlobal.textContent = Math.round(media) + "%";
    }

    // Las imágenes del indicador van de diez en diez.
    actualizarBarraBienestar(media) {
        if (!this.imagenBienestarGlobal || !Number.isFinite(media)) {
            return;
        }
        let bienestar = Math.max(0, Math.min(100, media));
        let intervalo = Math.floor(bienestar / 10) * 10;
        this.imagenBienestarGlobal.src = "img/bienestar_" + intervalo + ".png";
        this.imagenBienestarGlobal.alt = "Bienestar global: " + bienestar.toFixed(2) + "%";
    }

    ocultarEstadisticas() {
        this.tarjetaEstadisticas.classList.remove("visible");
        this.tarjetaEstadisticas.setAttribute("aria-hidden", "true");
    }

    alternarEstadisticas() {
        const visible = this.tarjetaEstadisticas.classList.toggle("visible");
        this.tarjetaEstadisticas.setAttribute("aria-hidden", String(!visible));
    }
}
