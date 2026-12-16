<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar usuario</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Modificar usuario</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php?controlador=cUsuario&amp;metodo=listar">Volver a usuarios</a>
        </header>

        <form class="formularioAdmin" action="index.php?controlador=cUsuario&amp;metodo=modificar&amp;id=<?php echo $datos["idUsuario"]; ?>" method="post">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <div class="campoAdmin">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                    value="<?php echo htmlspecialchars($datos["nombre_usuario"], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="campoAdmin">
                <label for="pw">Contraseña</label>
                <input type="password" id="pw" name="contrasena" autocomplete="new-password">
            </div>
            <div class="campoAdmin">
                <label for="rol">Rol</label>
                <select name="rol" id="rol">
                    <option value="1" <?php if ($datos["es_admin"] == 1) echo 'selected'; ?>>Administrador</option>
                    <option value="0" <?php if ($datos["es_admin"] == 0) echo 'selected'; ?>>Usuario</option>
                </select>
            </div>
            <div class="accionesAdmin">
                <input class="botonAdmin" type="submit" value="Modificar">
            </div>
        </form>
    </main>
</body>

</html>
