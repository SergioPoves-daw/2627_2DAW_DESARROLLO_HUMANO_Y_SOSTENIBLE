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
                <form id="formAltaSolucion" action="" method="post">
                    <input type="hidden" name="idSolucion" value="1">
                    <label for="solucion">SOLUCIÓN</label>
                    <input type="text" id="solucion" name="solucion"
                        value="Mejorar el acceso al agua potable" required>
                    <label for="region">REGIÓN</label>
                    <select id="region" name="region" required>
                        <?php
                            foreach ($datos["regiones"] as $region) {
                                echo '<option>' . $region["nombre"] . '</option'>
                            }
                        ?>
                        <option value="1">Europa Meridional</option>
                        <option value="2" selected>África Occidental</option>
                        <option value="3">Asia Oriental</option>
                    </select>
                    <div id="filaPuntos">
                        <div class="bloquePuntos">
                            <label for="puntosPositivos" class="textoVerde">P+</label>
                            <input type="number" id="puntosPositivos"
                                name="puntosPositivos" value="13" required>
                        </div>
                        <div class="bloquePuntos">
                            <label for="puntosNegativos" class="textoRojo">P-</label>
                            <input type="number" id="puntosNegativos"
                                name="puntosNegativos" value="6" required>
                        </div>
                    </div>
                    <div id="botonesEditarSolucion">
                        <a href="gestionSoluciones.html"
                            id="btnCancelarSolucion">CANCELAR</a>
                        <input type="submit" id="btnGuardarSolucion"
                            value="GUARDAR">
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>