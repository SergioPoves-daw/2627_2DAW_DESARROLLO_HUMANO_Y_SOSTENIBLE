<?php
$esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
$regiones = array_column($datos["regiones"], "nombre", "idRegion");
$opciones = ['A', 'B', 'C', 'D'];
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Opciones de preguntas</title></head>
<body>
<h1>Opciones de preguntas</h1>
<p><a href="index.php">Volver a administración</a></p>

<h2>Añadir pregunta</h2>
<form method="post" action="?controlador=cPreguntas&amp;metodo=alta">
    <?php require __DIR__ . '/tokenAdmin.php'; ?>
    <p><label>Región <select name="idRegion">
        <?php foreach ($regiones as $id => $nombre): ?>
            <option value="<?= $esc($id) ?>"><?= $esc($nombre) ?></option>
        <?php endforeach; ?>
    </select></label></p>
    <p><label>Enunciado <textarea name="enunciado" required></textarea></label></p>
    <?php foreach ($opciones as $opcion): ?>
        <p><label>Respuesta <?= $opcion ?> <textarea name="respuesta[<?= $opcion ?>]" required></textarea></label></p>
    <?php endforeach; ?>
    <button>Añadir pregunta</button>
</form>

<?php foreach ($datos["preguntas"] as $pregunta): ?>
    <?php $respuestas = array_column($pregunta['respuestas'], 'texto', 'opcion'); ?>
    <h2>Pregunta <?= $esc($pregunta['idProblema']) ?> · <?= $esc($regiones[$pregunta['idRegion']]) ?></h2>
    <form method="post" action="?controlador=cPreguntas&amp;metodo=modificar">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="hidden" name="idProblema" value="<?= $esc($pregunta['idProblema']) ?>">
        <p><label>Enunciado <textarea name="enunciado" required><?= $esc($pregunta['enunciado']) ?></textarea></label></p>
        <?php foreach ($opciones as $opcion): ?>
            <p><label>Respuesta <?= $opcion ?> <textarea name="respuesta[<?= $opcion ?>]" required><?= $esc($respuestas[$opcion] ?? '') ?></textarea></label></p>
        <?php endforeach; ?>
        <button>Guardar</button>
    </form>
    <form method="post" action="?controlador=cPreguntas&amp;metodo=borrar"
          onsubmit="return confirm('¿Eliminar esta pregunta y quitarla de las partidas que la usan?');">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="hidden" name="idProblema" value="<?= $esc($pregunta['idProblema']) ?>">
        <button>Eliminar pregunta, respuestas y sus referencias</button>
    </form>
<?php endforeach; ?>
</body>
</html>
