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
    <title>Modificar región</title>
</head>
<body class="paginaModificarRegion">
    <h1>MODIFICAR REGIÓN</h1>
    <p>
        <a href="index.php?controlador=cRegiones&metodo=listar" class="volver">
            Volver
        </a>
    </p>
    <?php if ($datos == null) { ?>
        <p class="mensajeErrorRegion">
            Región no encontrada.
        </p>
    <?php } else { ?>
        <?php if (isset($datos["error"])) { ?>

            <p class="mensajeErrorRegion">
                <?php echo $datos["error"]; ?>
            </p>
        <?php } ?>
        <form id="formModificarRegion"
        enctype="multipart/form-data"
        method="post"
        action="index.php?controlador=cRegiones&metodo=modificar">
              
              
            <?php require __DIR__ . "/tokenAdmin.php"; ?>
            <input type="hidden" name="idRegion" value="<?php echo (int) $datos["idRegion"]; ?>">
            <!-- NOMBRE -->
            <label for="nombre">Nombre:</label>
            <input type="text"
                   name="nombre"
                   id="nombre"
                   maxlength="100"
                   value="<?php echo $datos["nombre"]; ?>"
                   required>
            <!-- BIENESTAR -->
            <label for="bienestar">Bienestar inicial:</label>
            <input type="number"
                   name="bienestar_inicial"
                   id="bienestar"
                   min="0"
                   max="100"
                   step="0.01"
                   value="<?php echo (float) $datos["bienestar_inicial"]; ?>"
                   required>
            <!-- CONTEXTO -->
            <label for="contexto">Contexto:</label>
            <textarea name="contexto" id="contexto" rows="5" required>
            <?php

                if (isset($datos["contexto"])) 
                {

                    echo $datos["contexto"];

                }
            ?></textarea>
            <!-- BANDERAS -->
            <h2>Banderas de la región</h2>
            <section id="ctnEditarBanderas">
                <?php for ($i = 1; $i <= 3; $i++) { ?>
                    <?php $campo = "bandera" . $i; ?>
                    <div class="editarBandera">
                        <label for="<?php echo $campo; ?>">

                            Bandera <?php echo $i; ?>
                        </label>

                        <?php if (!empty($datos[$campo])) { ?>

                            <img src="../juego/<?php echo $datos[$campo]; ?>"
                                 alt="Bandera <?php echo $i; ?>">

                        <?php } else { ?>
                            <p>Sin bandera</p>
                        <?php } ?>
                        <input type="file" id="<?php echo $campo; ?>" name="<?php echo $campo; ?>" accept=".png,image/png">
                        <small>Formato PNG. Máximo 15 MB.</small>
                    </div>
                <?php } ?>
            </section>
            <input type="submit" name="guardar" value="Guardar cambios">
        </form>
    <?php } ?>
</body>
</html>