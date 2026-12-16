<!DOCTYPE html>
    <html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Validación</title>
</head>

<body>
    <p><?php echo $objeto->mensaje; ?></p>
    <?php if ($controlador == "cUsuario" && $metodo == "registro") { ?>
        <p>
            <a href="index.php?controlador=cUsuario&metodo=iniciarSesion">
                Volver a iniciar sesión
            </a>
        </p>
    <?php } else { ?>
        <p><a href="index.php">Volver a administración</a></p>
    <?php } ?>
</body>
</html>
