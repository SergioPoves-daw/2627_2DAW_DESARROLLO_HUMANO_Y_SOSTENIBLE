<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Jugar</title>
    <link rel="stylesheet" href="css/general.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Jugar</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver a administración</a>
        </header>

        <div class="accionesAdmin">
            <a class="botonAdmin" href="../juego/index.php">Abrir Impacto Global</a>
        </div>

        <?php if ($datos === null) { ?>
            <p class="avisoAdmin">No hay partidas guardadas.</p>
        <?php } else { ?>
            <?php $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
            <pre><?php echo htmlspecialchars($json, ENT_QUOTES, 'UTF-8'); ?></pre>
        <?php } ?>
    </main>
</body>

</html>
