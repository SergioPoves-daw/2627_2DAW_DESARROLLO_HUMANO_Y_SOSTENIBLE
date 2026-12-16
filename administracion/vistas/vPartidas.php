<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Partidas</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Partidas</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <?php if (empty($datos)) { ?>
            <p class="avisoAdmin">No hay partidas guardadas.</p>
        <?php } ?>

        <div class="listaPartidasAdmin">
            <?php foreach ($datos as $partida) { ?>
                <article class="bloqueAdmin">
                    <header class="cabeceraAdmin">
                        <div>
                            <h2>Partida <?php echo $partida['idPartida']; ?></h2>
                            <p><?php echo htmlentities($partida['fecha']); ?> · <?php echo htmlentities($partida['modo_inicio']); ?> ·
                                <?php echo htmlentities($partida['nombre_usuario']); ?> (ID <?php echo $partida['idUsuario']; ?>)</p>
                        </div>
                        <div class="accionesAdmin">
                            <a class="botonAdmin botonAdmin--secundario"
                                href="?controlador=cPartidas&amp;metodo=modificar&amp;idPartida=<?php echo $partida['idPartida']; ?>">Editar</a>
                            <form method="post" action="?controlador=cPartidas&amp;metodo=borrarPartida">
                                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                                <input type="hidden" name="idPartida" value="<?php echo $partida['idPartida']; ?>">
                                <button class="botonAdmin botonAdmin--peligro" type="submit">Eliminar partida</button>
                            </form>
                        </div>
                    </header>

                    <details class="datosPartida">
                        <summary>Ver datos guardados</summary>
                        <?php foreach (array_keys($objeto->obtenerTablas()) as $tabla) {
                            $json = json_encode($partida[$tabla], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                        ?>
                            <section class="datosPartida">
                                <h3><?php echo $tabla; ?></h3>
                                <pre><?php echo htmlentities($json); ?></pre>
                            </section>
                        <?php } ?>
                    </details>
                </article>
            <?php } ?>
        </div>
    </main>
</body>

</html>
