
class vLogro {
    constructor() {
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