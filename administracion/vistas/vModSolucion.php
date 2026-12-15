<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Editar solución</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body class="paginaAltaSolucion">
    <header>
        <h1>EDITAR SOLUCIÓN</h1>
    </header>
    <main id="contenidoAltaSolucion">
        <section id="panelAltaSolucion">
            <form id="formAltaSolucion" action="index.php?controlador=cSoluciones&metodo=modificarSolucion" method="post">
                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                <input type="hidden" name="idSolucion" value="<?php echo $datos["solucion"]["idSolucion"]; ?>">

                <label for="solucion">SOLUCIÓN</label>
                <input type="text" id="solucion" name="solucion"
                    value="<?php echo $datos["solucion"]["enunciadoSolucion"]; ?>" required>
                <label for="region">REGIÓN</label>
                <select id="region" name="region" required>
                    <?php
                        foreach ($datos["regiones"] as $region) {
                            $seleccionado = "";
                            if ($datos["solucion"]["idRegion"] == $region["idRegion"]) {
                                $seleccionado = "selected";
                            }
                            echo '<option value=' . $region["idRegion"] . ' ' . $seleccionado . '>' . $region["nombre"] . '</option>';
                        }
                    ?>
                </select>
                <div id="filaPuntos">
                    <div class="bloquePuntos">
                        <label for="puntosPositivos" class="textoVerde">P+</label>
                        <input type="number" id="puntosPositivos"
                            name="puntosPositivos" value="<?php echo $datos["solucion"]["puntos_max"]; ?>" required>
                    </div>
                    <div class="bloquePuntos">
                        <label for="puntosNegativos" class="textoRojo">P-</label>
                        <input type="number" id="puntosNegativos"
                            name="puntosNegativos" value="<?php echo $datos["solucion"]["puntos_min"]; ?>" required>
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
