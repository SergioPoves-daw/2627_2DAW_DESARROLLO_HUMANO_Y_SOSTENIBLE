// Las palabras se comparan completas y sin tildes. El texto visible se conserva.
class FormatoPregunta {
    static temas = {
        agua: "agua aguas potable acuifero acuiferos cuenca cuencas riego sequia sequias embalse embalses drenaje saneamiento desalacion hidricos fugas rios salinizacion alcantarillado depuracion presas",
        energia: "energia energias energetico energetica energeticos energeticas electricidad electrico electrica electricas electricos renovables solar solares eolica petroleo carbon gas combustible combustibles baterias calefaccion apagones electrificacion termico termica biomasa hidrogeno paneles",
        medioambiente: "bosque bosques forestal forestales contaminacion emisiones residuos reciclaje reciclar biodiversidad ecosistemas ambiental ambientales clima climatico climatica naturaleza manglares selva deforestacion plasticos humedales glaciares arrecifes aire playas bahia mares llanuras conservacion suelo suelos fauna",
        economia: "economia economica economico empleo empleos desempleo ingresos coste costes costo costos precios precio impuestos deuda inversion inversiones comercio empresas industria industrias turismo tarifas ayudas salarios presupuesto credito creditos subsidios seguros exportaciones contratos financiacion economias mineria minerales produccion productividad alquileres alquiler beneficios laborales financiar subvencionar compensaciones exportar importar comprar mercado mercados",
        salud: "salud sanitario sanitaria sanitarios sanitarias hospital hospitales medico medicos medica medicinas medicamentos vacunas vacunacion enfermedades enfermedad epidemia epidemias pacientes clinicas nutricion malnutricion cuidados atencion",
        educacion: "educacion educativa educativo escuelas escuela escolar escolares formacion estudiantes alumnos docentes profesores becas universidades colegios aulas aprendizaje capacitacion",
        sociedad: "poblacion poblaciones familias comunidad comunidades social sociales personas migracion migrantes refugiados desigualdad pobreza hogares barrios ciudadanos trabajadores derechos igualdad vecinos vivienda viviendas realojamiento comunitarios comunitarias reasentamiento participacion",
        alimentacion: "alimentos alimento alimentaria alimentario agricultura agricola agricolas agricultores cultivos cultivo cosecha cosechas ganaderia ganado pesca pesqueros pescadores hambre trigo arroz maiz granjas pesquera pesqueras capturas caladeros ganaderos ganaderas granos",
        infraestructuras: "infraestructura infraestructuras transporte carreteras carretera puentes puente ferrocarril trenes tren puertos puerto aeropuertos edificios construccion redes rutas autobuses metro movilidad internet telecomunicaciones ferrocarriles obras reconstruir ferroviaria ferroviario construcciones carriles",
        emergencias: "emergencia emergencias inundaciones inundacion incendios incendio terremoto terremotos huracanes tormentas desastres desastre evacuacion evacuar alertas alerta catastrofes ciclones rescate crisis riesgos riesgo deslizamientos"
    };

    static indice = new Map(Object.entries(this.temas).flatMap(([tema, palabras]) =>
        palabras.split(" ").map(palabra => [palabra, tema])
    ));

    static mostrar(elemento, texto, limite = 2) {
        const usados = new Set();
        const contenido = document.createDocumentFragment();
        let inicio = 0;
        for (const coincidencia of texto.matchAll(/\p{L}[\p{L}\p{M}]*/gu)) {
            const palabra = coincidencia[0];
            const clave = palabra.toLowerCase().normalize("NFD").replace(/\p{M}/gu, "");
            const tema = this.indice.get(clave);
            if (!tema || usados.has(tema)) continue;

            contenido.append(texto.slice(inicio, coincidencia.index));
            const marca = document.createElement("strong");
            marca.className = "clavePregunta tema-" + tema;
            if (usados.size === 0) {
                const icono = document.createElement("img");
                icono.alt = "";
                icono.src = "img/iconos/" + tema + ".png";
                icono.addEventListener("error", () => icono.remove(), { once: true });
                marca.append(icono);
            }
            marca.append(palabra);
            contenido.append(marca);
            inicio = coincidencia.index + palabra.length;
            usados.add(tema);
            if (usados.size === limite) break;
        }
        contenido.append(texto.slice(inicio));
        elemento.replaceChildren(contenido);
    }
}
