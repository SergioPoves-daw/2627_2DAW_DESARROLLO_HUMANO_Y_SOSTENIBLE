<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar solución</title>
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
    <body class="paginaAltaSolucion">
        <header>
            <h1>EDITAR SOLUCIÓN</h1>
        </header>
        <main id="contenidoAltaSolucion">
            <section id="panelAltaSolucion">
                <!-- Si recibe M entonces es para modificar, si no, para alta de solución -->
                <form id="formAltaSolucion" action="index.php?controlador=cSoluciones&metodo=<?php echo $accion = ($datos["accion"] == "m") ? "modificarSolucion" : "altaSolucion"?>" method="post">
                    <?php require __DIR__ . '/tokenAdmin.php'; // Para poder ejecutar la función si es admin ?>
                    <input type="hidden" name="idSolucion" value="<?php echo $datos["solucion"]["idSolucion"]?>">

                    <label for="solucion">SOLUCIÓN</label>
                    <input type="text" id="solucion" name="solucion"
                        value="Mejorar el acceso al agua potable" required>
                    <label for="region">REGIÓN</label>
                    <select id="region" name="region" required>
                        <?php
                            foreach ($datos["regiones"] as $region) {
                                // Si la región del select coincide con la región de la solución, se selecciona automáticamente, si no, no.
                                $seleccionado = ($datos["solucion"]["idRegion"] == $region["idRegion"]) ? "selected" : "";
                                echo '<option value=' . $region["idRegion"] . ' ' . $seleccionado . '>' . $region["nombre"] . '</option>';
                            }
                        ?>
                    </select>
                    <div id="filaPuntos">
                        <div class="bloquePuntos">
                            <label for="puntosPositivos" class="textoVerde">P+</label>
                            <input type="number" id="puntosPositivos"
                                name="puntosPositivos" value="<?php echo $datos["solucion"]["puntos_max"]?>" required>
                        </div>
                        <div class="bloquePuntos">
                            <label for="puntosNegativos" class="textoRojo">P-</label>
                            <input type="number" id="puntosNegativos"
                                name="puntosNegativos" value="<?php echo $datos["solucion"]["puntos_min"]?>" required>
                        </div>
                    </div>
                    <div id="botonesEditarSolucion">
                        <a href="index.php?controlador=cSoluciones&metodo=listar" id="btnCancelarSolucion">CANCELAR</a>
                        <input type="submit" id="btnGuardarSolucion" value="GUARDAR">
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>