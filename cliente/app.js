const modeloRegiones = new mRegiones();
const vistaRegiones = new vRegiones();

const controladorRegiones = new cRegiones(modeloRegiones,vistaRegiones);

const modeloPartidas = new mPartidas();
const vistaPartidas = new vPartidas();

const controladorPartidas = new cPartidas(
    modeloPartidas,
    vistaPartidas
);
