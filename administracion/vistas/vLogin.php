<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Acceso de administración</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Acceso de administración</h1>
        </header>

<<<<<<< HEAD
        <input type="submit" value="Entrar">
    </form>
    <a href="../index.php?controlador=cUsuario&metodo=iniciarSesion" class="volver">Volver</a>
=======
        <?php if (!empty($datos)) { ?>
            <p class="avisoAdmin avisoAdmin--error" role="alert"><?php echo htmlspecialchars($datos, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>

        <form class="formularioAdmin" method="post" action="?controlador=cAdmin&amp;metodo=entrar">
            <div class="campoAdmin">
                <label for="nombre">Nombre</label>
                <input id="nombre" type="text" name="nombre" autocomplete="username" required>
            </div>
            <div class="campoAdmin">
                <label for="contrasena">Contraseña</label>
                <input id="contrasena" type="password" name="contrasena" autocomplete="current-password" required>
            </div>
            <div class="accionesAdmin">
                <button type="submit" class="botonAdmin">Entrar</button>
                <a href="vistas/vRegistro.html" class="botonAdmin botonAdmin--secundario">Registrarse</a>
            </div>
        </form>
    </main>
>>>>>>> origin/devAbraham
</body>

</html>
