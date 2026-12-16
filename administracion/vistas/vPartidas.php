<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Partidas</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Partidas</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">
                Volver
            </a>
        </header>

        <?php if (empty($datos)) { ?>
            <p class="avisoAdmin">No hay partidas guardadas.</p>
        <?php } ?>

        <div class="listaPartidasAdmin">

            <?php foreach ($datos as $partida) { ?>

                <article class="bloqueAdmin">

                    <!-- Información general de la partida -->

                    <header class="cabeceraAdmin">
                        <div>
                            <h2>Partida <?php echo (int) $partida["idPartida"]; ?></h2>

                            <p>
                                Usuario:
                                <?php echo htmlentities($partida["nombre_usuario"]); ?>
                            </p>

                            <p>
                                Ranura:
                                <?php echo (int) $partida["ranura"]; ?>
                            </p>

                            <p>
                                Estado:
                                <?php
                                if ($partida["estado"] == "finalizada") {
                                    echo "Finalizada";
                                } else {
                                    echo "En curso";
                                }
                                ?>
                            </p>

                            <p>
                                Fecha de creación:
                                <?php echo date("d/m/Y H:i", strtotime($partida["fecha"])); ?>
                            </p>

                            <p>
                                Último guardado:
                                <?php echo date("d/m/Y H:i", strtotime($partida["ultimo_guardado"])); ?>
                            </p>
                        </div>

                        <!-- Botones de administración -->

                        <div class="accionesAdmin">
                            <a class="botonAdmin botonAdmin--secundario"
                                href="?controlador=cPartidas&metodo=modificar&idPartida=<?php echo (int) $partida["idPartida"]; ?>">
                                Editar
                            </a>

                            <form method="post"
                                action="?controlador=cPartidas&metodo=borrarPartida"
                                onsubmit="return confirm('Se eliminará esta partida y todo su progreso. Confirma para continuar.');">

                                <?php require __DIR__ . '/tokenAdmin.php'; ?>

                                <input type="hidden" name="idPartida"
                                    value="<?php echo (int) $partida["idPartida"]; ?>">

                                <button class="botonAdmin botonAdmin--peligro" type="submit">
                                    Eliminar partida
                                </button>
                            </form>
                        </div>
                    </header>

                    <!-- Estadísticas de la partida -->

                    <details class="datosPartida">
                        <summary>Ver progreso de la partida</summary>

                        <?php if ($partida["tieneProgreso"]) { ?>

                            <div class="tablaAdmin">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Estadística</th>
                                            <th>Valor</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>Bienestar global</td>
                                            <td>
                                                <?php echo number_format($partida["bienestarGlobal"], 2, ",", "."); ?>%
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Regiones completadas</td>
                                            <td>
                                                <?php echo $partida["completadas"]; ?>
                                                /
                                                <?php echo $partida["totalRegiones"]; ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Preguntas respondidas</td>
                                            <td>
                                                <?php echo $partida["respondidas"]; ?>
                                                /
                                                <?php echo $partida["totalPreguntas"]; ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Región activa</td>
                                            <td>
                                                <?php echo htmlentities($partida["regionActiva"]); ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Barra de progreso -->

                            <div class="progresoPartida">
                                <p>
                                    Progreso de la partida:
                                    <?php echo number_format($partida["progreso"], 2, ",", "."); ?>%
                                </p>

                                <progress class="barraProgresoPartida"
                                    value="<?php echo (float) $partida["progreso"]; ?>"
                                    max="100"
                                    aria-label="Progreso de la partida">
                                </progress>
                            </div>

                        <?php } else { ?>

                            <p class="avisoAdmin">
                                Esta partida no tiene progreso disponible.
                            </p>

                        <?php } ?>

                    </details>

                </article>

            <?php } ?>

        </div>
    </main>
</body>

</html>