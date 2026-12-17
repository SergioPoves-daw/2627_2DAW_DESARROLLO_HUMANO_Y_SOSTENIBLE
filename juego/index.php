<?php
    require_once __DIR__ . "/../administracion/config/sesion.php";
    iniciarSesionImpactoGlobal();

    // El menú necesita una sesión de jugador.
    if (!isset($_SESSION["idJugador"])) {
        header("Location: ../administracion/index.php?controlador=cUsuario&metodo=iniciarSesion");
        exit;
    }
    // Obtenemos los tres primeros jugadores del ranking.
    require_once __DIR__ . "/../administracion/controladores/cRanking.php";

    $ranking = [];
    $errorRanking = false;

    try {
        $controladorRanking = new cRanking();
        $ranking = $controladorRanking->obtenerTopTres();
    } catch (Throwable $error) {
        $errorRanking = true;
    }

    // Colores correspondientes a cada posición.
    $colores = ["oro", "plata", "bronce"];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/cargando-juego.css">
    <script src="js/cargandoJuego.js"></script>
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="apple-touch-icon" href="img/app-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="icon" type="image/png" href="img/logo.png">
    <title>Impacto Global</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="preload" as="image" href="img/guia_pulsado.png">
    <link rel="preload" as="image" href="img/opc_admin_pulsado.png">
    <link rel="stylesheet" href="css/guia.css">
    <link rel="stylesheet" href="css/mapa.css">
    <link rel="stylesheet" href="css/estadisticas.css">
    <link rel="stylesheet" href="css/mapa-ajustes.css">
    <link rel="stylesheet" href="css/inicio.css">
    <link rel="stylesheet" href="css/ranking.css">
    <link rel="stylesheet" href="css/audio.css">
    <link rel="stylesheet" href="css/guia-adaptable.css">
    <link rel="stylesheet" href="css/juego-tactil.css">
    <link rel="stylesheet" href="css/pantalla-completa.css">
    <link rel="preload" as="image" href="img/pantalla-completa-pulsado.png" media="(any-pointer: coarse)">
    <link rel="stylesheet" href="css/orientacion-juego.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
</head>

