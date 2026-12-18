<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Eliminar usuario</title>
    <link rel="stylesheet" href="css/general.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Eliminar usuario</h1>
        </header>

        <p class="avisoAdmin avisoAdmin--error">
            ¿Quieres eliminar a <?php echo htmlspecialchars($datos["nombre_usuario"], ENT_QUOTES, 'UTF-8'); ?>?
        </p>
        <form class="accionesAdmin" method="post" action="index.php?controlador=cUsuario&amp;metodo=eliminar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="id" value="<?php echo (int) $datos["idUsuario"]; ?>">
            <a class="botonAdmin botonAdmin--secundario" href="index.php?controlador=cUsuario&amp;metodo=listar">Cancelar</a>
            <button type="submit" class="botonAdmin botonAdmin--peligro">Eliminar usuario</button>
        </form>
    </main>
</body>

</html>
