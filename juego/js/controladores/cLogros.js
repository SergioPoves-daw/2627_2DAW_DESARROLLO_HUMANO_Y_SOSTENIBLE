class cLogros {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }
    
    logros(estadoPartida, datos, idPartida) {
        try {
            const clave = `logros_${idPartida}`;

            let logrosObtenidos = [];
            let logrosAnteriores = [];

            // Cargar los logros de esta partida.
            if (estadoPartida === "inicio") {
                logrosObtenidos = [];
            } else {
                logrosObtenidos = JSON.parse(
                    localStorage.getItem(clave)
                ) || [];

                logrosAnteriores = [...logrosObtenidos];
            }

            // Desbloquear el primer logro.
            if (estadoPartida === "inicio") {
                this.desbloquearLogro("primer_paso", logrosObtenidos);
            }

            if (estadoPartida !== "inicio" && datos) {
                let bienestarGlobal = Number(datos.bienestarGlobal);
                let regionesSolucionadas = datos.regionesSolucionadas || [];
                let bienestarRegiones = datos.bienestarRegiones;
                let problemasResueltos = Number(datos.problemasResueltos);

                // LOGROS POR PROBLEMAS RESUELTOS.
                if (problemasResueltos >= 4 && problemasResueltos < 25) this.desbloquearLogro("primeras_decisiones", logrosObtenidos);
                if (problemasResueltos >= 25 && problemasResueltos < 76) this.desbloquearLogro("decisiones_estrategicas", logrosObtenidos);
                if (problemasResueltos >= 76) this.desbloquearLogro("experto_decisiones", logrosObtenidos);

                // LOGROS POR REGIONES COMPLETADAS.
                if (regionesSolucionadas.length >= 5) this.desbloquearLogro("viajero", logrosObtenidos);
                if (regionesSolucionadas.length >= 10) this.desbloquearLogro("explorador", logrosObtenidos);
                if (regionesSolucionadas.length >= 19) this.desbloquearLogro("conquistador_pacífico", logrosObtenidos);

                // LOGROS POR CONTINENTES.
                this.comprobarContinentes(
                    regionesSolucionadas,
                    bienestarRegiones,
                    logrosObtenidos
                );

                if (estadoPartida === "fin") {
                    // FINALES
                    if (bienestarGlobal <= 35) this.desbloquearLogro("apocalipsis", logrosObtenidos);
                    if (bienestarGlobal > 35 && bienestarGlobal < 50) this.desbloquearLogro("mundo_contaminado", logrosObtenidos);
                    if (bienestarGlobal >= 50 && bienestarGlobal < 75) this.desbloquearLogro("mundo_equilibrado", logrosObtenidos);
                    if (bienestarGlobal >= 75 && bienestarGlobal < 90) this.desbloquearLogro("mundo_feliz", logrosObtenidos);
                    if (bienestarGlobal >= 90) this.desbloquearLogro("utopia_global", logrosObtenidos);

                    // LOGROS ADICIONALES SEGÚN CONJUNTO DE BIENESTAR DE REGIONES
                    if (bienestarRegiones.every(region => region.bienestar >= 50)) this.desbloquearLogro("equilibrio_global", logrosObtenidos); // Todas con bienestar regional >= 50
                    if (bienestarRegiones.every(region => region.bienestar > 30)) this.desbloquearLogro("ninguna_region_atras", logrosObtenidos); // Todas con bienestar regional > 30
                    let cuentaBienestarAlto = bienestarRegiones.filter(region => region.bienestar >= 80).length;
                    console.log(cuentaBienestarAlto);
                    if (cuentaBienestarAlto >= 5) this.desbloquearLogro("verde_es_el_camino", logrosObtenidos); // 5 regiones al menos 80 de bienestar
                }
            }

            // Obtener únicamente los logros nuevos.
            const nuevosIds = logrosObtenidos.filter(
                id => !logrosAnteriores.includes(id)
            );

            // Guardar los logros de esta partida.
            localStorage.setItem(clave, JSON.stringify(logrosObtenidos));

            const logrosMostrar = nuevosIds.map(id =>
                this.modelo.find(elemento => elemento.id == id)
            ).filter(Boolean);

            if (logrosMostrar.length > 0) {
                this.vista.mostrar(logrosMostrar);
            }

        } catch (error) {
            console.error("Error al comprobar logros:", error);
        }
    }

    desbloquearLogro(id, logrosObtenidos) {
        // Evitar duplicados.
        if (!logrosObtenidos.includes(id)) {
            logrosObtenidos.push(id);
        }
    }

    obtenerLogrosObtenidos(idPartida) {
        // Obtener los logros de la partida donde coincida el idPartida recibido
        const ids = JSON.parse(localStorage.getItem(`logros_${idPartida}`)) || [];
        return ids.map(id =>this.modelo.find(logro => logro.id === id)).filter(Boolean);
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

            // Si no existe el bienestar de las regiones, evitar mostrar error
            if (!bienestarRegiones || !Array.isArray(bienestarRegiones)) {
                return;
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