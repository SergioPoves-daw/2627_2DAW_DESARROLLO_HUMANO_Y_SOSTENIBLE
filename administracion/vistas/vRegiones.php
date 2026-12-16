<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de regiones</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/regiones.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Gestión de regiones</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <div id="ctn-regiones">
            <?php foreach ($datos as $region) { ?>
                <article class="bloqueAdmin tarjeta-region">
                    <h2><?php echo htmlspecialchars($region["nombre"], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p>Bienestar inicial: <?php echo $region["bienestar_inicial"]; ?>%</p>
                    <p><?php echo htmlspecialchars($region["contexto"], ENT_QUOTES, 'UTF-8'); ?></p>

                    <div class="banderasListado">
                        <?php for ($i = 1; $i <= 3; $i++) {
                            $campo = "bandera" . $i;
                            if (!empty($region[$campo])) { ?>
                                <img src="../juego/<?php echo htmlspecialchars($region[$campo], ENT_QUOTES, 'UTF-8'); ?>" alt="Bandera <?php echo $i; ?>">
                            <?php }
                        } ?>
                    </div>

                    <a class="botonAdmin botonAdmin--secundario"
                        href="index.php?controlador=cRegiones&amp;metodo=modificar&amp;idRegion=<?php echo $region["idRegion"]; ?>">Editar región</a>
                </article>
            <?php } ?>
        </div>
    </main>
</body>

</html>
