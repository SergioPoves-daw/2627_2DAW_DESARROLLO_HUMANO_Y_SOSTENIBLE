<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/general.css">

    <link rel="stylesheet" href="css/formularios.css">

    <link rel="stylesheet" href="css/gestion.css">

    <link rel="stylesheet" href="css/soluciones.css">

    <link rel="stylesheet" href="css/regiones.css">

    <title>Modificación de Región</title>

</head>

<body class="paginaModificarRegion">

    <header>

        <h1>MODIFICAR REGIÓN</h1>

        <a href="?controlador=cRegiones&metodo=listar"
           class="volver">Volver</a>

    </header>


    <main>

        <?php if ($datos === null) { ?>

            <p>Región no encontrada.</p>

        <?php } else { ?>


            <?php if (isset($datos["error"])) { ?>

                <p class="mensajeErrorRegion">

                    <?php echo $datos["error"]; ?>

                </p>

            <?php } ?>


            <form id="formModificarRegion"
                  method="post"
                  enctype="multipart/form-data"
                  action="?controlador=cRegiones&metodo=modificar">


                <?php require __DIR__ . '/tokenAdmin.php'; ?>


                <input type="hidden"
                       name="idRegion"
                       value="<?php echo $datos["idRegion"]; ?>">


                <label for="nombre">Nombre:</label>

                <input type="text"
                       id="nombre"
                       name="nombre"
                       maxlength="100"
                       value="<?php echo $datos["nombre"]; ?>"
                       required>


                <label for="bienestar">Bienestar inicial:</label>

                <input type="number"
                       id="bienestar"
                       name="bienestar_inicial"
                       min="0"
                       max="100"
                       step="0.01"
                       value="<?php echo $datos["bienestar_inicial"]; ?>"
                       required>


                <label for="contexto">Contexto:</label>

                <textarea id="contexto"
                          name="contexto"
                          rows="4"
                          required><?php echo $datos["contexto"]; ?></textarea>


                <h2>BANDERAS</h2>


                <section id="ctnEditarBanderas">

                    <?php for ($i = 1; $i <= 3; $i++) { ?>
                        <section class="editarBandera">
                            <label for="bandera<?php echo $i; ?>">
                                Bandera <?php echo $i; ?>
                            </label>
                            <?php if (!empty($datos["bandera" . $i])) { ?>
                                <img src="<?php echo $datos["bandera" . $i]; ?>"
                                     alt="Bandera <?php echo $i; ?>">
                            <?php } else { ?>
                                <p>Sin bandera</p>
                            <?php } ?>
                            <input type="file"
                                   id="bandera<?php echo $i; ?>"
                                   name="bandera<?php echo $i; ?>"
                                   accept=".png,image/png">
                            <small>PNG - Máximo 15 MB</small>
                        </section>
                    <?php } ?>
                </section>
                <input type="submit" name="guardar" value="GUARDAR CAMBIOS">
            </form>
        <?php } ?>
    </main>
</body>
</html>