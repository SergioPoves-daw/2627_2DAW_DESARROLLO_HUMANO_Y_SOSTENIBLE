<!doctype html>
<html lang="es">
<<<<<<< HEAD
<head>
    <meta charset="utf-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <p><strong>Usuario: admin<br>Contraseña: admin</strong></p>
    <?php if (isset($datos)) { ?>
        <p><?php echo htmlspecialchars($datos, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>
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
</body>
=======
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar sesión</title>
        <link rel="stylesheet" href="vistas/style.css">
    </head>
    <body>
        <h1>INICIAR SESIÓN</h1>
        <?php if (isset($datos)) { ?>
            <p><?php echo htmlspecialchars($datos, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <form method="post" action="?controlador=cAdmin&metodo=entrar">
            <p>
                <label for="nombre">Nombre</label><br/>
                <input type="text" name="nombre" size="30">
            </p>
            <p>
                <label for="contrasena">Contraseña</label><br/>
                <input type="password" name="contrasena" size="30">
            </p>
            
            <input type="submit" value="Entrar">
        </form>
    </body>
>>>>>>> equipo/devNicolas
</html>
