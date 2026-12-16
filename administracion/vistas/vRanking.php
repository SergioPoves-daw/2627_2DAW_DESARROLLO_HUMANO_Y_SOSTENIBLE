<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Opciones de ranking</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Opciones de ranking</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <div class="tablaAdmin" role="region" aria-label="Listado del ranking" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Partida</th>
                        <th scope="col">Bienestar global</th>
                        <th scope="col">Segundos</th>
                        <th scope="col">Actualizado</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $fila) { ?>
                        <tr>
                            <td><?php echo htmlentities($fila['nombre_usuario']); ?></td>
                            <td><?php echo $fila['idPartida']; ?></td>
                            <td><?php echo htmlentities($fila['bienestar_global']); ?></td>
                            <td><?php echo htmlentities($fila['duracion_seg']); ?></td>
                            <td><?php echo htmlentities($fila['fecha_actualizacion']); ?></td>
                            <td>
                                <form method="post" action="?controlador=cRanking&amp;metodo=borrar">
                                    <?php require __DIR__ . '/tokenAdmin.php'; ?>
                                    <input type="hidden" name="idPartida" value="<?php echo $fila['idPartida']; ?>">
                                    <button class="botonAdmin botonAdmin--peligro" type="submit">Eliminar entrada</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
