<?php
$opciones = ['A', 'B', 'C', 'D'];
$soluciones = $datos["soluciones"];
$problema = $datos["idProblema"];

// Usamos el mismo formulario para crear y modificar preguntas.
$titulo = "Nueva pregunta";
$accion = "altaProblema";
$idProblema = "";
$enunciado = "";

if ($problema !== null) {
    $titulo = "Modificar pregunta";
    $accion = "modificarProblema";
    if (isset($problema["idProblema"])) {
        $idProblema = $problema["idProblema"];
    }
    if (isset($problema["enunciado"])) {
        $enunciado = $problema["enunciado"];
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de preguntas</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Gestión de preguntas</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <div class="columnasPreguntas">
            <section class="bloqueAdmin" aria-labelledby="tituloPreguntas">
                <header class="cabeceraAdmin">
                    <h2 id="tituloPreguntas">Preguntas</h2>
                    <a class="botonAdmin" href="?controlador=cProblemas&amp;metodo=mostrarAltaProblema#tituloFormularioPregunta">Nueva pregunta</a>
                </header>

                <?php if (isset($datos["regiones"])) { ?>
                    <ul class="listaPreguntas">
                        <?php foreach ($datos["problemas"] as $pregunta) { ?>
                            <li>
                                <a href="?controlador=cProblemas&amp;metodo=mostrarModificarProblema&amp;id=<?php echo $pregunta["idProblema"]; ?>#tituloFormularioPregunta">
                                    <?php echo htmlspecialchars($pregunta["enunciado"], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>No hay preguntas disponibles.</p>
                <?php } ?>
            </section>

            <section class="bloqueAdmin" aria-labelledby="tituloFormularioPregunta">
                <header class="cabeceraAdmin">
                    <h2 id="tituloFormularioPregunta"><?php echo $titulo; ?></h2>
                </header>

                <?php if (!$datos["editable"]) { ?>
                    <p class="avisoAdmin">Selecciona una pregunta del listado para editarla o pulsa «Nueva pregunta».</p>
                <?php } else { ?>
                    <form class="formularioAdmin" action="index.php?controlador=cProblemas&amp;metodo=<?php echo $accion; ?>" method="post">
                        <?php require __DIR__ . '/tokenAdmin.php'; ?>
                        <input type="hidden" name="idProblema" value="<?php echo $idProblema; ?>">

                        <div class="campoAdmin">
                            <label for="idRegion">Región</label>
                            <select name="idRegion" id="idRegion" required>
                                <?php foreach ($datos["regiones"] ?? [] as $region) { ?>
                                    <option value="<?php echo $region["idRegion"]; ?>"
                                        <?php if (isset($problema["idRegion"]) && $problema["idRegion"] == $region["idRegion"]) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($region["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="campoAdmin">
                            <label for="enunciado">Enunciado</label>
                            <input type="text" id="enunciado" name="enunciado"
                                value="<?php echo htmlspecialchars($enunciado, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <fieldset class="respuestasAdmin">
                            <legend>Respuestas</legend>

                            <?php foreach ($opciones as $opcion) {
                                $texto = "";
                                $idSolucion = "";
                                $pMin = 0;
                                $pMax = 0;

                                // Recuperamos los datos de cada solución al modificar.
                                if (isset($soluciones[$opcion], $problema["idProblema"])) {
                                    foreach ($soluciones[$opcion] as $solucion) {
                                        if ($solucion["idProblema"] == $idProblema) {
                                            $texto = $solucion["texto"];
                                            $idSolucion = $solucion["idSolucion"];

                                            if (isset($solucion["puntos_min"])) {
                                                $pMin = $solucion["puntos_min"];
                                            }

                                            if (isset($solucion["puntos_max"])) {
                                                $pMax = $solucion["puntos_max"];
                                            }

                                            break;
                                        }
                                    }
                                }
                            ?>

                                <div class="bloqueRespuesta">

                                    <!-- Texto de la solución -->

                                    <div class="campoAdmin">
                                        <label for="opc<?php echo $opcion; ?>">
                                            <?php echo $opcion; ?>
                                        </label>

                                        <input type="hidden"
                                            name="idSoluciones[<?php echo $opcion; ?>]"
                                            value="<?php echo $idSolucion; ?>">

                                        <input type="text"
                                            id="opc<?php echo $opcion; ?>"
                                            name="opciones[<?php echo $opcion; ?>]"
                                            value="<?php echo htmlspecialchars($texto, ENT_QUOTES, 'UTF-8'); ?>"
                                            required>
                                    </div>

                                    <!-- Puntos de la solución -->

                                    <div class="puntosRespuesta">

                                        <div class="campoPuntos">
                                            <label for="min<?php echo $opcion; ?>">
                                                Puntos mínimos
                                            </label>

                                            <input type="number"
                                                id="min<?php echo $opcion; ?>"
                                                name="puntosMin[<?php echo $opcion; ?>]"
                                                value="<?php echo (int) $pMin; ?>"
                                                min="-99" max="99" required>
                                        </div>

                                        <div class="campoPuntos">
                                            <label for="max<?php echo $opcion; ?>">
                                                Puntos máximos
                                            </label>

                                            <input type="number"
                                                id="max<?php echo $opcion; ?>"
                                                name="puntosMax[<?php echo $opcion; ?>]"
                                                value="<?php echo (int) $pMax; ?>"
                                                min="-99" max="99" required>
                                        </div>

                                    </div>
                                </div>

                            <?php } ?>

                        </fieldset>

                        <div class="accionesAdmin">
                            <button class="botonAdmin" type="submit">Guardar cambios</button>
                            <a class="botonAdmin botonAdmin--secundario" href="?controlador=cProblemas&amp;metodo=listar">Cancelar</a>
                            <?php if ($idProblema !== '') { ?>
                                <a class="botonAdmin botonAdmin--peligro"
                                    href="?controlador=cProblemas&amp;metodo=mostrarEliminarProblema&amp;id=<?php echo $idProblema; ?>">Eliminar</a>
                            <?php } ?>
                        </div>
                    </form>
                <?php } ?>
            </section>
        </div>
    </main>
</body>

</html>
