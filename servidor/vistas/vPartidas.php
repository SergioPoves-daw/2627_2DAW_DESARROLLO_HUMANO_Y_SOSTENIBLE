<?php $esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Partidas</title>
</head>

<body>
    <h1>Partidas</h1>
    <p><a href="index.php">Volver a administración</a></p>

    <?php foreach ($datos as $partida): ?>
        <h2>Partida <?= $esc($partida['idPartida']) ?></h2>
        <p><?= $esc($partida['fecha']) ?> | <?= $esc($partida['modo_inicio']) ?> |
            <?= $esc($partida['nombre_usuario']) ?> (ID <?= $esc($partida['idUsuario']) ?>)</p>
        <p><a href="?controlador=cPartidas&metodo=modificar&idPartida=<?= $esc($partida['idPartida']) ?>">Editar</a></p>
        <form method="post" action="?controlador=cPartidas&amp;metodo=borrarPartida"
              onsubmit="return confirm('¿Eliminar esta partida y su progreso?');">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idPartida" value="<?= $esc($partida['idPartida']) ?>">
            <button>Eliminar partida</button>
        </form>

        <!-- Mostrar las filas guardadas en cada tabla del proceso de partidas. -->
        <?php foreach (mPartidas::TABLAS as $tabla => $campos): ?>
            <h3><?= $esc($tabla) ?></h3>
            <pre><?= $esc(json_encode($partida[$tabla], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
        <?php endforeach; ?>
    <?php endforeach; ?>
</body>

</html>
