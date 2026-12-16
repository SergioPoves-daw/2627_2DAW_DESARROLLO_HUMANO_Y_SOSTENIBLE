<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Validación</title>
    <link rel="stylesheet" href="css/general.css">
</head>

<body>
<<<<<<< HEAD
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
=======
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Validación</h1>
        </header>

        <p class="avisoAdmin" role="status"><?php
            echo htmlspecialchars($objeto->mensaje ?? $datos ?? '', ENT_QUOTES, 'UTF-8');
        ?></p>
        <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver a administración</a>
    </main>
>>>>>>> origin/devAbraham
</body>

</html>
