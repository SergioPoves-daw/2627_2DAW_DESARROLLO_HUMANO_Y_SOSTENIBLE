<?php
require_once __DIR__ . "/../config/sesion.php";
iniciarSesionImpactoGlobal();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/general.css">
        <link rel="stylesheet" href="../css/formularios.css">
        <link rel="stylesheet" href="../css/gestion.css">
        <link rel="stylesheet" href="../css/soluciones.css">
        <link rel="icon" type="image/png" href="../../juego/img/logo.png">
        <title>Alta Usuario</title>
    </head>
    <body>
        <header>
            <h1>AÑADIR USUARIO</h1>
            <a href="../index.php?controlador=cUsuario&metodo=listar" class="volver">Volver</a>
        </header>
        
        <main>
            <form action="../index.php?controlador=cUsuario&metodo=alta" method="POST">
                <?php require __DIR__ . '/tokenAdmin.php'; // Para poder ejecutar la función si es admin ?>

                <label for="nombre">Nombre: </label>
                <input type="text" id="nombre" name="nombre" maxlength="50" required/><br/><br/>

                <label for="pw">Contraseña: </label>
                <input type="password" id="pw" name="contrasena" required/><br/><br/>

                <label for="rol">Rol: </label>
                <select name="rol" id="rol">
                    <option value="1">Administrador</option>
                    <option value="0">Usuario</option>
                </select>
                <br/><br/>

                <input type="submit" value="Añadir"/>
            </form>
        </main>
    </body>
</html>