<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Regiones</title>
    <link rel="stylesheet" href="vistas/style.css">
</head>

<body>
    <h1>Regiones</h1>
    <p><a href="index.php">Volver a administración</a></p>

    <!-- Mostrar todos los campos de la tabla REGIONES. -->
    <table border = 1>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Bienestar inicial</th>
                <th>Contexto</th>
                <th>Imagen</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($datos as $region) { ?>
                <tr>
                    <td><?php echo $region['idRegion']; ?></td>
                    <td><?php echo htmlentities($region['nombre']); ?></td>
                    <td><?php echo htmlentities($region['bienestar_inicial']); ?></td>
                    <td><?php echo htmlentities($region['contexto']); ?></td>
                    <td><?php echo htmlentities($region['imagen'] ?? ""); ?></td>
                    <td><a href="?controlador=cRegiones&metodo=modificar&idRegion=<?php echo $region['idRegion']; ?>">Editar</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>

</html>
