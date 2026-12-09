<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de administrador</title>
</head>
<body>
<h1>Opciones de administrador</h1>
    <ul>
        <li><a href="?controlador=cPartidas">Opciones de partida</a></li>
        <li><a href="?controlador=cRegiones">Opciones de región</a></li>
        <li><a href="?controlador=cRanking">Opciones de ranking</a></li>
    </ul>
    <form method="get" action="index.php">
        <input type="hidden" name="controlador" value="cPartidas">
        <input type="hidden" name="metodo" value="jugar">
        <button>Jugar</button>
    </form>
    <form method="post" action="?controlador=cAdmin&metodo=salir">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <button>Cerrar sesión</button>
    </form>
</body>
</html>
