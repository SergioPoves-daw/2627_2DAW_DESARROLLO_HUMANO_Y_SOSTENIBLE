<?php
require_once __DIR__ . "/../administracion/config/sesion.php";
require_once __DIR__ . "/../administracion/controladores/cRanking.php";

iniciarSesionImpactoGlobal();

// Comprobamos que el jugador haya iniciado sesión.
if (!isset($_SESSION["idJugador"])) {
    header("Location: ../administracion/index.php?controlador=cUsuario&metodo=iniciarSesion");
    exit;
}

$idJugador = $_SESSION["idJugador"];
$ranking = [];
$errorRanking = false;
$miPosicion = 0;

// Obtenemos la clasificación completa.
try {
    $controladorRanking = new cRanking();
    $ranking = $controladorRanking->obtenerRankingCompleto();
} catch (Throwable $error) {
    $errorRanking = true;
}

$totalJugadores = count($ranking);

// Buscamos la posición del jugador conectado.
foreach ($ranking as $indice => $jugador) {
    if ($jugador["idUsuario"] == $idJugador) {
        $miPosicion = $indice + 1;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/ranking.css">

    <title>Ranking - Impacto Global</title>
</head>

<body class="paginaRanking">

    <header class="cabeceraRanking">
        <h1>RANKING GLOBAL</h1>
    </header>

    <main id="contenidoRanking">

        <section class="contenedorRanking marcoRanking" tabindex="0" aria-label="Clasificación global">

            <?php if ($errorRanking) { ?>

                <p class="mensajeRanking">
                    No se pudo cargar el ranking.
                </p>

            <?php } elseif (empty($ranking)) { ?>

                <p class="mensajeRanking">
                    Todavía no hay jugadores clasificados.
                </p>

            <?php } else { ?>

                <table id="tablaRanking">

                    <thead>
                        <tr>
                            <th>Posición</th>
                            <th>Jugador</th>
                            <th>Bienestar global</th>
                            <th>Tiempo</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ranking as $indice => $jugador) {

                            $puesto = $indice + 1;
                            $bienestar = (float) $jugador["bienestar_global"];

                            // Comprobamos si la partida tiene duración registrada.
                            if ($jugador["duracion_seg"] === null) {
                                $tiempo = "Sin registrar";
                            } else {
                                $duracion = (int) $jugador["duracion_seg"];

                                // Convertimos los segundos en horas, minutos y segundos.
                                $horas = intdiv($duracion, 3600);
                                $minutos = intdiv($duracion % 3600, 60);
                                $segundos = $duracion % 60;

                                $tiempo = sprintf(
                                    "%02d:%02d:%02d",
                                    $horas,
                                    $minutos,
                                    $segundos
                                );
                            }

                            // Formateamos la fecha.
                            $fecha = date(
                                "d/m/Y",
                                strtotime($jugador["fecha_actualizacion"])
                            );

                            // Asignamos una clase a los tres primeros puestos.
                            $clase = "puestoNormal";

                            if ($puesto == 1) {
                                $clase = "oro";
                            } elseif ($puesto == 2) {
                                $clase = "plata";
                            } elseif ($puesto == 3) {
                                $clase = "bronce";
                            }

                            // Identificamos al jugador conectado.
                            if ($jugador["idUsuario"] == $idJugador) {
                                $clase .= " jugadorActual";
                            }
                        ?>

                            <tr class="<?php echo $clase; ?>">

                                <td>
                                    <span class="puestoRanking">
                                        <?php echo $puesto; ?>º
                                    </span>
                                </td>

                                <td class="nombreJugador">
                                    <?php
                                    echo htmlspecialchars($jugador["nombre_usuario"], ENT_QUOTES, "UTF-8");

                                    if ($jugador["idUsuario"] == $idJugador) {
                                        echo " (Tú)";
                                    }
                                    ?>
                                </td>

                                <td>
                                    <div class="barraRanking">

                                        <progress
                                            class="rellenoRanking"
                                            value="<?php echo $bienestar; ?>"
                                            max="100"
                                            aria-label="Bienestar global">
                                        </progress>

                                        <span class="porcentajeRanking">
                                            <?php echo number_format($bienestar, 2, ",", "."); ?>%
                                        </span>

                                    </div>
                                </td>

                                <td class="tiempoRanking">
                                    <?php echo $tiempo; ?>
                                </td>

                                <td class="fechaRanking">
                                    <?php echo $fecha; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>
                </table>

            <?php } ?>

        </section>

        <!-- Posición del jugador conectado -->

        <?php if (!$errorRanking) { ?>

            <section class="miPosicion">

                <?php if ($miPosicion > 0) { ?>

                    <p>
                        Tu posición:
                        <?php echo $miPosicion; ?>º
                        de
                        <?php echo $totalJugadores; ?>
                        jugadores.
                    </p>

                <?php } else { ?>

                    <p>
                        Completa una partida para aparecer en el ranking.
                    </p>

                <?php } ?>

            </section>

        <?php } ?>

    </main>

    <footer class="pieRanking">
        <a href="index.php" class="botonRanking">
            Volver al menú
        </a>
    </footer>

</body>

</html>