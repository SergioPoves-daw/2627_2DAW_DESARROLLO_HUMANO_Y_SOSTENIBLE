<?php
require_once __DIR__ . "/../config/sesion.php";
iniciarSesionImpactoGlobal();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../../juego/img/logo.png">
    <title>Añadir usuario</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/formularios.css">
</head>

<body>
    <main class="contenedorAdmin contenedorAdmin--estrecho panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Añadir usuario</h1>
            <a class="botonAdmin botonAdmin--secundario" href="../index.php?controlador=cUsuario&amp;metodo=listar">Volver a usuarios</a>
        </header>

        <form class="formularioAdmin" action="../index.php?controlador=cUsuario&amp;metodo=alta" method="post">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>
            <div class="campoAdmin">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" maxlength="50" required>
            </div>
            <div class="campoAdmin">
                <label for="pw">Contraseña</label>
                <input type="password" id="pw" name="contrasena" autocomplete="new-password" required>
            </div>
            <div class="campoAdmin">
                <label for="rol">Rol</label>
                <select name="rol" id="rol">
                    <option value="1">Administrador</option>
                    <option value="0">Usuario</option>
                </select>
            </div>
            <div class="accionesAdmin">
                <input class="botonAdmin" type="submit" value="Añadir">
            </div>
        </form>
    </main>
</body>

</html>
