<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de administrador</title>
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
<h1>Opciones de administrador</h1>
    <ul>
        <li><a href="?controlador=cPartidas">Opciones de partida</a></li>
        <li><a href="?controlador=cRegiones">Opciones de región</a></li>
        <li><a href="?controlador=cRanking">Opciones de ranking</a></li>
        <li><a href="?controlador=cUsuario&metodo=listar">Opciones de usuario</a></li>
        <li><a href="?controlador=cProblemas&metodo=listar">Opciones de preguntas</a></li>
        <li><a href="?controlador=cSoluciones&metodo=listar">Opciones de soluciones</a></li>
    </ul>

    <form method="get" action="index.php" id="jugar">
        <input type="hidden" name="controlador" value="cPartidas">
        <input type="hidden" name="metodo" value="jugar">
        <input type="submit" value="Jugar">
    </form>

    <form method="post" action="index.php?controlador=cAdmin&metodo=salir" id="formCerrarSesion">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="submit" value="Cerrar sesión"/>
    </form>
</body>
</html>