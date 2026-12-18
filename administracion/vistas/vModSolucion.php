<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Editar solución</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Editar solución</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php?controlador=cSoluciones&amp;metodo=listar">Volver a soluciones</a>
        </header>

        <form class="formularioAdmin" id="formAltaSolucion"
            action="index.php?controlador=cSoluciones&amp;metodo=modificarSolucion" method="post">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idSolucion" value="<?php echo $datos["solucion"]["idSolucion"]; ?>">

            <input type="hidden" name="regionOriginal" value="<?php echo (int) $datos["solucion"]["idRegion"]; ?>">
            <div class="campoAdmin">
                <label for="solucion">Solución (texto común a todas las regiones)</label>
                <input type="text" id="solucion" name="solucion"
                    value="<?php echo htmlspecialchars($datos["solucion"]["enunciadoSolucion"], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="campoAdmin">
                <label for="region">Región</label>
                <select id="region" name="region" required>
                    <?php foreach ($datos["regiones"] as $region) { ?>
                        <option value="<?php echo $region["idRegion"]; ?>"
                            <?php if ($datos["solucion"]["idRegion"] == $region["idRegion"]) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($region["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div id="filaPuntos">
                <div class="campoAdmin">
                    <label for="puntosPositivos">Puntos positivos</label>
                    <input type="number" id="puntosPositivos" name="puntosPositivos"
                        value="<?php echo $datos["solucion"]["puntos_max"]; ?>" required>
                </div>
                <div class="campoAdmin">
                    <label for="puntosNegativos">Puntos negativos</label>
                    <input type="number" id="puntosNegativos" name="puntosNegativos"
                        value="<?php echo $datos["solucion"]["puntos_min"]; ?>" required>
                </div>
            </div>
            <div class="accionesAdmin">
                <button class="botonAdmin" type="submit">Guardar</button>
            </div>
        </form>
    </main>
</body>

</html>
