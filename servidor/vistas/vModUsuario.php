<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <title>Modificar Usuario</title>
    </head>
    <body>
        <header>
            <h1>MODIFICAR USUARIO</h1>
            <a href="index.php?controlador=cUsuario&metodo=listar" class="volver">Volver</a>
        </header>
        
        <main>
            <form action="index.php?controlador=cUsuario&metodo=modificar&id=<?php echo $datos["idUsuario"] ?>" method="POST">
                <?php require __DIR__ . '/tokenAdmin.php'; // Para poder ejecutar la función si es admin ?>

                <label for="nombre">Nombre: </label>
                <input type="text" id="nombre" name="nombre" value=" <?php echo $datos["nombre_usuario"] ?>" required/><br/><br/>

                <label for="pw">Contraseña: </label>
                <input type="password" id="pw" name="contrasena" value="<?php echo $datos["contrasena_hash"]?>" required/><br/><br/>

                <label for="rol">Rol: </label>
                <select name="rol" id="rol">
                    <option value="1" <?php if ($datos["es_admin"] == 1) echo 'selected'?>>Administrador</option>
                    <option value="0" <?php if ($datos["es_admin"] == 0) echo 'selected'?>>Usuario</option>
                </select>
                <br/><br/>

                <input type="submit" value="Modificar"/>
            </form>
        </main>
    </body>
</html>