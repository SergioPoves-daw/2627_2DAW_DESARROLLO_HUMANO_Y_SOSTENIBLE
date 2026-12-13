<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <title>Eliminar Pregunta</title>
    </head>
    <body>
        <h1>ELIMINAR PREGUNTA</h1>
        <div class="mensajeConfirmacion">
            <p>Estás seguro de que quieres eliminar la pregunta <br/>"<?php echo $datos["enunciado"] ?>"</p>
            <a href="index.php?controlador=cProblemas&metodo=eliminarProblema&id=<?php echo $datos["idProblema"]?>">Si</a>
            <a href="index.php?controlador=cProblemas&metodo=listar">No</a>
        </div>
    </body>
</html>