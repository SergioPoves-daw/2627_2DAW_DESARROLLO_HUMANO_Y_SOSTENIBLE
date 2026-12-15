<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/png" href="../juego/img/logo.png">
        <title>Iniciar sesión</title>
        <link rel="stylesheet" href="css/general.css">
        <link rel="stylesheet" href="css/formularios.css">
        <link rel="stylesheet" href="css/gestion.css">
        <link rel="stylesheet" href="css/soluciones.css">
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
        <a href="vistas/vRegistro.html" id="registro">Regístrate</a>
    </body>
</html>
