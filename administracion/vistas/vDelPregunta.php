<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/general.css">
        <link rel="stylesheet" href="css/formularios.css">
        <link rel="stylesheet" href="css/gestion.css">
        <link rel="stylesheet" href="css/soluciones.css">
        <link rel="icon" type="image/png" href="../juego/img/logo.png">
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