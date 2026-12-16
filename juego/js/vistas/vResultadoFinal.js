class vResultadoFinal {
    constructor() {
        this.dialogo = document.getElementById("resultadoFinal");
        this.boton = document.getElementById("verResultadoFinal");
        this.cifra = document.getElementById("cifraFinal");
        this.medidor = document.getElementById("medidorFinal");
        this.particulas = document.getElementById("particulasFinal");
        this.formato = new Intl.NumberFormat("es-ES", { maximumFractionDigits: 2 });
        this.animacion = 0;
        this.disponible = false;
        this.finalSonado = false;

        this.boton.addEventListener("click", this.mostrar.bind(this));
        this.dialogo.addEventListener("close", this.cerrar.bind(this));
        this.logrosFinales = document.getElementById("logrosFinalesLista");
    }

    cerrar() {
        cancelAnimationFrame(this.animacion);
        this.particulas.replaceChildren();
        if (!this.dialogo.open) {
            window.musica.volverAlMapa(this.color);
        }
    }

    // Abrimos el resultado al completar todas las regiones y cerrar el informe pendiente.
    actualizar(regiones, bienestar, token, logros = []) {
        this.mostrarLogros(logros);
        
        let terminada = regiones.length > 0;
        for (const region of regiones) {
            if (region.estado !== "completada") {
                terminada = false;
                break;
            }
        }

        this.boton.hidden = !terminada;
        if (!terminada || this.disponible) {
            this.disponible = terminada;
            return;
        }

        this.disponible = true;
        this.claveSonido = "impactoGlobal.ultimoFinalSonado";
        this.tokenPartida = token;
        this.finalSonado = false;
        this.bienestar = Math.round(bienestar * 100) / 100;
        if (bienestar > 70) {
            this.color = "verde";
        } else if (bienestar >= 40) {
            this.color = "naranja";
        } else {
            this.color = "rojo";
        }
        const titulos = {
            verde: "Un mundo que prospera",
            naranja: "Un equilibrio frágil",
            rojo: "Un planeta bajo presión"
        };

        this.dialogo.dataset.resultado = this.color;
        document.getElementById("tituloFinal").textContent = titulos[this.color];
        this.medidor.setAttribute("aria-valuenow", this.bienestar);
        this.medidor.setAttribute("aria-valuetext", this.formato.format(this.bienestar) + " %");
        document.getElementById("regionesFinal").textContent = this.formato.format(regiones.length);
        let decisiones = 0;
        for (const region of regiones) {
            decisiones += Number(region.respondidos);
        }
        document.getElementById("decisionesFinal").textContent = this.formato.format(decisiones);

        const informe = document.getElementById("informeRegion");
        if (informe.open) {
            informe.addEventListener("close", this.mostrar.bind(this), { once: true });
        } else {
            this.mostrar();
        }
    }

    // Respetamos la preferencia del usuario de reducir las animaciones.
    mostrar() {
        if (!this.disponible || this.dialogo.open) {
            return;
        }
        this.dialogo.showModal();
        const espera = this.reproducirFinalUnaVez();
        window.musica.reproducirFinal(this.color, espera);
        if (matchMedia("(prefers-reduced-motion: reduce)").matches) {
            this.pintarPuntuacion(this.bienestar);
            return;
        }

        this.pintarPuntuacion(0);
        this.lanzarParticulas();
        const inicio = performance.now();

        const vista = this;
        function avanzar(tiempo) {
            const avance = Math.min(1, (tiempo - inicio) / 1100);
            // Al acercarse al resultado, el contador avanza cada vez más despacio.
            const proporcion = 1 - (1 - avance) ** 3;
            vista.pintarPuntuacion(vista.bienestar * proporcion);
            if (avance < 1) {
                vista.animacion = requestAnimationFrame(avanzar);
            }
        }
        this.animacion = requestAnimationFrame(avanzar);
    }

    // Recordamos la partida para no repetir el sonido al reabrir el resultado.
    reproducirFinalUnaVez() {
        if (this.finalSonado) {
            return 0;
        }
        this.finalSonado = true;

        if (this.tokenPartida) {
            try {
                if (sessionStorage.getItem(this.claveSonido) === this.tokenPartida) {
                    return 0;
                }
                sessionStorage.setItem(this.claveSonido, this.tokenPartida);
            } catch {
                // En esta página se conserva el control mediante finalSonado.
            }
        }

        const sonidos = { verde: "finalVerde", naranja: "finalNaranja", rojo: "finalRojo" };
        if (window.efectos.obtenerVolumen() === 0) {
            return 0;
        }
        window.efectos.reproducir(sonidos[this.color]);
        const duraciones = { verde: 3130, naranja: 2980, rojo: 3160 };
        return duraciones[this.color];
    }

    // La cifra y la barra avanzan al mismo tiempo.
    pintarPuntuacion(valor) {
        this.cifra.textContent = this.formato.format(valor);
        this.medidor.style.setProperty("--nivel-final", valor + "%");
    }

    // Repartimos las partículas alrededor del centro con distintas distancias y retrasos.
    lanzarParticulas() {
        let cantidad = 18;
        if (this.color === "verde") {
            cantidad = 32;
        }
        const fragmento = document.createDocumentFragment();

        for (let indice = 0; indice < cantidad; indice++) {
            const particula = document.createElement("i");
            const angulo = indice * 2.39996;
            const distancia = 7 + indice % 7 * 1.8;
            particula.style.setProperty("--x", Math.cos(angulo) * distancia + "rem");
            particula.style.setProperty("--y", Math.sin(angulo) * distancia + "rem");
            particula.style.setProperty("--giro", indice * 39 + "deg");
            particula.style.setProperty("--espera", indice % 9 * 24 + "ms");
            fragmento.append(particula);
        }
        this.particulas.replaceChildren(fragmento);
    }

    // Mostrar todos los logros desbloqueados durante la partida
    mostrarLogros(logros) {
        this.logrosFinales.replaceChildren();

        for (const logro of logros) {
            const elemento = document.createElement("button");
            elemento.type = "button";
            elemento.className = "logroFinalIcono";

            elemento.setAttribute(
                "aria-label",
                `${logro.nombre}: ${logro.descripcion}`
            );

            // Icono del logro.
            const icono = document.createElement("span");
            icono.textContent = logro.icono;

            // Tooltip.
            const tooltip = document.createElement("div");
            tooltip.className = "logroFinalTooltip";

            const titulo = document.createElement("strong");
            titulo.textContent = logro.nombre;

            const descripcion = document.createElement("p");
            descripcion.textContent = logro.descripcion;

            tooltip.append(titulo, descripcion);
            elemento.append(icono, tooltip);

            this.logrosFinales.append(elemento);
        }
    }

}
