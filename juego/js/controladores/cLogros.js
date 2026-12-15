
class cLogros {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }

    async logros(datos) {
        // Recuperar los logros que ya se habían conseguido, o array vacío si es una nueva partida.
        let logrosObtenidos = [];

        if (datos === "inicio") {
            sessionStorage.removeItem("logros");
            logrosObtenidos.push("primer_paso");
        }
        else {
            // Si ya hay partida, se trae los logros
            logrosObtenidos = JSON.parse(sessionStorage.getItem("logros")) || [];

            const bienestarGlobal = datos.bienestarGlobal;
            const bienestarRegiones = datos.bienestarRegiones;
            const problemasResueltos = datos.problemasResueltos;
            const historialDecisiones = datos.historialDecisiones;

            // RESOLVER PROBLEMAS
            if (problemasResueltos >= 4 && !logrosObtenidos.includes("primeras_decisiones")) {
                logrosObtenidos.push("primeras_decisiones");
            }

            if (problemasResueltos >= 25 && !logrosObtenidos.includes("decisiones_estrategicas")) {
                logrosObtenidos.push("decisiones_estrategicas");
            }

            if (problemasResueltos >= 76 && !logrosObtenidos.includes("experto_decisiones")) {
                logrosObtenidos.push("experto_decisiones");
            }
        }

        // Guardar los nuevos logros.
        sessionStorage.setItem("logros", JSON.stringify(logrosObtenidos));

        // Buscar los datos completos de cada logro en el modelo.
        const logrosMostrar = [];

        for (const id of logrosObtenidos) {
            const logro = this.modelo.find(
                elemento => elemento.id === id
            );

            if (logro) {
                logrosMostrar.push(logro);
            }
        }

        console.log(logrosObtenidos);

        // Mostrar los logros
        this.vista.mostrar(logrosMostrar);
    } 
    
    catch (error) {
        console.error("Error al comprobar logros:", error);
    }
}