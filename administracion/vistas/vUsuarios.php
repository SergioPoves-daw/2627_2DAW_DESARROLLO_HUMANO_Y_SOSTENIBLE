<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de usuarios</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body>
    <main class="contenedorAdmin panelAdmin">
        <header class="cabeceraAdmin">
            <h1>Gestión de usuarios</h1>
            <a class="botonAdmin botonAdmin--secundario" href="index.php">Volver</a>
        </header>

        <div class="accionesAdmin herramientasAdmin">
            <a class="botonAdmin" href="vistas/vAltaUsuario.php">Añadir usuario</a>
        </div>

        <div class="tablaAdmin" role="region" aria-label="Listado de usuarios" tabindex="0">
            <table>
                <thead>
                    <tr><th scope="col">Nombre</th><th scope="col">Rol</th><th scope="col">Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $usuario) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario["nombre_usuario"], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo $usuario["es_admin"] == 1 ? "Administrador" : "Usuario"; ?></td>
                            <td>
                                <div class="accionesAdmin">
                                    <a class="botonAdmin botonAdmin--secundario"
                                        href="index.php?controlador=cUsuario&amp;metodo=obtenerMod&amp;id=<?php echo $usuario["idUsuario"]; ?>">Editar</a>
                                    <a class="botonAdmin botonAdmin--peligro"
                                        href="index.php?controlador=cUsuario&amp;metodo=obtenerDel&amp;id=<?php echo $usuario["idUsuario"]; ?>">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
