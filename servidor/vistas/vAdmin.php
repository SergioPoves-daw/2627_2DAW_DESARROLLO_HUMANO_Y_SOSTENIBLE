<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Opciones de administrador</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>
<body>
<h1>Opciones de administrador</h1>
<?php if (isset($_SESSION['idAdmin'])) { ?>
    <ul>
        <li><a href="?controlador=cPartidas">Opciones de partida</a></li>
        <li><a href="?controlador=cRegiones">Opciones de región</a></li>
        <li><a href="?controlador=cUsuarios">Opciones de usuario</a></li>
        <li><a href="?controlador=cPreguntas">Opciones de preguntas</a></li>
        <li><a href="?controlador=cRanking">Opciones de ranking</a></li>
    </ul>
    <form method="post" action="?controlador=cAdmin&metodo=salir">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <button>Cerrar sesión</button>
    </form>
<?php } else { ?>
    <?php if (isset($datos)) { ?><p><?php echo $datos; ?></p><?php } ?>
    <form method="post" action="?controlador=cAdmin&metodo=entrar">
        <p>
            <label>
                Usuario
                <input name="nombre" autocomplete="username" required>
            </label>
        </p>
        <p>
            <label>
                Contraseña
                <input type="password" name="contrasena" autocomplete="current-password" required>
            </label>
        </p>
        <button>Iniciar sesión</button>
    </form>
<?php } ?>
</body>
</html>
