<?php
$regiones = array_column($datos["regiones"], "nombre", "idRegion");
$opciones = ['A', 'B', 'C', 'D'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de preguntas</title>
</head>
<body>
<h1>Opciones de preguntas</h1>
<p><a href="index.php">Volver a administración</a></p>

<h2>Añadir pregunta</h2>
<form method="post" action="?controlador=cPreguntas&metodo=alta">
    <?php require __DIR__ . '/tokenAdmin.php'; ?>
    <p><label>Región <select name="idRegion">
        <?php foreach ($regiones as $id => $nombre) { ?>
            <option value="<?php echo $id; ?>"><?php echo htmlentities($nombre); ?></option>
        <?php } ?>
    </select></label></p>
    <p>
        <label>
            Enunciado
            <textarea name="enunciado" required></textarea>
        </label>
    </p>
    <?php foreach ($opciones as $opcion) { ?>
        <p><label>Respuesta <?php echo $opcion; ?> <textarea name="respuesta[<?php echo $opcion; ?>]" required></textarea></label></p>
    <?php } ?>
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
