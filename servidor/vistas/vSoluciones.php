<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gestión de soluciones</title>
        <link rel="stylesheet" href="vistas/general.css">
        <link rel="stylesheet" href="vistas/formularios.css">
        <link rel="stylesheet" href="vistas/menu.css">
        <link rel="stylesheet" href="vistas/gestion.css">
        <link rel="stylesheet" href="vistas/guia.css">
        <link rel="stylesheet" href="vistas/mapa.css">
        <link rel="stylesheet" href="vistas/botones-antiguos.css">
        <link rel="stylesheet" href="vistas/estadisticas.css">
        <link rel="stylesheet" href="vistas/mapa-ajustes.css">
        <link rel="stylesheet" href="vistas/inicio.css">
        <link rel="stylesheet" href="vistas/guia-adaptable.css">
        <link rel="stylesheet" href="vistas/soluciones.css">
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
                        <?php
                        if (isset($datos) && $datos["valido"]) {
                            foreach ($datos["soluciones"] as $solucion) {
                                echo '<tr>';
                                    echo '<td class="numeroFila">' . $solucion["idSolucion"] . '</td>';
                                    echo '<td>' . $solucion["enunciadoSolucion"] . '</td>';
                                    echo '<td>' . $solucion["nombreRegion"] . '</td>';
                                    echo '<td>' . $solucion["puntos_max"] . '</td>';
                                    echo '<td>' . $solucion["puntos_min"] . '</td>';
                                    echo '<td><a href="index.php?controlador=cSoluciones&metodo=obtenerModSolucion&id=' . $solucion["idSolucion"] . '" class="btnEditar">EDITAR</a></td>';                               echo '</tr>';
                            }  
                        }
                        else {
                            echo '<td colspan=5>' . $datos["soluciones"] . '<td>';
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </main>
    </body>
</html>