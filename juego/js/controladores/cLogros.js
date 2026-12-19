class cLogros {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }
    
    logros(estadoPartida, datos, colorRegion, idPartida) {
        try {
            // Comprobar que la partida existe
            if (idPartida === null || idPartida === undefined || idPartida === "") {
                console.error("ID de partida no válido.");
                return;
            }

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
                localStorage.removeItem("progresoLogros_" + idPartida);
                localStorage.removeItem(claveBienestarAnterior);
                localStorage.removeItem(claveColores);
                this.desbloquearLogro("primer_paso", logrosObtenidos);
            }

            if (estadoPartida !== "inicio" && datos) {
                let bienestarGlobal = Number(datos.bienestarGlobal);
                let regionesSolucionadas = datos.regionesSolucionadas || [];
                let bienestarRegiones = datos.bienestarRegiones;

                // Saber la cantidad de regiones que tienen buenos, intermedios o malos finales, solamente cuando se completa una región
                if (datos.regionCompletada) {
                    if (colorRegion === "verde") coloresPartida.verde++;
                    if (colorRegion === "naranja") coloresPartida.naranja++;
                    if (colorRegion === "rojo") coloresPartida.rojo++;
                }
                // Guardar los contadores actualizados
                localStorage.setItem(claveColores, JSON.stringify(coloresPartida));

                let problemasResueltos = Number(datos.problemasResueltos);

                this.comprobarDecision(datos, idPartida, logrosObtenidos, estadoPartida === "fin");
                this.comprobarContinentes(regionesSolucionadas, bienestarRegiones, logrosObtenidos, datos.regionCompletada);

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
                
                // Conservar la comparación entre cierres de región.
                if (datos.regionCompletada) {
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
                }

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

    obtenerRacha(idPartida) {
        const progreso = JSON.parse(localStorage.getItem("progresoLogros_" + idPartida) || "{}");
        return Math.max(0, progreso.racha || 0);
    }

    comprobarDecision(datos, idPartida, logros, final) {
        const clave = "progresoLogros_" + idPartida;
        const progreso = JSON.parse(localStorage.getItem(clave) || "{}");
        const otorgar = id => this.desbloquearLogro(id, logros); // asignar id de un logro específico
        const { balance, cambios, bienestarRegiones, bienestarInicialRegiones } = datos; // Extraer los datos de "datos"

        const anterior = progreso.racha || 0;

        // Si balance es positivo, suma a la racha positiva
        // Si el balance es negativo, suma a la racha negativo
        // Si es empate, reinicia la racha
        // Cambiar de signo hace que empiece una nueva racha desde 1 o -1
        progreso.racha = balance > 0 ? Math.max(0, anterior) + 1
            : balance < 0 ? Math.min(0, anterior) - 1 : 0;
        if (progreso.racha >= 5) otorgar("en_racha");
        if (progreso.racha >= 10) otorgar("imparable");
        if (progreso.racha >= 20) otorgar("camino_correcto");
        if (progreso.racha <= -5) otorgar("quien_te_ha_elegido");

        // Contar una sola vez cada destino, usando los puntos realmente aplicados
        const impacto = new Map();

        // Agrupa los cambios por región en "nombre" y suma sus puntos
        for (const { nombre, puntos } of cambios) {
            impacto.set(nombre, (impacto.get(nombre) || 0) + Math.round(puntos * 100)); // round para comparar valores enteros y no decimales
        }

        // Afectar a varias regiones a la vez con una sola decisión
        const efectos = [...impacto.values()].filter(puntos => puntos !== 0);
        if (efectos.length >= 5) otorgar("efecto_mariposa");
        if (efectos.length >= 3 && efectos.every(puntos => puntos > 0)) otorgar("todos_ganamos");

        // Convierte el beienestar de cada región a un número y calcula el valor mínimo y máximo
        const valores = bienestarRegiones.map(region => Number(region.bienestar));
        const minimo = Math.min(...valores);
        const maximo = Math.max(...valores);

        // Condiciones para los logros
        if (maximo === 100) otorgar("joya_planeta");
        if (minimo === 0) otorgar("tocando_fondo");
        if (minimo === 0 && maximo === 100) otorgar("mundo_contrastes");
        if (valores.filter(valor => valor < 20).length >= 5) otorgar("esto_esta_bien");
        if (datos.mapaAbierto) otorgar("sin_fronteras");

        // Guardar bienestar iniciar de cada región por nombre
        const inicial = new Map(bienestarInicialRegiones.map(r => [r.nombre, r.bienestar]));
        const enCero = new Set(progreso.enCero || []); // recuperar conjunto de regiones que estuvieron en 0
        let diferencia = 0;

        // Si una región está en 0 o empezó en 0, lo registra
        // Si esa región alcanza al menos 50 después de estar en 0, otorga el logro
        for (const { nombre, bienestar } of bienestarRegiones) {
            if (bienestar === 0 || inicial.get(nombre) === 0) enCero.add(nombre);
            if (bienestar >= 50 && enCero.has(nombre)) otorgar("mision_rescate");
            diferencia += Math.round((bienestar - inicial.get(nombre)) * 100);
        }

        // Guarda la lista actualizada
        progreso.enCero = [...enCero];
        if (diferencia >= 2000 * valores.length) otorgar("mundo_progresa");
        if (diferencia <= -2000 * valores.length) otorgar("gran_decepcion");
        if (datos.bienestarGlobal < 35) progreso.bajo35 = true;
        localStorage.setItem(clave, JSON.stringify(progreso));

        // LOGROS QUE SOLO SE DESBLOQUEAN CON AL FINAL
        if (final) {
            if (maximo - minimo <= 15) otorgar("justicia_social");
            if (minimo > 80) otorgar("mundo_sin_desigualdad");
            if (progreso.bajo35 && datos.bienestarGlobal > 75) otorgar("contra_todo_pronostico");
            if (bienestarRegiones.every(r => r.bienestar > inicial.get(r.nombre))) otorgar("prosperidad_compartida"); // Terminar mejor que al inicio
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
    comprobarContinentes(regionesSolucionadas, bienestarRegiones, logrosObtenidos, regionCompletada) {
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

        const grupos = Object.values(continentes);
        // Si se completa al menos una región de cada continente
        if (grupos.every(c => c.regiones.some(nombre => regionesSolucionadas.includes(nombre)))) {
            this.desbloquearLogro("ciudadano_mundo", logrosObtenidos);
        }

        // 5 continentes tienen al menos 70% de bienestar medio a la vez
        const bienestar = new Map(bienestarRegiones.map(r => [r.nombre, Number(r.bienestar)])); // Guardar nombre de la region y bienestar
        
        // Si todos los continentes, entre la suma del bienestar de todas las regiones empezando por 0 
        // es mayor o igual a 70 * cantidad de regiones del continente (Ej: Europa 4 regiones entonces 70 * 4 = 280) entonces es true
        // Ej: si el promedio de las regiones de Europa es 300, que es mayor que 280, entonces en Europa se cumple la condición
        if (grupos.every(c => c.regiones.reduce((suma, nombre) => suma + bienestar.get(nombre), 0) >= 70 * c.regiones.length)) {
            this.desbloquearLogro("paz_mundial", logrosObtenidos);
        }

        if (!regionCompletada) return;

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