<?php $esc = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Regiones</title>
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
            <?php foreach ($datos as $region): ?>
                <tr>
                    <td><?= $esc($region['idRegion']) ?></td>
                    <td><?= $esc($region['nombre']) ?></td>
                    <td><?= $esc($region['bienestar_inicial']) ?></td>
                    <td><?= $esc($region['contexto']) ?></td>
                    <td><?= $esc($region['imagen']) ?></td>
                    <td><a href="?controlador=cRegiones&metodo=modificar&idRegion=<?= $esc($region['idRegion']) ?>">Editar</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>
