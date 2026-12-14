
<?php
    $opciones = ['A', 'B', 'C', 'D'];
    $soluciones = $datos["soluciones"];
    $problema = $datos["idProblema"];
    $editable = $datos["editable"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de preguntas</title>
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
                // Si contiene las regiones porque ha encontrado preguntas, las muestra, si no, muestra el mensaje de que no existe ninguna
                if (isset($datos["regiones"])) {
                    foreach ($datos["problemas"] as $pregunta) {
                        echo '<p>' . $pregunta["enunciado"] . '</p>';

                        // Si se hace click al botón, se manda al form el modificar con el ID
                        echo '<a href="?controlador=cProblemas&metodo=mostrarModificarProblema&id=' . $pregunta["idProblema"] . '">Modificar</a>';
                        echo '</br>';
                    }
                }

                else {
                    echo '<p>' . $datos["problemas"] . '</p>';
                }
                ?>
            </div>
        </aside>

        <section id="ctn-crear-pregunta" class="contenedorPrincipal">
            <h2>
                <?php 
                    // Si no hay problema, h2 = "Nueva pregunta", si hay problema, h2 = "Modificar pregunta"
                    echo $problema == null ? "Nueva pregunta" : "Modificar pregunta"; 
                ?>
            </h2>
            <hr>

            <?php
                // Si no existe un problema, action = alta. Si hay problema, action = modificar
                echo '<form action="index.php?controlador=cProblemas&metodo=' . ($problema == null ? "altaProblema" : "modificarProblema") . '" method="POST">';  
            ?>
            

                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                <input type="hidden" name="idProblema" value="<?php echo $problema["idProblema"] ?? ""; ?>">

                <label for="idRegion">Región</label>
                <select name="idRegion" id="idRegion" 
                    <?php 
                        // Si es editable, se queda vacío (se puede editar), si no, disabled
                        echo ($editable ? "" : "disabled") . '>'; 

                        foreach ($datos["regiones"] as $region) {
                            // Si hay problema y el id de región del problema coincide con una región existente, $seleccionado = "selected" (región elegida por defecto)
                            // Si no existe un problema, selected = "" (ninguna región elegida por defecto)
                            $seleccionado = ($problema != null && $problema["idRegion"] == $region["idRegion"]) ? "selected" : "";

                            echo '<option value="' . $region["idRegion"] . '" ' . $seleccionado . '>' . $region["nombre"] . '</option>';
                        }
                    ?>
                </select>

                <br><br>
                <label for="enunciado">Enunciado</label><br>
                <input type="text" id="enunciado" name="enunciado" value="<?php echo $problema["enunciado"] ?? ""; ?>" <?php echo $editable ? "" : "disabled"; ?>>

                <h3>Respuestas</h3>

                <?php
                    foreach ($opciones as $opcion) {
                        $texto = "";
                        $tieneSolucion = false;

                        $texto = "";
                        $idSolucion = "";

                        // Por cada solución (opción), si el idProblema perteneciente a una SOLUCIÓN coincide con un PROBLEMA existente, guarda el ID de la solución
                        foreach ($soluciones[$opcion] ?? [] as $solucion) {
                            if ($solucion["idProblema"] == ($problema["idProblema"] ?? null)) {
                                $texto = $solucion["texto"]; // Guarda el texto del problema existente
                                $idSolucion = $solucion["idSolucion"]; // Guarda el id de la solución si encuentra un problema vinculado
                            }
                        }

                        // Si no tiene solución y es un alta (no hay problema), lo habilita. Si es editable, lo invierte, y lo mismo si no es editable.
                        $deshabilitado = (!$tieneSolucion && $problema != null) || !$editable;

                        echo '<label for="opc' . $opcion . '" class="letra">' . $opcion . '</label>';

                        // Saber el id de las soluciones mostradas
                        echo '<input type="hidden" name="idSoluciones[' . $opcion . ']" value="' . ($idSolucion ?? '') . '">';
                        
                        // Asignar opción a la pregunta con sus respectivas soluciones
                        echo '<input type="text" id="opc' . $opcion . '" name="opciones[' . $opcion . ']" value="' . $texto . '" ' . ($editable ? "" : "disabled") . '>';
                        echo '<br>';
                    }
                ?>

                <div id="ctn-botones-preguntas">
                    <input type="submit" value="Guardar cambios" <?php echo $editable ? "" : "disabled"; ?>>
                    <a href="index.php?controlador=cProblemas&metodo=listar" id="cancelar">Cancelar</a>
                    <a href="?controlador=cProblemas&metodo=mostrarEliminarProblema&id=<?php echo $problema["idProblema"] ?? ""; ?>" id="eliminar" <?php echo $problema === null ? 'style="pointer-events:none; opacity:0.5;"' : ""; ?>>Eliminar</a>                </div>
                </div>    
            </form>
        </section>
    </main>
</body>
</html>
