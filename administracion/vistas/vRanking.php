<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Opciones de ranking</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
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
