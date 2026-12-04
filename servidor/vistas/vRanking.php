<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de ranking</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>
<body>
<h1>Opciones de ranking</h1>
<p><a href="index.php">Volver a administración</a></p>
<table>
    <thead><tr><th>Usuario</th><th>Partida</th><th>Bienestar global</th><th>Segundos</th><th>Actualizado</th><th>Acción</th></tr></thead>
    <tbody>
        <?php foreach ($datos as $fila) { ?>
            <tr>
                <td><?php echo htmlentities($fila['nombre_usuario']); ?></td>
                <td><?php echo $fila['idPartida']; ?></td>
                <td><?php echo htmlentities($fila['bienestar_global']); ?></td>
                <td><?php echo htmlentities($fila['duracion_seg']); ?></td>
                <td><?php echo htmlentities($fila['fecha_actualizacion']); ?></td>
                <td>
                    <form method="post" action="?controlador=cRanking&metodo=borrar">
                        <?php require __DIR__ . '/tokenAdmin.php'; ?>
                        <input type="hidden" name="idPartida" value="<?php echo $fila['idPartida']; ?>">
                        <button>Eliminar entrada</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
