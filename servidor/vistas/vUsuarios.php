<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Opciones de usuario</title>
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
            <?php
                foreach ($datos as $usuario) {
                    if ($usuario["es_admin"] == 0) $rol = "Usuario";
                    else if ($usuario["es_admin"] == 1) $rol = "Administrador";

                    echo '<tr>';
                        echo '<td>' . $usuario["nombre_usuario"] . '</td>';
                        echo '<td>' .  $rol . '</td>';
                        echo '<td>';
                            echo '<div class="acciones">';
                                echo '<a href="index.php?controlador=cUsuario&metodo=obtenerMod&id=' . $usuario["idUsuario"] . '">M</a>';
                                echo '<a href="index.php?controlador=cUsuario&metodo=obtenerDel&id=' . $usuario["idUsuario"] . '">E</a>';
                            echo '</div>';
                        echo '</td>';
                    echo '</tr>';
                }
            ?>
    </main>
</body>

</html>
