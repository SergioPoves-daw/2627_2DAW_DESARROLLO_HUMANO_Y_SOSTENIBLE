<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Partidas</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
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
        <?php
        $tablas = $objeto->obtenerTablas();
        foreach (array_keys($tablas) as $tabla) {
            $json = json_encode($partida[$tabla], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        ?>

            <h3><?php echo $tabla; ?></h3>

            <pre><?php echo htmlentities($json); ?></pre>

        <?php } ?>
    <?php } ?>
</body>

</html>
