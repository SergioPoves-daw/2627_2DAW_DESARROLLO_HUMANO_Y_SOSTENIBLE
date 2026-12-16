class cLogros {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }

    async logros(estadoPartida, datos) {
        try {
            let logrosObtenidos = [];

            // Inicio de una partida nueva.
            if (estadoPartida === "inicio") {
                sessionStorage.removeItem("logros");
                logrosObtenidos = ["primer_paso"];
            } 
            
            else {
                // Traerse los logros que ya tiene la partida
                logrosObtenidos = JSON.parse(sessionStorage.getItem("logros")) || [];
            }

            // Guardar los logros anteriores para detectar los nuevos.
            const logrosAnteriores = [...logrosObtenidos];

            if (estadoPartida !== "inicio" && datos) {
                let bienestarGlobal = Number(datos.bienestarGlobal);
                let regionesSolucionadas = datos.regionesSolucionadas || [];
                let bienestarRegiones = datos.bienestarRegiones;
                let problemasResueltos = Number(datos.problemasResueltos);

                // LOGROS POR PROBLEMAS RESUELTOS.
                if (problemasResueltos >= 4) {
                    this.desbloquearLogro("primeras_decisiones", logrosObtenidos);
                }

                if (problemasResueltos >= 25) {
                    this.desbloquearLogro("decisiones_estrategicas", logrosObtenidos);
                }

                if (problemasResueltos >= 76) {
                    this.desbloquearLogro("experto_decisiones", logrosObtenidos);
                }

                // LOGROS POR CONTINENTES COMPLETADOS.
                this.comprobarContinentes(regionesSolucionadas, bienestarRegiones, logrosObtenidos);

                // FINALES
                if (estadoPartida == "fin") {
                    if (bienestarGlobal >= 60) {
                        this.desbloquearLogro("mundo_equilibrado", logrosObtenidos);
                    }

                    if (bienestarGlobal >= 75) {
                        this.desbloquearLogro("mundo_feliz", logrosObtenidos);
                    }

                    if (bienestarGlobal >= 90) {
                        this.desbloquearLogro("utopia_global", logrosObtenidos);
                    }
                }
            }

            // Obtener únicamente los logros recién desbloqueados.
            const nuevosIds = logrosObtenidos.filter(
                id => !logrosAnteriores.includes(id)
            );

            // Guardar los logros conseguidos.
            sessionStorage.setItem("logros", JSON.stringify(logrosObtenidos));

            // Obtener los objetos completos de los nuevos logros.
            const logrosMostrar = nuevosIds.map(id => this.modelo.find(
                    elemento => elemento.id === id
                )).filter(Boolean);

            // Enviar todos los logros nuevos a la vista.
            if (logrosMostrar.length > 0) {
                this.vista.mostrar(logrosMostrar);
            }

        } 
        
        catch (error) {
            console.error("Error al comprobar logros:", error);
        }
    }

    // Evitar duplicados.
    desbloquearLogro(id, logrosObtenidos) {
        if (!logrosObtenidos.includes(id)) {
            logrosObtenidos.push(id);
        }
    }

    // Comprobar los continentes.
    comprobarContinentes(regionesSolucionadas, bienestarRegiones, logrosObtenidos) {
        // INFORMACIÓN DE LOS CONTINENTES PARA DESBLOQUEAR LOS LOGROS DE LOS CONTINENTES
        const continentes = {
            america: {
                regiones: [
                    "América del Norte",
                    "Centroamérica y Caribe",
                    "América del Sur"
                ]
            },

            europa: {
                regiones: [
                    "Europa Meridional",
                    "Europa Septentrional",
                    "Europa Occidental",
                    "Europa Oriental"
                ]
            },

            africa: {
                regiones: [
                    "Norte de África",
                    "África Oriental",
                    "África Occidental",
                    "África Central",
                    "África Austral"
                ]
            },

            asia: {
                regiones: [
                    "Sudeste Asiático",
                    "Oriente Medio",
                    "Asia Meridional",
                    "Asia Central",
                    "Norte de Asia",
                    "Asia Oriental"
                ]
            },

            oceania: {
                regiones: [
                    "Oceanía"
                ]
            }
        };

        // Por cada continente y sus regiones
        for (const [nombre, continente] of Object.entries(continentes)) {

            // Comprobar que todas las regiones estén solucionadas.
            const completado = continente.regiones.every(
                nombreRegion =>
                    regionesSolucionadas.includes(nombreRegion)
            );

            if (!completado) {
                continue;
            }

            // Obtener el bienestar de las regiones del continente.
            const regionesContinente = bienestarRegiones.filter(
                region => continente.regiones.includes(region.nombre)
            );

            // Sumar el bienestar de todas las regiones.
            const sumaBienestar = regionesContinente.reduce(
                (total, region) => total + Number(region.bienestar), 0
            );

            // Calcular el promedio del continente.
            const bienestarContinente = sumaBienestar / regionesContinente.length;

            // Determinar el resultado según el promedio.
            let resultado;

            if (bienestarContinente >= 70) {
                resultado = "esperanza";
            } 
            
            else if (bienestarContinente >= 40) {
                resultado = "equilibrio";
            } 
            
            else {
                resultado = "crisis";
            }

            const idLogro = `${nombre}_${resultado}`;

            // Desbloquear el logro correspondiente.
            this.desbloquearLogro(idLogro, logrosObtenidos);
        }
    }
}