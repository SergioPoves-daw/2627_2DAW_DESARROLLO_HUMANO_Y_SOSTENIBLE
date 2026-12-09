<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Jugar</title>
</head>
<body>
    <h1>Jugar</h1>
    <a href="index.php">Volver a administración</a>
    <?php if ($datos === null) { ?>
        <p>No hay partidas guardadas.</p>
    <?php } else { ?>
        <pre><?php echo htmlspecialchars(json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?></pre>
    <?php } ?>
</body>
</html>
