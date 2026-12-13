<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Partidas</title>
    <link rel="stylesheet" href="vistas/general.css">
    <link rel="stylesheet" href="vistas/formularios.css">
    <link rel="stylesheet" href="vistas/menu.css">
    <link rel="stylesheet" href="vistas/gestion.css">
    <link rel="stylesheet" href="vistas/guia.css">
    <link rel="stylesheet" href="vistas/mapa.css">
    <link rel="stylesheet" href="vistas/botones-antiguos.css">
    <link rel="stylesheet" href="vistas/estadisticas.css">
    <link rel="stylesheet" href="vistas/mapa-ajustes.css">
    <link rel="stylesheet" href="vistas/inicio.css">
    <link rel="stylesheet" href="vistas/guia-adaptable.css">
    <link rel="stylesheet" href="vistas/soluciones.css">
</head>

<body>
    <h1>Partidas</h1>
    <a href="index.php" class="volver">Volver</a>

    <?php foreach ($datos as $partida) { ?>
        <h2>Partida <?php echo $partida['idPartida']; ?></h2>

        <p><?php echo htmlentities($partida['fecha']); ?> | <?php echo htmlentities($partida['modo_inicio']); ?> |
            <?php echo htmlentities($partida['nombre_usuario']); ?> (ID <?php echo $partida['idUsuario']; ?>)</p>

        <p><a href="?controlador=cPartidas&metodo=modificar&idPartida=<?php echo $partida['idPartida']; ?>">Editar</a></p>

        <form method="post" action="?controlador=cPartidas&metodo=borrarPartida">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>

            <input type="hidden" name="idPartida" value="<?php echo $partida['idPartida']; ?>">

            <button>Eliminar partida</button>
        </form>

        <!-- Mostrar las filas guardadas en cada tabla del proceso de partidas. -->
        <?php foreach (array_keys($objeto->obtenerTablas()) as $tabla) { ?>

            <h3><?php echo $tabla; ?></h3>

            <pre><?php echo htmlentities(json_encode($partida[$tabla], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
            
        <?php } ?>
    <?php } ?>
</body>

</html>
