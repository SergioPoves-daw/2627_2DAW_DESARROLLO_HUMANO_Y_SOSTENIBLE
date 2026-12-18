
class vLogro {
    constructor(catalogo) {
        // Cargar CSS.
        const css = document.createElement("link");
        css.rel = "stylesheet";
        css.href = "css/styleLogro.css";
        document.head.appendChild(css);

        this.colaLogros = [];
        this.mostrandoLogro = false;
        this.temporizador = null;

        // Contenedor principal.
        this.contenedor = document.createElement("div");
        this.contenedor.id = "notificacionesLogros";

        // Icono.
        this.icono = document.createElement("div");
        this.icono.className = "notificacionLogroIcono";

        // Información.
        this.informacion = document.createElement("div");
        this.informacion.className = "notificacionLogroInformacion";

        // Título.
        this.titulo = document.createElement("h3");
        this.titulo.className = "notificacionLogroTitulo";
        this.titulo.textContent = "¡Logro desbloqueado!";

        // Nombre.
        this.nombre = document.createElement("p");
        this.nombre.className = "notificacionLogroNombre";

        // Descripción.
        this.descripcion = document.createElement("p");
        this.descripcion.className = "notificacionLogroDescripcion";

        // Construir estructura.
        this.informacion.append(
            this.titulo,
            this.nombre,
            this.descripcion
        );

        this.contenedor.append(
            this.icono,
            this.informacion
        );

        // Añadir al documento.
        document.body.appendChild(this.contenedor);

        this.tarjeta = document.getElementById("tarjetaLogros");
        this.boton = document.getElementById("btnLogros");
        this.cerrar = document.getElementById("cerrarLogros");
        this.contador = document.getElementById("contadorLogros");
        const lista = document.getElementById("listaLogros");
        this.filas = new Map();

        for (const logro of catalogo) {
            const fila = document.createElement("li");
            const icono = document.createElement("span");
            const contenido = document.createElement("div");
            const nombre = document.createElement("strong");
            const requisito = document.createElement("p");
            const estado = document.createElement("small");

            icono.className = "iconoCatalogoLogro";
            icono.setAttribute("aria-hidden", "true");
            icono.textContent = logro.icono;
            nombre.textContent = logro.nombre;
            requisito.textContent = logro.descripcion;
            contenido.append(nombre, requisito, estado);
            fila.append(icono, contenido);
            lista.append(fila);
            this.filas.set(logro.id, { fila, estado });
        }
        this.actualizarCatalogo([]);
    }

    actualizarCatalogo(logros) {
        const ids = new Set(logros.map(logro => logro.id));
        let conseguidos = 0;
        for (const [id, { fila, estado }] of this.filas) {
            const conseguido = ids.has(id);
            if (conseguido) conseguidos++;
            fila.classList.toggle("pendiente", !conseguido);
            estado.textContent = conseguido ? "Conseguido" : "Pendiente";
        }
        const resumen = this.filas.size
            ? conseguidos + " de " + this.filas.size + " logros conseguidos"
            : "No se pudo cargar el catálogo de logros.";
        if (this.contador.textContent !== resumen) this.contador.textContent = resumen;
    }

    mostrarCatalogo(visible) {
        if (visible && !this.tarjeta.classList.contains("visible")) this.tarjeta.scrollTop = 0;
        this.tarjeta.classList.toggle("visible", visible);
        this.tarjeta.inert = !visible;
        this.boton.setAttribute("aria-expanded", String(visible));
    }

    // Añadir logros a la cola.
    mostrar(logros) {
        this.colaLogros.push(...logros);

        // Si no se está mostrando un logro y hay más, pasa al siguiente
        if (!this.mostrandoLogro) {
            this.mostrarSiguiente();
        }
    }

    // Mostrar el siguiente logro.
    mostrarSiguiente() {
        if (this.colaLogros.length === 0) {
            this.mostrandoLogro = false;
            return;
        }

        this.mostrandoLogro = true;

        const logro = this.colaLogros.shift();

        this.mostrarLogro(logro);
    }

    // Mostrar una notificación.
    mostrarLogro(logro) {
        // Introducir los datos del logro.
        this.icono.textContent = logro.icono;
        this.nombre.textContent = logro.nombre;
        this.descripcion.textContent = logro.descripcion;

        // Mostrar la notificación.
        this.contenedor.classList.add("visible");

        // Esperar antes de ocultarla. Se muestra 3 segundos y se vuelve invisible
        this.temporizador = setTimeout(() => {
            this.contenedor.classList.remove("visible");

            // Esperar a que termine la animación de salida y mostrar siguiente logro si hay.
            setTimeout(() => {this.mostrarSiguiente();}, 500);
        }, 3000);
    }
}