<?php
$regiones = array_column($datos["regiones"], "nombre", "idRegion");
$opciones = ['A', 'B', 'C', 'D'];
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Opciones de preguntas</title>
        <link rel="stylesheet" href="vistas/style.css">
    </head>
    <body>
        <header>
            <h1>GESTIÓN DE PREGUNTAS</h1>
        </header>
        <main>
            <p class="volver"><a href="index.php">Volver a administración</a></p>

            <aside id="ctn-preguntas" class="contenedorPrincipal">
                <h2>Preguntas <a href="">+ Nueva</a></h2>
                <hr>

                <div id="ctn-lista-preguntas">
                    <p>Sequía en los embalses</p>
                    <p>Incendios forestales</p>
                    <p>Movilidad urbana</p>
                </div>
            </aside>

            <section id="ctn-crear-pregunta" class="contenedorPrincipal">
                <h2>Editar pregunta</h2>
                <hr>

                <!-- form action= index.php?...-->
                <form action="?controlador=cPreguntas&metodo=alta" action="POST">
                    <?php require __DIR__ . '/tokenAdmin.php'; ?>
                        <label>Región</label>
                        <select name="idRegion">
                        <?php foreach ($regiones as $id => $nombre) { ?>
                            <option value="<?php echo $id; ?>"><?php echo htmlentities($nombre); ?></option>
                        <?php } ?>
                    </select>

                    <br/><br/>
                    <label for="enunciado">Enunciado</label><br/>
                    <input id="enunciado" name="enunciado"/>
                    
                    <h3>Respuestas</h3>
                    <?php foreach ($opciones as $opcion) { ?>
                        <p><label for="respuesta>Respuesta <?php echo $opcion; ?> <textarea name="respuesta[<?php echo $opcion; ?>]" required></textarea></label></p>
                    <?php } ?>
                    <label for="respuestaA" class="letra">A</label>
                    <input type="text" id="respuestaA" name="opcA"><br/>

                    <label for="respuestaB" class="letra">B</label>
                    <input type="text" id="respuestaB" name="opcB"><br/>

                    <label for="respuestaC" class="letra">C</label>
                    <input type="text" id="respuestaC" name="opcC"><br/>

                    <label for="respuestaD" class="letra">D</label>
                    <input type="text" id="respuestaD" name="opcD"><br/>
                    
                    <div id="ctn-botones-preguntas">
                        <input type="submit" value="Guardar cambios">
                        <button id="cancelar" type="button">Cancelar</button>
                        <a href="" id="eliminar">Eliminar</a>
                    </div>
                </form>
            </section>
        </main>

    <p>
        <label>
            Enunciado
            <textarea name="enunciado" required></textarea>
        </label>
    </p>
    
    <button>Añadir pregunta</button>
</form>

<?php foreach ($datos["preguntas"] as $pregunta) { ?>
    <?php $respuestas = array_column($pregunta['respuestas'], 'texto', 'opcion'); ?>
    <h2>Pregunta <?php echo $pregunta['idProblema']; ?> · <?php echo htmlentities($regiones[$pregunta['idRegion']]); ?></h2>
    <form method="post" action="?controlador=cPreguntas&metodo=modificar">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="hidden" name="idProblema" value="<?php echo $pregunta['idProblema']; ?>">
        <p>
            <label>
                Enunciado
                <textarea name="enunciado" required><?php echo htmlentities($pregunta['enunciado']); ?></textarea>
            </label>
        </p>
        <?php foreach ($opciones as $opcion) { ?>
            <p><label>Respuesta <?php echo $opcion; ?> <textarea name="respuesta[<?php echo $opcion; ?>]" required><?php echo htmlentities($respuestas[$opcion] ?? ''); ?></textarea></label></p>
        <?php } ?>
        <button>Guardar</button>
    </form>

    <form method="post" action="?controlador=cPreguntas&metodo=borrar">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="hidden" name="idProblema" value="<?php echo $pregunta['idProblema']; ?>">
        <button>Eliminar pregunta, respuestas y sus referencias</button>
    </form>
<?php } ?>
</body>
</html>
