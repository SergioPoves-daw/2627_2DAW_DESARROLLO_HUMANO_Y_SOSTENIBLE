<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de soluciones</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Gestión de soluciones</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <div class="tablaAdmin" role="region" aria-label="Listado de soluciones" tabindex="0">
            <table id="tablaSoluciones">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Solución</th>
                        <th scope="col">Región</th>
                        <th scope="col">P+</th>
                        <th scope="col">P−</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($datos) && $datos["valido"]) { ?>
                        <?php foreach ($datos["soluciones"] as $solucion) { ?>
                            <tr>
                                <td><?php echo $solucion["idSolucion"]; ?></td>
                                <td><?php echo htmlspecialchars($solucion["enunciadoSolucion"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($solucion["nombreRegion"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $solucion["puntos_max"]; ?></td>
                                <td><?php echo $solucion["puntos_min"]; ?></td>
                                <td>
                                    <a class="botonAdmin botonAdmin--secundario"
                                        href="index.php?controlador=cSoluciones&amp;metodo=obtenerModSolucion&amp;id=<?php echo $solucion["idSolucion"]; ?>&amp;idRegion=<?php echo $solucion["idRegion"]; ?>">Editar</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6"><?php echo htmlspecialchars($datos["soluciones"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
