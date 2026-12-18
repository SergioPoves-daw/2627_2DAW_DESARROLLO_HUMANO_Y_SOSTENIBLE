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
        this.barraGlobal = document.getElementById("barraBienestarGlobal");
        this.cifraGlobal = document.getElementById("cifraBienestarGlobal");
        this.cifraRegion = document.getElementById("cifraBienestarRegion");
        this.avisoCritico = document.getElementById("avisoCritico");
        this.formato = new Intl.NumberFormat("es-ES", { maximumFractionDigits: 2 });
        this.movimientoReducido = matchMedia("(prefers-reduced-motion: reduce)");
        this.contadores = new Map();
        this.umbralCritico = 40;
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
    actualizarRegiones(juego, idsRegionBD, media, regionesAnteriores) {
        const mensaje = document.getElementById("mensajeMapa");
        if (juego.regionActiva === null && juego.ultimaRegion === null) {
            mensaje.textContent = "Elige dónde empezar a mejorar el mundo";
        } else {
            mensaje.textContent = "";
        }

        const nuevasCriticas = [];
        for (const boton of this.botones.querySelectorAll(".botonRegion")) {
            const idRegion = idsRegionBD[Number(boton.dataset.id) - 1];
            const region = juego.regiones[idRegion];

            if (!region) {
                continue;
            }
            boton.dataset.regionBd = idRegion;
            const estado = this.obtenerEstadoRegion(region);
            boton.dataset.bienestar = estado.color;
            boton.setAttribute("aria-disabled", String(estado.color === "negro"));
            boton.setAttribute("aria-label", region.nombre + " · " + estado.texto);

            // Comparamos por ID para incluir regiones vecinas y aplicar los límites reales de 0 a 100.
            const anterior = regionesAnteriores?.[idRegion];
            if (anterior) {
                const antes = Number(anterior.bienestar_actual);
                const ahora = Number(region.bienestar_actual);
                const puntos = Math.round((ahora - antes) * 100) / 100;
                if (puntos !== 0) {
                    this.mostrarImpacto(boton, puntos);
                }
                if (antes >= this.umbralCritico && ahora < this.umbralCritico) {
                    nuevasCriticas.push(region.nombre + " (" + this.formato.format(ahora) + " %)");
                }
            }
        }
        this.actualizarContador(this.cifraGlobal, media, this.barraGlobal);
        if (regionesAnteriores) {
            this.mostrarAlertaCritica(nuevasCriticas);
        }
    }

    actualizarMapa(datos) {
        this.mapa.style.transform = "translate(" + datos.x + "px, " + datos.y + "px) scale(" + datos.zoom + ")";
        if (datos.zoom !== this.zoom) {
            this.zoom = datos.zoom;
            this.botones.style.setProperty("--escala-puntos", 1 / datos.zoom);
        }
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
        this.resaltarRegiones([]);
        this.respuestas.replaceChildren();
        this.resultado.textContent = "";
        const pregunta = preguntas[region.respondidos];

        this.tituloInfo.textContent = region.nombre;
        if (this.idRegionMostrada !== region.idRegion) {
            this.detenerContador(this.cifraRegion);
            this.idRegionMostrada = region.idRegion;
        }
        this.actualizarContador(this.cifraRegion, Number(region.bienestar_actual));
        this.contenidoInfo.textContent = region.contexto;
        this.mostrarBanderas(region.banderas || []);
        this.tituloPregunta.textContent = region.nombre;
        this.mostrarHistorial(preguntas, decisiones);
        this.enunciadoPregunta.toggleAttribute("data-resumen", !pregunta);

        if (!pregunta) {
            this.progreso.textContent = region.respondidos + "/" + preguntas.length + " problemas resueltos";
            const estado = this.obtenerEstadoRegion(region);
            this.enunciadoPregunta.textContent = estado.texto + " · " + region.bienestar_actual + "% de bienestar";
            return;
        }

        this.progreso.textContent = "Problema " + (region.respondidos + 1) + " de " + preguntas.length;
        FormatoPregunta.mostrar(this.enunciadoPregunta, pregunta.enunciado);
    }

    // Cada botón comunica al controlador el identificador de su respuesta.
    mostrarOpciones(opciones, enviandoRespuesta, responder) {
        for (const opcion of opciones) {
            const boton = document.createElement("button");
            boton.type = "button";
            boton.className = "respuestaCaja";
            // Distingue las opciones que puede leer el narrador del botón que abre el informe.
            boton.dataset.opcion = opcion.opcion;
            FormatoPregunta.mostrar(boton, opcion.opcion + ". " + opcion.texto, 1);
            boton.disabled = enviandoRespuesta;
            const regiones = opcion.regionesAfectadas || [];
            if (regiones.length > 0) {
                boton.addEventListener("pointerenter", evento => {
                    if (evento.pointerType === "mouse") this.resaltarRegiones(regiones);
                });
                boton.addEventListener("pointerleave", () => {
                    this.resaltarRegiones(boton.matches(":focus-visible") ? regiones : []);
                });
                boton.addEventListener("focus", () => {
                    if (boton.matches(":focus-visible")) this.resaltarRegiones(regiones);
                });
                boton.addEventListener("blur", () => this.resaltarRegiones([]));
            }
            boton.addEventListener("click", function (evento) {
                evento.stopPropagation();
                responder(opcion.idSolucion);
            });
            this.respuestas.append(boton);
        }
    }

    resaltarRegiones(regiones) {
        for (const boton of this.botones.querySelectorAll(".botonRegion")) {
            boton.classList.toggle("regionPrevista", regiones.includes(Number(boton.dataset.regionBd)));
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
        this.resaltarRegiones([]);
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
            if (bienestar >= this.umbralCritico) {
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

    formatearVariacion(puntos) {
        return (puntos > 0 ? "+" : "") + this.formato.format(puntos);
    }

    // Separamos el balance de la región de los cambios de cada respuesta.
    mostrarAvisoPuntos(cambios, solucionada, racha = 0) {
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
            cifra.textContent = this.formatearVariacion(puntos);
            const unidad = document.createElement("span");
            unidad.textContent = " puntos";
            cifra.append(unidad);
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

        if (racha >= 3) {
            const mensajeRacha = document.createElement("p");
            mensajeRacha.className = "avisoRacha";
            mensajeRacha.textContent = racha + " decisiones seguidas mejorando el bienestar global";
            aviso.append(mensajeRacha);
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
                textos.push(cambio.nombre + " · " + this.formatearVariacion(cambio.puntos) + " puntos");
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

    mostrarEstadisticas(regiones, media) {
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

            if (bienestar < this.umbralCritico) {
                tarjeta.classList.add("critica");
                indicador.textContent += " · Bienestar crítico";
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
                porcentaje.textContent = this.formato.format(barra.value) + "%";
            } else {
                porcentaje.textContent = "—";
            }

            progreso.append(barra, porcentaje);
            tarjeta.append(nombre, indicador, progreso);
            this.listaEstadisticas.appendChild(tarjeta);
        }

        this.porcentajeGlobal.textContent = this.formato.format(media) + "%";
    }

    detenerContador(elemento) {
        const contador = this.contadores.get(elemento);
        if (contador) {
            cancelAnimationFrame(contador.fotograma);
            this.contadores.delete(elemento);
        }
        delete elemento.dataset.signo;
    }

    // Si llega otra respuesta durante la animación, partimos de la cifra visible.
    actualizarContador(elemento, valor, barra) {
        const anterior = this.contadores.get(elemento);
        if (anterior?.destino === valor) {
            return;
        }
        this.detenerContador(elemento);
        const contador = { destino: valor, actual: valor };
        this.contadores.set(elemento, contador);
        const pintar = (actual) => {
            contador.actual = actual;
            elemento.textContent = this.formato.format(actual) + "%";
            if (barra) {
                barra.value = actual;
            }
        };
        if (!anterior || this.movimientoReducido.matches) {
            pintar(valor);
            return;
        }
        let inicio;
        elemento.dataset.signo = valor > anterior.destino ? "positivo" : "negativo";
        const avanzar = (tiempo) => {
            inicio ??= tiempo;
            const progreso = (tiempo - inicio) / 400;
            if (progreso >= 1 || this.movimientoReducido.matches) {
                pintar(valor);
                delete elemento.dataset.signo;
                return;
            }
            pintar(anterior.actual + (valor - anterior.actual) * progreso);
            contador.fotograma = requestAnimationFrame(avanzar);
        };
        contador.fotograma = requestAnimationFrame(avanzar);
    }

    mostrarImpacto(boton, puntos) {
        const impacto = document.createElement("span");
        impacto.className = "impactoRegion";
        impacto.setAttribute("aria-hidden", "true");
        impacto.dataset.signo = puntos > 0 ? "positivo" : "negativo";
        const cifra = document.createElement("strong");
        cifra.textContent = this.formatearVariacion(puntos);
        impacto.append(cifra);
        boton.replaceChildren(impacto);
        setTimeout(() => impacto.remove(), 1400);
    }

    mostrarAlertaCritica(regiones) {
        clearTimeout(this.temporizadorCritico);
        this.avisoCritico.textContent = "";
        if (regiones.length > 0) {
            this.avisoCritico.textContent = "Bienestar crítico · " + regiones.join(" · ");
            this.temporizadorCritico = setTimeout(() => {
                this.avisoCritico.textContent = "";
            }, 4000);
        }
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
