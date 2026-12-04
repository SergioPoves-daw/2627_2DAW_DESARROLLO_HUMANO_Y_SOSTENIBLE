<?php $esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Opciones de ranking</title></head>
<body>
<h1>Opciones de ranking</h1>
<p><a href="index.php">Volver a administración</a></p>
<table>
    <thead><tr><th>Usuario</th><th>Partida</th><th>Bienestar global</th><th>Segundos</th><th>Actualizado</th><th>Acción</th></tr></thead>
    <tbody>
        <?php foreach ($datos as $fila): ?>
            <tr>
                <td><?= $esc($fila['nombre_usuario']) ?></td>
                <td><?= $esc($fila['idPartida']) ?></td>
                <td><?= $esc($fila['bienestar_global']) ?></td>
                <td><?= $esc($fila['duracion_seg']) ?></td>
                <td><?= $esc($fila['fecha_actualizacion']) ?></td>
                <td>
                    <form method="post" action="?controlador=cRanking&amp;metodo=borrar">
                        <?php require __DIR__ . '/tokenAdmin.php'; ?>
                        <input type="hidden" name="idPartida" value="<?= $esc($fila['idPartida']) ?>">
                        <button>Eliminar entrada</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
