<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar sesión</title>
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
