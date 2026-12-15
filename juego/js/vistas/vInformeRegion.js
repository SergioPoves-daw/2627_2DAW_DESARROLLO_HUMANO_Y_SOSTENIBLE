class vInformeRegion {
    constructor() {
        this.dialogo = document.getElementById("informeRegion");
        this.foto = document.getElementById("fotoInforme");
        this.barra = document.getElementById("barraInforme");
        this.titulo = document.getElementById("nombreInforme");

        this.foto.addEventListener("error", () => {
            this.foto.hidden = true;
        });
    }

    mostrar(informe) {
        if (this.dialogo.open) return;

        const porcentaje = valor => Number(valor).toLocaleString("es-ES") + "%";

        this.dialogo.dataset.resultado = informe.color;
        this.titulo.textContent = informe.region;
        document.getElementById("resultadoInforme").textContent = informe.resultado;
        document.getElementById("bienestarInforme").textContent =
            "Bienestar: " + porcentaje(informe.antes) + " → " + porcentaje(informe.despues);

        const relato = document.getElementById("relatoInforme");
        relato.textContent = informe.relato;
        relato.hidden = !informe.relato;

        this.foto.hidden = !informe.imagen;
        if (informe.imagen) {
            this.foto.alt = informe.alt;
            this.foto.src = "img/relatos/" + encodeURIComponent(informe.imagen);
        } else {
            this.foto.removeAttribute("src");
        }

        const lista = document.getElementById("efectosInforme");
        lista.replaceChildren();

        for (const efecto of informe.efectos) {
            const item = document.createElement("li");
            const cifra = document.createElement("strong");
            const signo = efecto.puntos > 0 ? "+" : "";
            cifra.textContent =
                efecto.region + " · " + signo + efecto.puntos.toLocaleString("es-ES") + " puntos";
            cifra.dataset.signo = efecto.puntos > 0 ? "positivo" : "negativo";

            const texto = document.createElement("p");
            texto.textContent = efecto.frase || "Elegiste «" + efecto.opcion + "».";

            item.append(cifra, texto);
            lista.append(item);
        }

        lista.hidden = informe.efectos.length === 0;

        this.barra.style.setProperty("--nivel", informe.antes / 100);
        this.dialogo.showModal();
        this.titulo.focus({ preventScroll: true });
        this.dialogo.scrollTop = 0;

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                if (this.dialogo.open) {
                    this.barra.style.setProperty("--nivel", informe.despues / 100);
                }
            });
        });
    }

    crearBoton(informe) {
        const boton = document.createElement("button");
        boton.type = "button";
        boton.className = "respuestaCaja";
        boton.textContent = "Ver informe de la región";
        boton.addEventListener("click", () => this.mostrar(informe));
        return boton;
    }
}
