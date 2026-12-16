<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar partida</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Modificar partida</h1>
            <a class="botonAdmin botonAdmin--secundario" href="?controlador=cPartidas&amp;metodo=listar">Volver a partidas</a>
        </header>

        <?php if ($datos === null) { ?>
            <p class="avisoAdmin">Partida no encontrada.</p>
        <?php } else { ?>
            <form class="formularioAdmin" method="post" action="?controlador=cPartidas&amp;metodo=modificar">
                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                <input type="hidden" name="idPartida" value="<?php echo $datos["idPartida"]; ?>">

                <div class="campoAdmin">
                    <label for="fecha">Fecha</label>
                    <input id="fecha" name="fecha" value="<?php echo htmlentities($datos['fecha']); ?>">
                </div>
                <div class="campoAdmin">
                    <label for="modoInicio">Modo de inicio</label>
                    <input id="modoInicio" name="modo_inicio" value="<?php echo htmlentities($datos['modo_inicio']); ?>">
                </div>
                <p class="ayudaAdmin">Cada cuadro contiene todas las filas de esa tabla en JSON. Usa <code>[]</code> si quieres dejarla vacía.</p>

                <!-- Mostrar solo los campos editables. El servidor añade los IDs de partida y usuario. -->
                <?php foreach ($objeto->obtenerTablas() as $tabla => $campos) {
                    $filas = [];
                    if (isset($datos[$tabla])) {
                        foreach ($datos[$tabla] as $fila) {
                            $editables = [];
                            foreach ($fila as $campo => $valor) {
                                if (in_array($campo, $campos, true)) {
                                    $editables[$campo] = $valor;
                                }
                            }
                            $filas[] = $editables;
                        }
                    }
                    $json = json_encode($filas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                ?>
                    <div class="campoAdmin">
                        <label for="tabla-<?php echo $tabla; ?>"><?php echo $tabla; ?></label>
                        <small class="ayudaAdmin" id="campos-<?php echo $tabla; ?>">Campos: <?php echo implode(', ', $campos); ?></small>
                        <textarea id="tabla-<?php echo $tabla; ?>" name="<?php echo $tabla; ?>" rows="6"
                            aria-describedby="campos-<?php echo $tabla; ?>"><?php echo htmlentities($json); ?></textarea>
                    </div>
                <?php } ?>
                <div class="accionesAdmin">
                    <button class="botonAdmin" type="submit" name="guardar">Guardar</button>
                </div>
            </form>
        <?php } ?>
    </main>
</body>

</html>
