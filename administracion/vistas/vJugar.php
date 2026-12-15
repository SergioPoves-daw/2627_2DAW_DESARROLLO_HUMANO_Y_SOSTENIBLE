<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Jugar</title>
</head>

<body>
    <h1>Jugar</h1>
    <p><a href="../juego/index.php">Abrir Impacto Global</a></p>
    <a href="index.php">Volver a administración</a>
    <?php if ($datos === null) { ?>
        <p>No hay partidas guardadas.</p>
    <?php } else { ?>
        <?php $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
        <pre><?php echo htmlspecialchars($json, ENT_QUOTES, 'UTF-8'); ?></pre>
    <?php } ?>
</body>
</html>
