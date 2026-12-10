<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de ranking</title>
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
<h1>Opciones de ranking</h1>
<a href="index.php" class="volver">Volver</a>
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
