<?php $esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Opciones de usuario</title></head>
<body>
<h1>Opciones de usuario</h1>
<p><a href="index.php">Volver a administración</a></p>

<h2>Añadir usuario</h2>
<form method="post" action="?controlador=cUsuarios&amp;metodo=alta">
    <?php require __DIR__ . '/tokenAdmin.php'; ?>
    <label>Usuario <input name="nombre" maxlength="50" required></label>
    <label>Contraseña <input type="password" name="contrasena" required></label>
    <button>Añadir</button>
</form>
<?php foreach ($datos as $usuario): ?>
    <h2>Usuario <?= $esc($usuario['idUsuario']) ?> <?= $usuario['es_admin'] ? '(administrador)' : '' ?></h2>
    <form method="post" action="?controlador=cUsuarios&amp;metodo=modificar">
        <?php require __DIR__ . '/tokenAdmin.php'; ?>
        <input type="hidden" name="idUsuario" value="<?= $esc($usuario['idUsuario']) ?>">
        <label>Usuario <input name="nombre" value="<?= $esc($usuario['nombre_usuario']) ?>" maxlength="50" required></label>
        <label>Nueva contraseña <input type="password" name="contrasena"></label>
        <button>Guardar</button>
    </form>
    <?php if ((int) $usuario['idUsuario'] !== (int) $_SESSION['idAdmin']): ?>
        <form method="post" action="?controlador=cUsuarios&amp;metodo=borrar"
              onsubmit="return confirm('¿Eliminar este usuario y sus partidas?');">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <input type="hidden" name="idUsuario" value="<?= $esc($usuario['idUsuario']) ?>">
            <button>Eliminar usuario y sus partidas</button>
        </form>
    <?php endif; ?>
<?php endforeach; ?>
</body>
</html>
