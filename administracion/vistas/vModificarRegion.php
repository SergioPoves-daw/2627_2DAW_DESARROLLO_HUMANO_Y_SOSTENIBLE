<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="stylesheet" href="css/regiones.css">

    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar región</title>
</head>

<body class="paginaModificarRegion">
    <h1>MODIFICAR REGIÓN</h1>

    <a href="index.php?controlador=cRegiones&metodo=listar" class="volver">
        Volver
    </a>

    <?php if ($datos == null) { ?>
        <p>Región no encontrada.</p>
    <?php } else { ?>
        <?php if (isset($datos["error"])) { ?>
            <p class="mensajeErrorRegion"><?php echo $datos["error"]; ?></p>
        <?php } ?>

        <form id="formModificarRegion" method="post" action="index.php?controlador=cRegiones&metodo=modificar">
            <?php require __DIR__ . "/tokenAdmin.php"; ?>
            <input type="hidden" name="idRegion" value="<?php echo $datos["idRegion"]; ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" value="<?php echo $datos["nombre"]; ?>" required>

            <label for="bienestar">Bienestar inicial:</label>
            <input type="number" id="bienestar" name="bienestar_inicial" min="0" max="100" step="0.01"
                value="<?php echo $datos["bienestar_inicial"]; ?>" required>

            <label for="contexto">Contexto:</label>
            <textarea name="contexto" id="contexto" rows="5" required><?php echo $datos["contexto"]; ?></textarea>

            <h2>Banderas de la región</h2>
            <section class="banderasEstaticas">
                <?php
                for ($i = 1; $i <= 3; $i++) {
                    $campo = "bandera" . $i;
                    if (!empty($datos[$campo])) {
                        echo '<img src="../juego/' . $datos[$campo] . '" alt="Bandera">';
                    }
                }
                ?>
            </section>

            <input type="submit" name="guardar" value="Guardar cambios">
        </form>
    <?php } ?>
</body>
</html>
