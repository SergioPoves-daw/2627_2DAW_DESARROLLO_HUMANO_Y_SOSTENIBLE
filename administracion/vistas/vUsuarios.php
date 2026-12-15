<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Opciones de usuario</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
</head>

<body>
    <header>
        <h1>GESTIÓN DE USUARIOS</h1>
        <a href="index.php" class="volver">Volver</a>
    </header>

    <main>
        <a href="vistas/vAltaUsuario.php" class="alta">+ Añadir</a>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Acción</th>
            </tr>
            <?php foreach ($datos as $usuario) { ?>
                <?php
                $rol = "Usuario";
                if ($usuario["es_admin"] == 1) {
                    $rol = "Administrador";
                }
                ?>
                <tr>
                    <td><?php echo $usuario["nombre_usuario"]; ?></td>
                    <td><?php echo $rol; ?></td>
                    <td>
                        <div class="acciones">
                            <a href="index.php?controlador=cUsuario&metodo=obtenerMod&id=<?php echo $usuario["idUsuario"]; ?>">M</a>
                            <a href="index.php?controlador=cUsuario&metodo=obtenerDel&id=<?php echo $usuario["idUsuario"]; ?>">E</a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </main>
</body>

</html>
