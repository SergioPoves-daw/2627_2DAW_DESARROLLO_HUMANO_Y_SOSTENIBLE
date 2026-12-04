<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Formulario de región</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>

<body>
    <h1>Modificar región</h1>
    <p><a href="?controlador=cRegiones&metodo=listar">Volver a regiones</a></p>

    <?php if ($datos === null) { ?>
        <p>Región no encontrada.</p>
    <?php } else { ?>
        <form method="post" action="?controlador=cRegiones&metodo=modificar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idRegion" value="<?php echo $datos["idRegion"]; ?>">
            <p>
                <label>
                    Nombre
                    <input name="nombre" value="<?php echo htmlentities($datos['nombre']); ?>">
                </label>
            </p>
            <p>
                <label>
                    Bienestar inicial
                    <input name="bienestar_inicial" value="<?php echo htmlentities($datos['bienestar_inicial']); ?>">
                </label>
            </p>
            <p>
                <label>
                    Contexto
                    <textarea name="contexto" rows="4" cols="60"><?php echo htmlentities($datos['contexto']); ?></textarea>
                </label>
            </p>
            <p>
                <label>
                    Imagen
                    <input name="imagen" value="<?php echo htmlentities($datos['imagen'] ?? ""); ?>">
                </label>
            </p>
            <button type="submit" name="guardar">Guardar</button>
        </form>
    <?php } ?>
</body>

</html>
