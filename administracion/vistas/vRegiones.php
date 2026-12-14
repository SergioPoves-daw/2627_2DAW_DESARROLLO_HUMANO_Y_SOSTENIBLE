<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Regiones</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="stylesheet" href="css/regiones.css">
</head>

<body>
    <header>
            <h1>Regiones</h1>
            <a href="index.php" class="volver">Volver</a>
        </header>

    <!-- Mostrar todos los campos de la tabla REGIONES. -->
    <main id="ctn-regiones">
        <?php foreach ($datos as $region) {
            echo '<div class="tarjeta-region">';
                echo '<h2>' . $region['nombre'] . '</h2>';
                echo '<p>Bienestar inicial: ' . $region['bienestar_inicial'] . '</p>';
                echo '<p>' . $region['contexto'] . '</p>';
                echo '<div>';
                    echo '<img src="' . ($region['imagen'] ?? "") . '" alt="' . $region['nombre'] . '">';
                echo '</div>';
                echo '<p><a href="?controlador=cRegiones&metodo=modificar&idRegion=' . $region['idRegion'] . '">Editar</a></p>';
            echo '</div>';
        } ?>
    </main>
</body>

</html>
