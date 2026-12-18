<?php

    // Permitimos la instalación únicamente desde el equipo local.
    if (!isset($_SERVER["REMOTE_ADDR"]) ||!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true))
    {
        exit("Instalación disponible únicamente en local.");
    }

    if (file_exists(__DIR__ . "/instalado.lock"))
    {
        exit("El juego ya está instalado.");
    }

    session_start();

    $_SESSION["tokenInstalacion"] = bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="instalacion.css">
    <title>Instalación de Impacto Global</title>
</head>

<body>

    <header>
        <h1>Instalación de Impacto Global</h1>
    </header>

    <main>

        <form action="instalar.php" method="POST">

            <input type="hidden" name="token" value="<?php echo $_SESSION["tokenInstalacion"]; ?>">

            <fieldset>

                <legend>Conexión a la base de datos</legend>

                <label for="servidor">Servidor</label>
                <input type="text" name="servidor" id="servidor" value="127.0.0.1" required>

                <label for="puerto">Puerto</label>
                <input type="number" name="puerto" id="puerto" value="3306" required>

                <label for="usuario">Usuario</label>
                <input type="text" name="usuario" id="usuario" required>

                <label for="contrasena">Contraseña</label>
                <input type="password" name="contrasena" id="contrasena">

            </fieldset>

            <fieldset>

                <legend>Creación del administrador</legend>

                <label for="admin">Nombre de usuario</label>
                <input type="text" name="admin" id="admin" maxlength="50" required>

                <label for="contrasenaAdmin">Contraseña</label>
                <input type="password" name="contrasenaAdmin" id="contrasenaAdmin" minlength="12" required>

                <label for="repetirContrasena">Repetir contraseña</label>
                <input type="password" name="repetirContrasena" id="repetirContrasena" required>

            </fieldset>

            <button type="submit" name="instalar">Instalar juego</button>

        </form>

    </main>

</body>

</html>