<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Modificar Usuario</title>
</head>

<body>
    <header>
        <h1>MODIFICAR USUARIO</h1>
        <a href="index.php?controlador=cUsuario&metodo=listar" class="volver">Volver</a>
    </header>

    <main>
        <form action="index.php?controlador=cUsuario&metodo=modificar&id=<?php echo $datos["idUsuario"]; ?>" method="POST">
            <?php require __DIR__ . '/tokenAdmin.php'; ?>

            <label for="nombre">Nombre: </label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $datos["nombre_usuario"]; ?>" required><br><br>

            <label for="pw">Contraseña: </label>
            <input type="password" id="pw" name="contrasena"><br><br>

            <label for="rol">Rol: </label>
            <?php
            $administrador = "";
            $jugador = "";
            if ($datos["es_admin"] == 1) {
                $administrador = "selected";
            } elseif ($datos["es_admin"] == 0) {
                $jugador = "selected";
            }
            ?>
            <select name="rol" id="rol">
                <option value="1" <?php echo $administrador; ?>>Administrador</option>
                <option value="0" <?php echo $jugador; ?>>Usuario</option>
            </select>
            <br><br>

            <input type="submit" value="Modificar">
        </form>
    </main>
</body>
</html>
