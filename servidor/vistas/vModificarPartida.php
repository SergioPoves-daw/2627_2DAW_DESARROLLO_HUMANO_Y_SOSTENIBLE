<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Formulario de partida</title>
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
    <h1>Modificar partida</h1>
    <p><a href="?controlador=cPartidas&metodo=listar">Volver a partidas</a></p>

    <?php if ($datos === null) { ?>
        <p>Partida no encontrada.</p>
    <?php } else { ?>
        <form method="post" action="?controlador=cPartidas&metodo=modificar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idPartida" value="<?php echo $datos["idPartida"]; ?>">
            <p>
                <label>
                    Fecha
                    <input name="fecha" value="<?php echo htmlentities($datos['fecha']); ?>">
                </label>
            </p>
            <p>
                <label>
                    Modo de inicio
                    <input name="modo_inicio" value="<?php echo htmlentities($datos['modo_inicio']); ?>">
                </label>
            </p>
            <p>Cada cuadro contiene todas las filas de esa tabla en JSON. Usa <code>[]</code> si quieres dejarla vacía.</p>

            <!-- Mostrar solo los campos editables. El servidor añade los IDs de partida y usuario. -->
            <?php foreach ($objeto->obtenerTablas() as $tabla => $campos) {
                $filas = [];
                foreach ($datos[$tabla] ?? [] as $fila) {
                    $filas[] = array_intersect_key($fila, array_flip($campos));
                }
                $json = json_encode($filas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                ?>
                <p><label><?php echo $tabla; ?><br>
                        Campos: <?php echo implode(', ', $campos); ?><br>
                        <textarea name="<?php echo $tabla; ?>" rows="6" cols="65"><?php echo htmlentities($json); ?></textarea>
                    </label></p>
            <?php } ?>
            <button type="submit" name="guardar">Guardar</button>
        </form>
    <?php } ?>
</body>

</html>
