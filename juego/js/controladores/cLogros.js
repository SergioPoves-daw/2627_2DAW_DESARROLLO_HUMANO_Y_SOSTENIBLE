class cLogros {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }
    
    logros(estadoPartida, datos, colorRegion, idPartida) {
        try {
            const clave = `logros_${idPartida}`; // logros vinculados a la cuenta
            const claveColores = `colores_${idPartida}`; // cuenta de colores vinculada a la curnta
            const claveBienestarAnterior = `bienestar_anterior_${idPartida}`;

            // Si ya tiene colores los trae, si no, los inicializa a 0
            let coloresPartida = JSON.parse(localStorage.getItem(claveColores)) || {
                verde: 0,
                naranja: 0,
                rojo: 0
            };

            let logrosObtenidos = [];
            let logrosAnteriores = [];

            // Si la partida es nueva, no hay logros
            if (estadoPartida === "inicio") {
                logrosObtenidos = [];
            } 
            
            // Si la partida no es nueva, cargar los logros anteriores.
            else {
                logrosObtenidos = JSON.parse(localStorage.getItem(clave)) || [];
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

                // Saber la cantidad de regiones que tienen buenos, intermedios o malos finales
                if (colorRegion === "verde") coloresPartida.verde++;
                if (colorRegion === "naranja") coloresPartida.naranja++;
                if (colorRegion === "rojo") coloresPartida.rojo++;

                // Guardar los contadores actualizados
                localStorage.setItem(claveColores, JSON.stringify(coloresPartida));

                let problemasResueltos = Number(datos.problemasResueltos);

                // LOGROS POR PROBLEMAS RESUELTOS.
                if (problemasResueltos >= 4 && problemasResueltos < 25) this.desbloquearLogro("primeras_decisiones", logrosObtenidos);
                if (problemasResueltos >= 25 && problemasResueltos < 76) this.desbloquearLogro("decisiones_estrategicas", logrosObtenidos);
                if (problemasResueltos >= 76) this.desbloquearLogro("experto_decisiones", logrosObtenidos);

                // LOGROS POR REGIONES COMPLETADAS.
                if (regionesSolucionadas.length >= 5) this.desbloquearLogro("viajero", logrosObtenidos);
                if (regionesSolucionadas.length >= 10) this.desbloquearLogro("explorador", logrosObtenidos);
                if (regionesSolucionadas.length >= 19) this.desbloquearLogro("conquistador_pacifico", logrosObtenidos);

                // LOGROS POR COLORES DE REGIONES
                // 5 regiones
                if (coloresPartida.verde >= 5) this.desbloquearLogro("cinco_regiones_verdes", logrosObtenidos);
                if (coloresPartida.naranja >= 5) this.desbloquearLogro("cinco_regiones_amarillas", logrosObtenidos);
                if (coloresPartida.rojo >= 5) this.desbloquearLogro("cinco_regiones_rojas", logrosObtenidos);

                // 10 regiones
                if (coloresPartida.verde >= 10) this.desbloquearLogro("diez_regiones_verdes", logrosObtenidos);
                if (coloresPartida.naranja >= 10) this.desbloquearLogro("diez_regiones_amarillas", logrosObtenidos);
                if (coloresPartida.rojo >= 10) this.desbloquearLogro("diez_regiones_rojas", logrosObtenidos);

                // LOGROS SEGÚN BIENESTAR DURANTE LA PARTIDA
                // Cuenta de regiones con >= 80 de bienestar
                let cuentaBienestarAlto = bienestarRegiones.filter(region => region.bienestar >= 80).length;
                if (cuentaBienestarAlto >= 5) this.desbloquearLogro("verde_es_el_camino_5", logrosObtenidos); // 5 regiones al menos 80 de bienestar
                if (cuentaBienestarAlto >= 10) this.desbloquearLogro("verde_es_el_camino_10", logrosObtenidos); // 10 regiones al menos 80 de bienestar
                if (cuentaBienestarAlto >= 15) this.desbloquearLogro("verde_es_el_camino_15", logrosObtenidos); // 15 regiones al menos 80 de bienestar

                // Cuenta de regiones con 100 de bienestar
                let cuentaBienestarPerfecto = bienestarRegiones.filter(region => region.bienestar >= 100).length;
                if (cuentaBienestarPerfecto >= 5) this.desbloquearLogro("regiones_perfectas_5", logrosObtenidos); // 5 regiones con 100 de bienestar
                if (cuentaBienestarPerfecto >= 10) this.desbloquearLogro("regiones_perfectas_10", logrosObtenidos); // 10 regiones con 100 de bienestar
                if (cuentaBienestarPerfecto >= 15) this.desbloquearLogro("regiones_perfectas_15", logrosObtenidos); // 15 regiones con 100 de bienestar
                
                // Obtener bienestar inicial
                const bienestarAnterior = JSON.parse(localStorage.getItem(claveBienestarAnterior) || "{}");

                // Conseguir el bienestar enterior y actual de todas las regiones para detectar el logro
                for (const region of bienestarRegiones || []) {
                    const anterior = Number(bienestarAnterior[region.nombre]); // Guarda el bienestar inicial
                    const actual = Number(region.bienestar); // Guarda el bienestar actual

                    // Si el número anterior no es NaN (es decir, que existe valor anterior)
                    if (Number.isFinite(anterior) && anterior <= 55 && actual >= 80) this.desbloquearLogro("renacimiento", logrosObtenidos);
                    if (Number.isFinite(anterior) && anterior >= 60 && actual <= 50) this.desbloquearLogro("decadencia", logrosObtenidos);

                    // Guardar el valor actual para compararlo en la próxima llamada.
                    bienestarAnterior[region.nombre] = actual;
                }

                // Guardar bienestar para conservarlo entre llamadas
                localStorage.setItem(claveBienestarAnterior, JSON.stringify(bienestarAnterior));

                // LOGROS POR CONTINENTES.
                this.comprobarContinentes(regionesSolucionadas, bienestarRegiones, logrosObtenidos);

                if (estadoPartida === "fin") {
                    // FINALES
                    if (bienestarGlobal < 35) this.desbloquearLogro("apocalipsis", logrosObtenidos);
                    if (bienestarGlobal >= 35 && bienestarGlobal < 50) this.desbloquearLogro("mundo_contaminado", logrosObtenidos);
                    if (bienestarGlobal >= 50 && bienestarGlobal < 75) this.desbloquearLogro("mundo_equilibrado", logrosObtenidos);
                    if (bienestarGlobal >= 75 && bienestarGlobal < 90) this.desbloquearLogro("mundo_feliz", logrosObtenidos);
                    if (bienestarGlobal >= 90 && bienestarGlobal < 100) this.desbloquearLogro("utopia_global", logrosObtenidos);
                    if (bienestarGlobal >= 100) this.desbloquearLogro("planeta_perfecto", logrosObtenidos);

                    // LOGROS ADICIONALES SEGÚN CONJUNTO DE BIENESTAR DE REGIONES
                    if (bienestarRegiones.every(region => region.bienestar >= 50)) this.desbloquearLogro("equilibrio_global", logrosObtenidos); // Todas con bienestar regional >= 50
                    if (bienestarRegiones.every(region => region.bienestar > 30)) this.desbloquearLogro("ninguna_region_atras", logrosObtenidos); // Todas con bienestar regional > 30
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

        } 
        
        catch (error) {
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