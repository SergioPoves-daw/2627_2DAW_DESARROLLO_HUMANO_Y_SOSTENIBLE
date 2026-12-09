<!doctype html>
<html lang="es">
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
</html>
