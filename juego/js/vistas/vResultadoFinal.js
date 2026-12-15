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

        this.boton.addEventListener("click", () => this.mostrar());
        this.dialogo.addEventListener("close", () => {
            cancelAnimationFrame(this.animacion);
            this.particulas.replaceChildren();
            if (!this.dialogo.open) window.musica.volverAlMapa(this.color);
        });
    }

    actualizar(regiones, bienestar, token) {
        const terminada = regiones.length > 0
            && regiones.every(region => region.estado === "completada");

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
        this.color = bienestar > 70 ? "verde" : bienestar >= 40 ? "naranja" : "rojo";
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
        const decisiones = regiones.reduce((total, region) => total + Number(region.respondidos), 0);
        document.getElementById("decisionesFinal").textContent = this.formato.format(decisiones);

        const informe = document.getElementById("informeRegion");
        if (informe.open) {
            informe.addEventListener("close", () => this.mostrar(), { once: true });
        } else {
            this.mostrar();
        }
    }

    mostrar() {
        if (!this.disponible || this.dialogo.open) return;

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

        const avanzar = tiempo => {
            const avance = Math.min(1, (tiempo - inicio) / 1100);
            this.pintarPuntuacion(this.bienestar * (1 - (1 - avance) ** 3));
            if (avance < 1) this.animacion = requestAnimationFrame(avanzar);
        };
        this.animacion = requestAnimationFrame(avanzar);
    }

    reproducirFinalUnaVez() {
        if (this.finalSonado) return 0;
        this.finalSonado = true;

        if (this.tokenPartida) {
            try {
                if (sessionStorage.getItem(this.claveSonido) === this.tokenPartida) return 0;
                sessionStorage.setItem(this.claveSonido, this.tokenPartida);
            } catch {
                // En esta página se conserva el control mediante finalSonado.
            }
        }

        const sonidos = { verde: "finalVerde", naranja: "finalNaranja", rojo: "finalRojo" };
        if (window.efectos.obtenerVolumen() === 0) return 0;

        window.efectos.reproducir(sonidos[this.color]);
        return { verde: 3130, naranja: 2980, rojo: 3160 }[this.color];
    }

    pintarPuntuacion(valor) {
        this.cifra.textContent = this.formato.format(valor);
        this.medidor.style.setProperty("--nivel-final", valor + "%");
    }

    lanzarParticulas() {
        const cantidad = this.color === "verde" ? 32 : 18;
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
}
