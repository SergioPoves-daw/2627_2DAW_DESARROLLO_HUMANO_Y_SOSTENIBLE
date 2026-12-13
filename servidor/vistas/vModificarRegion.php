<!doctype html>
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
    <title>Modificación de Región</title>
</head>

<body>
    <h1>MODIFICAR REGIÓN</h1>
    <p><a href="?controlador=cRegiones&metodo=listar" class="volver">Volver</a></p>

    <?php if ($datos === null) { ?>
        <p>Región no encontrada.</p>
    <?php } else { ?>
        <form method="post" action="?controlador=cRegiones&metodo=modificar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idRegion" value="<?php echo $datos["idRegion"]; ?>">
            
            <label for="nombre">Nombre: </label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $datos["nombre"] ?>"/><br/><br>
            
            <label for="bienestar">Bienestar: </label>
            <input type="number" min="0" max="100" id="bienestar" name="bienestar" value="<?php echo $datos["bienestar_inicial"] ?>"/><br/><br/>

            <label for="contexto">Contexto: </label><br/>
            <textarea id="contexto" name="contexto" rows="3" cols="50" value="<?php echo $datos["contexto"] ?>"></textarea><br/><br/>

            <label for="imagen">Imagen: </label><br/>
            <img src="<?php echo $datos["imagen"]?>" alt="imagen de la región">

            <input type="submit" value="Modificar"/>
        </form>
    <?php } ?>
</body>

</html>
