<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <link rel="icon" type="image/png" href="../juego/img/logo.png">

    <title>Iniciar sesión - Impacto Global</title>
    <link rel="stylesheet" href="../juego/css/general.css">
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/login-jugador.css">
    <link rel="stylesheet" href="../juego/css/orientacion-juego.css">
</head>

<body class="paginaLoginJugador">
    <section class="aviso-orientacion" aria-labelledby="titulo-orientacion">
        <div class="aviso-orientacion__contenido">
            <span class="aviso-orientacion__dispositivo" aria-hidden="true"></span>
            <h1 id="titulo-orientacion">Gira el dispositivo para jugar</h1>
            <p>Pon el móvil o la tableta en horizontal. Si la pantalla no gira, revisa el bloqueo de rotación.</p>
        </div>
    </section>

    <header>
        <div id="titulo">
            <img src="../juego/img/titulo.png" alt="Impacto Global">
        </div>
    </header>

    <main id="ctnLoginJugador" class="panelAdmin">
        <h1>INICIAR SESIÓN</h1>

        <?php if (!empty($datos)) { ?>
            <p class="mensajeError" role="alert">Usuario o contraseña incorrectos.</p>
        <?php } ?>

        <form id="formLoginJugador" class="formularioAdmin" method="post" action="index.php?controlador=cUsuario&metodo=iniciarSesion">

            <label for="nombre">Nombre de usuario:</label>

            <input type="text" name="nombre" id="nombre" maxlength="50" autocomplete="username" required>

            <label for="contrasena">Contraseña:</label>

            <input type="password" name="contrasena" id="contrasena" autocomplete="current-password" required>

<<<<<<< HEAD
            <input type="submit" name="entrar" value="Iniciar sesión">
              <input type="submit" name="entrar" value="Iniciar sesión">
=======
            <input class="botonAdmin" type="submit" name="entrar" value="Iniciar sesión">
>>>>>>> origin/devAbraham
        </form>

        <p>¿No tienes cuenta?</p>
        <a href="vistas/vRegistro.html" id="registro">Regístrate</a>
    </main>
</body>

</html>
