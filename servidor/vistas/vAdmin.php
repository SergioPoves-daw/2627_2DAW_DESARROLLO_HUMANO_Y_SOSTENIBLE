<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de administrador</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>
<body>
<h1>Opciones de administrador</h1>
    <ul>
        <li><a href="?controlador=cPartidas">Opciones de partida</a></li>
        <li><a href="?controlador=cRegiones">Opciones de región</a></li>
        <li><a href="?controlador=cRanking">Opciones de ranking</a></li>
        <li><a href="?controlador=cUsuario&metodo=listar">Opciones de usuario</a></li>
        <li><a href="?controlador=cProblemas&metodo=listar">Opciones de preguntas</a></li>
    </ul>
<<<<<<< HEAD
    <form method="get" action="index.php">
        <input type="hidden" name="controlador" value="cPartidas">
        <input type="hidden" name="metodo" value="jugar">
        <button>Jugar</button>
    </form>
    <form method="post" action="?controlador=cAdmin&metodo=salir">
=======
    <form method="post" action="?controlador=cAdmin&metodo=salir" id="formCerrarSesion">
>>>>>>> equipo/devNicolas
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="submit" value="Cerrar sesión"/>
    </form>
</body>
</html>