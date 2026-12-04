<?php
$esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Formulario de partida</title>
</head>

<body>
    <h1>Modificar partida</h1>
    <p><a href="?controlador=cPartidas&metodo=listar">Volver a partidas</a></p>

    <?php if ($datos === null): ?>
        <p>Partida no encontrada.</p>
    <?php else: ?>
        <form method="post" action="?controlador=cPartidas&amp;metodo=modificar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idPartida" value="<?= $esc($datos["idPartida"]) ?>">
            <p><label>Fecha <input name="fecha" value="<?= $esc($datos['fecha']) ?>"></label></p>
            <p><label>Modo de inicio <input name="modo_inicio" value="<?= $esc($datos['modo_inicio']) ?>"></label></p>
            <p>Cada cuadro contiene todas las filas de esa tabla en JSON. Usa <code>[]</code> si quieres dejarla vacía.</p>

            <!-- Mostrar solo los campos editables. El servidor añade los IDs de partida y usuario. -->
            <?php foreach (mPartidas::TABLAS as $tabla => $campos): ?>
                <?php
                $filas = [];
                foreach ($datos[$tabla] ?? [] as $fila) {
                    $filas[] = array_intersect_key($fila, array_flip($campos));
                }
                $json = json_encode($filas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                ?>
                <p><label><?= $esc($tabla) ?><br>
                        Campos: <?= $esc(implode(', ', $campos)) ?><br>
                        <textarea name="<?= $esc($tabla) ?>" rows="6" cols="65"><?= $esc($json) ?></textarea>
                    </label></p>
            <?php endforeach; ?>
            <button type="submit" name="guardar">Guardar</button>
        </form>
    <?php endif; ?>
</body>

</html>
