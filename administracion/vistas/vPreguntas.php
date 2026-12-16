
<?php
$opciones = ['A', 'B', 'C', 'D'];
$soluciones = $datos["soluciones"];
$problema = $datos["idProblema"];

// Usamos el mismo formulario para crear y modificar preguntas.
$titulo = "Nueva pregunta";
$accion = "altaProblema";
$idProblema = "";
$enunciado = "";
$estiloEliminar = 'style="pointer-events:none; opacity:0.5;"';

if ($problema !== null) {
    $titulo = "Modificar pregunta";
    $accion = "modificarProblema";
    $estiloEliminar = "";
    if (isset($problema["idProblema"])) {
        $idProblema = $problema["idProblema"];
    }
    if (isset($problema["enunciado"])) {
        $enunciado = $problema["enunciado"];
    }
}

$deshabilitado = "";
if (!$datos["editable"]) {
    $deshabilitado = "disabled";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Opciones de preguntas</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body>
    <header>
        <h1>GESTIÓN DE PREGUNTAS</h1>
    </header>
    <main>
        <a href="index.php" class="volver">Volver</a>

        <aside id="ctn-preguntas" class="contenedorPrincipal">
            <h2>Preguntas <a href="?controlador=cProblemas&metodo=mostrarAltaProblema">+ Nueva</a></h2>
            <hr>
            <div id="ctn-lista-preguntas">
                <?php
                if (isset($datos["regiones"])) {
                    foreach ($datos["problemas"] as $pregunta) {
                        echo '<p>' . $pregunta["enunciado"] . '</p>';

                        echo '<a href="?controlador=cProblemas&metodo=mostrarModificarProblema&id=' . $pregunta["idProblema"] . '">Modificar</a>';
                        echo '<br>';
                    }
                } else {
                    echo '<p>' . $datos["problemas"] . '</p>';
                }
                ?>
            </div>
        </aside>

        <section id="ctn-crear-pregunta" class="contenedorPrincipal">
            <h2><?php echo $titulo; ?></h2>
            <hr>

            <form action="index.php?controlador=cProblemas&metodo=<?php echo $accion; ?>" method="POST">
                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                <input type="hidden" name="idProblema" value="<?php echo $idProblema; ?>">

                <label for="idRegion">Región</label>
                <select name="idRegion" id="idRegion" <?php echo $deshabilitado; ?>>
                    <?php
                    if (isset($datos["regiones"])) {
                        foreach ($datos["regiones"] as $region) {
                            $seleccionado = "";
                            if (isset($problema["idRegion"]) && $problema["idRegion"] == $region["idRegion"]) {
                                $seleccionado = "selected";
                            }
                            echo '<option value="' . $region["idRegion"] . '" ' . $seleccionado . '>' . $region["nombre"] . '</option>';
                        }
                    }
                    ?>
                </select>

                <br><br>
                <label for="enunciado">Enunciado</label><br>
                <input type="text" id="enunciado" name="enunciado" value="<?php echo $enunciado; ?>" <?php echo $deshabilitado; ?>>

                <h3>Respuestas</h3>

                <?php
                // Al editar, recuperamos el texto y el identificador de cada opción.
                foreach ($opciones as $opcion) {
                    $texto = "";
                    $idSolucion = "";

                    if (isset($soluciones[$opcion], $problema["idProblema"])) {
                        foreach ($soluciones[$opcion] as $solucion) {
                            if ($solucion["idProblema"] == $idProblema) {
                                $texto = $solucion["texto"];
                                $idSolucion = $solucion["idSolucion"];
                            }
                        }
                    }

                    echo '<label for="opc' . $opcion . '" class="letra">' . $opcion . '</label>';
                    echo '<input type="hidden" name="idSoluciones[' . $opcion . ']" value="' . $idSolucion . '">';
                    echo '<input type="text" id="opc' . $opcion . '" name="opciones[' . $opcion . ']" value="' . $texto . '" ' . $deshabilitado . '>';
                    echo '<br>';
                }
                ?>

                <div id="ctn-botones-preguntas">
                    <input type="submit" value="Guardar cambios" <?php echo $deshabilitado; ?>>
                    <a href="index.php?controlador=cProblemas&metodo=listar" id="cancelar">Cancelar</a>
                    <a href="?controlador=cProblemas&metodo=mostrarEliminarProblema&id=<?php echo $idProblema; ?>" id="eliminar" <?php echo $estiloEliminar; ?>>Eliminar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