<body class="paginaInicio">
    <section class="cargandoJuego" role="status">
        <p>Cargando juego…</p>
        <div class="cargandoJuego__bloques" aria-hidden="true">
            <i></i><i></i><i></i><i></i><i></i>
        </div>
    </section>
    <section class="aviso-orientacion" aria-labelledby="titulo-orientacion">
        <div class="aviso-orientacion__contenido">
            <span class="aviso-orientacion__dispositivo" aria-hidden="true"></span>
            <h1 id="titulo-orientacion">Gira el dispositivo para jugar</h1>
            <p>Pon el móvil o la tableta en horizontal. Si la pantalla no gira, revisa el bloqueo de rotación.</p>
        </div>
    </section>

    <header>
        <div id="titulo">
            <img src="img/titulo.png" alt="Título">
        </div>
        <form id="formCerrarSesion" method="post" action="../administracion/index.php?controlador=cUsuario&metodo=cerrarSesion">
            <input type="hidden" name="tokenJugador" value="<?php echo $_SESSION["tokenJugador"]; ?>">

            <button type="submit" id="botonCerrarSesion" aria-label="Cerrar sesión" title="Cerrar sesión">
                <img class="cerrarNormal" src="img/cerrar_sesion.png" alt="Cerrar sesión">
                <img class="cerrarPulsado" src="img/cerrar_sesion_pulsado.png" alt="">
            </button>
        </form>
    </header>
    <main id="inicioContenido">
        <div id="ctnBotonesPrincipales">
            <div class="botonPrincipal">
                <a href="continuar.html?nueva=1"><img src="img/nuevo_juego.png" alt="Botón nuevo juego"></a>
            </div>

            <div class="botonPrincipal">
                <a href="continuar.html">
                    <img src="img/continuar.png" alt="Continuar partida">
                </a>
            </div>

            <div class="botonPrincipal">
                <button type="button" class="botonAbrirAudio" data-abrir-audio aria-haspopup="dialog"
                    aria-controls="opcionesAudio">
                    <img src="img/opc.png" alt="Opciones">
                </button>
            </div>
        </div>
        <!-- Puntuaciones de ejemplo del menú -->
        <section id="miniRanking">
            <div class="marcoRanking">
                <h2 id="tituloRanking">RANKING GLOBAL</h2>
                <table id="tablaMiniRanking">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nombre</th>
                            <th>Bienestar global</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($errorRanking) { ?>

                            <tr>
                                <td colspan="4">
                                    No se pudo cargar el ranking.
                                </td>
                            </tr>

                        <?php } elseif (empty($ranking)) { ?>

                            <tr>
                                <td colspan="4">
                                    Todavía no hay jugadores clasificados.
                                </td>
                            </tr>

                        <?php } else { ?>

                            <?php foreach ($ranking as $indice => $jugador) {

                                $puesto = $indice + 1;
                                $color = $colores[$indice];
                                $bienestar = (float) $jugador["bienestar_global"];
                                $fecha = date("d/m", strtotime($jugador["fecha_actualizacion"]));

                            ?>

                                <tr class="<?php echo $color; ?>">

                                    <td>
                                        <span class="puestoRanking">
                                            <?php echo $puesto; ?>º
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo $jugador["nombre_usuario"]; ?>
                                    </td>

                                    <td>
                                        <div class="barraRanking">

                                            <div class="rellenoRanking"
                                                style="width: <?php echo $bienestar; ?>%;">
                                            </div>

                                            <span>
                                                <?php echo number_format($bienestar, 2, ",", "."); ?>%
                                            </span>

                                        </div>
                                    </td>

                                    <td>
                                        <?php echo $fecha; ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } ?>
                    </tbody>
                </table>

                <div class="contenedorVerMas">
                    <a href="ranking.php" class="botonRanking">
                        Ver ranking completo
                    </a>
                </div>

            </div>
        </section>
    </main>
    <footer>
        <div id="ctnBotonesSecundarios">
            <div class="botonSecundario">
                <a href="guia.html"><img src="img/guia.png" alt="Botón como jugar"></a>
            </div>

            <?php if (isset($_SESSION["idAdmin"]) && $_SESSION["idAdmin"] == $_SESSION["idJugador"]) { ?>
                <div class="botonSecundario">
                    <a href="../administracion/index.php"><img src="img/opc_admin.png" alt="Administración"></a>
                </div>
            <?php } ?>

            <button type="button" class="botonSecundario botonPantallaMenu"
                    data-pantalla-completa aria-label="Pantalla completa" aria-pressed="false">
                <img src="img/pantalla-completa.png" alt="">
            </button>

            <div class="botonSecundario">
                <button type="button" id="interruptorMusica" class="botonAbrirAudio" role="switch" aria-label="Música"
                    aria-checked="false">
                    <img src="img/sinSonido.png" alt="">
                </button>
            </div>
        </div>
    </footer>
    <p id="mensajePantallaCompleta" class="mensajePantalla" role="status" hidden></p>

    <dialog id="opcionesAudio" aria-labelledby="tituloOpcionesAudio">
        <h2 id="tituloOpcionesAudio">Opciones de sonido</h2>
        <div class="ajusteAudio">
            <label for="volumenMusica">Música</label>
            <output id="nivelMusica" for="volumenMusica"></output>
            <input id="volumenMusica" type="range" min="0" max="100" step="1" autofocus>
        </div>
        <div class="ajusteAudio">
            <label for="volumenEfectos">Efectos</label>
            <output id="nivelEfectos" for="volumenEfectos"></output>
            <input id="volumenEfectos" type="range" min="0" max="100" step="1">
        </div>
        <form method="dialog">
            <button type="submit">Cerrar</button>
        </form>
    </dialog>

    <script src="js/audio/musica.js"></script>
    <script src="js/audio/efectos.js"></script>
    <script src="js/audio/menu.js"></script>
    <script src="js/pantallaCompleta.js"></script>

</body>

</html>
