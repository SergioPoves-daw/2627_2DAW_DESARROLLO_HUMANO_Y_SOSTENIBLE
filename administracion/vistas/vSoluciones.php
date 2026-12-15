<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de soluciones</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body class="paginaSoluciones">
    <header>
        <h1>GESTIÓN DE SOLUCIONES</h1>
    </header>
    <main id="contenidoSoluciones">
        <a href="index.php" class="volver">Volver</a>
        <section id="panelSoluciones">
            <table id="tablaSoluciones">
                <thead>
                    <tr>
                        <th>Nº solución</th>
                        <th>Solucion</th>
                        <th>Región</th>
                        <th>P+</th>
                        <th>P−</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($datos) && $datos["valido"]) { ?>
                        <?php foreach ($datos["soluciones"] as $solucion) { ?>
                            <tr>
                                <td class="numeroFila"><?php echo $solucion["idSolucion"]; ?></td>
                                <td><?php echo $solucion["enunciadoSolucion"]; ?></td>
                                <td><?php echo $solucion["nombreRegion"]; ?></td>
                                <td><?php echo $solucion["puntos_max"]; ?></td>
                                <td><?php echo $solucion["puntos_min"]; ?></td>
                                <td>
                                    <a href="index.php?controlador=cSoluciones&metodo=obtenerModSolucion&id=<?php echo $solucion["idSolucion"]; ?>"
                                        class="btnEditar">EDITAR</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5"><?php echo $datos["soluciones"]; ?></td>
                            <td></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
