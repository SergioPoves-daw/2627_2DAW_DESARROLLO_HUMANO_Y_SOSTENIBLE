// Conectar los logros con su vista y eventos
const modeloLogros = await cargarDatos();
const vistaLogros = new vLogro(modeloLogros);
const controladorLogros = new cLogros(modeloLogros, vistaLogros);

// Conectar los datos del mapa con la vista y los eventos
const modeloMapa = new mMapa();
const vistaMapa = new vMapa();
const controladorMapa = new cMapa(modeloMapa, vistaMapa, controladorLogros, vistaLogros);

async function cargarDatos() {
    try {
        const resp = await fetch("./js/modelos/logros.json");

        if (!resp.ok) {
            throw new Error("Error al cargar los logros");
        }

        return await resp.json();
    } catch (error) {
        console.error(error);
        return [];
    }
}