<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar región</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/regiones.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Modificar región</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php?controlador=cRegiones&amp;metodo=listar">Volver a regiones</a>
        </header>

        <?php if ($datos == null) { ?>
            <p class="avisoAdmin">Región no encontrada.</p>
        <?php } else { ?>
            <?php if (isset($datos["error"])) { ?>
                <p class="avisoAdmin avisoAdmin--error" role="alert"><?php echo htmlspecialchars($datos["error"], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>

            <form class="formularioAdmin" id="formModificarRegion" method="post"
                action="index.php?controlador=cRegiones&amp;metodo=modificar">
                <?php require __DIR__ . "/tokenAdmin.php"; ?>
                <input type="hidden" name="idRegion" value="<?php echo $datos["idRegion"]; ?>">

                <div class="campoAdmin">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" maxlength="100"
                        value="<?php echo htmlspecialchars($datos["nombre"], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="campoAdmin">
                    <label for="bienestar">Bienestar inicial</label>
                    <input type="number" id="bienestar" name="bienestar_inicial" min="0" max="100" step="0.01"
                        value="<?php echo $datos["bienestar_inicial"]; ?>" required>
                </div>
                <div class="campoAdmin">
                    <label for="contexto">Contexto</label>
                    <textarea name="contexto" id="contexto" rows="5" required><?php echo htmlspecialchars($datos["contexto"], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <section class="campoAdmin" aria-labelledby="tituloBanderas">
                    <h2 id="tituloBanderas">Banderas de la región</h2>
                    <div class="banderasEstaticas">
                        <?php for ($i = 1; $i <= 3; $i++) {
                            $campo = "bandera" . $i;
                            if (!empty($datos[$campo])) { ?>
                                <img src="../juego/<?php echo htmlspecialchars($datos[$campo], ENT_QUOTES, 'UTF-8'); ?>" alt="Bandera <?php echo $i; ?>">
                            <?php }
                        } ?>
                    </div>
                </section>

                <div class="accionesAdmin">
                    <input class="botonAdmin" type="submit" name="guardar" value="Guardar cambios">
                </div>
            </form>
        <?php } ?>
    </main>
</body>

</html>
