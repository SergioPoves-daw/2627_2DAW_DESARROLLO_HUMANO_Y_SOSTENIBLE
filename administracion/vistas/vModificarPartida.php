<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar partida</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Modificar partida</h1>
            <a class="botonAdmin botonAdmin--secundario"
                href="?controlador=cPartidas&metodo=listar">
                Volver a partidas
            </a>
        </header>

        <?php if ($datos === null) { ?>
            <p class="avisoAdmin">Partida no encontrada.</p>
        <?php } elseif (empty($datos["juego"]["regiones"])) { ?>
            <p class="avisoAdmin">Esta partida no tiene regiones disponibles.</p>
        <?php } else {
            $juego = $datos["juego"];
            $revision = 0;

            if (isset($juego["revision"])) {
                $revision = $juego["revision"];
            }
        ?>

            <form class="formularioAdmin" method="post"
                action="?controlador=cPartidas&metodo=modificar">

                <?php require __DIR__ . '/tokenAdmin.php'; ?>

                <input type="hidden" name="idPartida"
                    value="<?php echo (int) $datos["idPartida"]; ?>">

                <input type="hidden" name="revision"
                    value="<?php echo (int) $revision; ?>">

                <!-- Información general de la partida -->

                <div class="bloqueAdmin">
                    <h2>Información de la partida</h2>

                    <p>Identificador: <?php echo (int) $datos["idPartida"]; ?></p>

                    <p>Estado:
                        <?php
                        if ($datos["estado"] == "finalizada") {
                            echo "Finalizada";
                        } else {
                            echo "En curso";
                        }
                        ?>
                    </p>

                    <div class="campoAdmin">
                        <label for="fecha">Fecha de creación</label>
                        <input type="text" id="fecha" name="fecha"
                            value="<?php echo htmlentities($datos["fecha"]); ?>"
                            required>
                    </div>

                    <div class="campoAdmin">
                        <label for="ranura">Ranura</label>

                        <select name="ranura" id="ranura">
                            <?php for ($i = 1; $i <= 4; $i++) { ?>
                                <option value="<?php echo $i; ?>"
                                    <?php
                                    if ($datos["ranura"] == $i) {
                                        echo "selected";
                                    }
                                    ?>>
                                    Ranura 0<?php echo $i; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <!-- Regiones de la partida -->

                <details class="datosPartida bloqueAdmin" open>
                    <summary>
                        Regiones de la partida
                        (<?php echo count($juego["regiones"]); ?>)
                    </summary>

                    <div class="tablaAdmin">
                        <table>
                            <thead>
                                <tr>
                                    <th>Región</th>
                                    <th>Bienestar inicial (%)</th>
                                    <th>Bienestar actual (%)</th>
                                    <th>Respondidas</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($juego["regiones"] as $idRegion => $region) { ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlentities($region["nombre"]); ?>
                                        </td>

                                        <td>
                                            <input type="number"
                                                name="regiones[<?php echo (int) $idRegion; ?>][bienestar_inicial]"
                                                value="<?php echo (float) $region["bienestar_inicial"]; ?>"
                                                min="0" max="100" step="0.01"
                                                aria-label="Bienestar inicial de <?php echo htmlentities($region["nombre"]); ?>"
                                                required>
                                        </td>

                                        <td>
                                            <input type="number"
                                                name="regiones[<?php echo (int) $idRegion; ?>][bienestar_actual]"
                                                value="<?php echo (float) $region["bienestar_actual"]; ?>"
                                                min="0" max="100" step="0.01"
                                                aria-label="Bienestar actual de <?php echo htmlentities($region["nombre"]); ?>"
                                                required>
                                        </td>

                                        <td>
                                            <?php echo (int) $region["respondidos"]; ?> / 4
                                        </td>

                                        <td>
                                            <?php echo htmlentities(ucfirst($region["estado"])); ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </details>

                <!-- Preguntas sorteadas -->

                <details class="datosPartida bloqueAdmin">
                    <summary>Preguntas sorteadas</summary>

                    <div class="tablaAdmin">
                        <table>
                            <thead>
                                <tr>
                                    <th>Región</th>
                                    <th>Pregunta</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($juego["preguntas"] as $idRegion => $preguntas) {
                                    foreach ($preguntas as $pregunta) {
                                        $idProblema = $pregunta["idProblema"];
                                ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlentities($juego["regiones"][$idRegion]["nombre"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlentities($pregunta["enunciado"]); ?>
                                        </td>

                                        <td>
                                            <?php
                                            if (isset($juego["decisiones"][$idRegion][$idProblema])) {
                                                echo "Respondida";
                                            } else {
                                                echo "Pendiente";
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </details>

                <!-- Decisiones tomadas por el jugador -->

                <details class="datosPartida bloqueAdmin">
                    <summary>Decisiones tomadas</summary>

                    <?php if (empty($juego["decisiones"])) { ?>
                        <p>Todavía no se han tomado decisiones.</p>
                    <?php } else { ?>

                        <div class="tablaAdmin">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Región</th>
                                        <th>Pregunta</th>
                                        <th>Respuesta elegida</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    foreach ($juego["preguntas"] as $idRegion => $preguntas) {
                                        foreach ($preguntas as $pregunta) {
                                            $idProblema = $pregunta["idProblema"];

                                            if (isset($juego["decisiones"][$idRegion][$idProblema])) {
                                                $decision = $juego["decisiones"][$idRegion][$idProblema];

                                                $respuesta = "Respuesta no disponible";

                                                foreach ($pregunta["opciones"] as $opcion) {
                                                    if ($opcion["idSolucion"] == $decision["idSolucion"]) {
                                                        $respuesta = $opcion["texto"];
                                                        break;
                                                    }
                                                }
                                    ?>
                                        <tr>
                                            <td>
                                                <?php echo htmlentities($juego["regiones"][$idRegion]["nombre"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlentities($pregunta["enunciado"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlentities($respuesta); ?>
                                            </td>
                                        </tr>
                                    <?php
                                            }
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    <?php } ?>
                </details>

                <!-- Consecuencias de las decisiones -->

                <details class="datosPartida bloqueAdmin">
                    <summary>Consecuencias</summary>

                    <?php if (empty($juego["decisiones"])) { ?>
                        <p>Todavía no se han registrado consecuencias.</p>
                    <?php } else { ?>

                        <div class="tablaAdmin">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Región de origen</th>
                                        <th>Región afectada</th>
                                        <th>Cambio de bienestar</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    foreach ($juego["decisiones"] as $idRegion => $decisiones) {
                                        foreach ($decisiones as $decision) {
                                            foreach ($decision["cambios"] as $cambio) {
                                    ?>
                                        <tr>
                                            <td>
                                                <?php echo htmlentities($juego["regiones"][$idRegion]["nombre"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlentities($cambio["nombre"]); ?>
                                            </td>

                                            <td>
                                                <?php
                                                if ($cambio["puntos"] > 0) {
                                                    echo "+";
                                                }

                                                echo (float) $cambio["puntos"] . " puntos";
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                            }
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    <?php } ?>
                </details>

                <!-- Clasificación -->

                <details class="datosPartida bloqueAdmin">
                    <summary>Ranking</summary>

                    <?php if (empty($datos["RANKING"])) { ?>
                        <p>Esta partida todavía no está clasificada.</p>
                    <?php } else {
                        foreach ($datos["RANKING"] as $ranking) {
                    ?>
                        <p>Bienestar global:
                            <?php echo (float) $ranking["bienestar_global"]; ?>%
                        </p>

                        <p>Duración:
                            <?php echo (int) $ranking["duracion_seg"]; ?> segundos
                        </p>
                    <?php
                        }
                    }
                    ?>
                </details>

                <div class="accionesAdmin">
                    <button class="botonAdmin" type="submit" name="guardar">
                        Guardar cambios
                    </button>
                </div>
            </form>

        <?php } ?>
    </main>
</body>

</html>