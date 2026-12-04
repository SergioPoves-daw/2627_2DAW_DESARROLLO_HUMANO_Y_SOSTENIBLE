<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Opciones de usuario</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>

<body>
    <h1>Opciones de usuario</h1>
    <p><a href="index.php">Volver a administración</a></p>

    <h2>Añadir usuario</h2>
    <form method="post" action="?controlador=cUsuarios&metodo=alta">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <label>Usuario <input name="nombre" maxlength="50" required></label>
        <label>Contraseña <input type="password" name="contrasena" required></label>
        <button>Añadir</button>
    </form>

    <?php foreach ($datos as $usuario) { ?>
        <h2>Usuario <?php echo $usuario['idUsuario']; ?> <?php echo $usuario['es_admin'] ? '(administrador)' : ''; ?></h2>
        <form method="post" action="?controlador=cUsuarios&metodo=modificar">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idUsuario" value="<?php echo $usuario['idUsuario']; ?>">
            <label>Usuario <input name="nombre" value="<?php echo htmlentities($usuario['nombre_usuario']); ?>" maxlength="50" required></label>
            <label>Nueva contraseña <input type="password" name="contrasena"></label>
            <button>Guardar</button>
        </form>

        <?php if ($usuario['idUsuario'] != $_SESSION['idAdmin']) { ?>
            <form method="post" action="?controlador=cUsuarios&metodo=borrar">
                <?php require __DIR__ . '/tokenAdmin.php'; ?>
                <input type="hidden" name="idUsuario" value="<?php echo $usuario['idUsuario']; ?>">
                <button>Eliminar usuario y sus partidas</button>
            </form>
        <?php } ?>
    <?php } ?>
</body>

</html>
