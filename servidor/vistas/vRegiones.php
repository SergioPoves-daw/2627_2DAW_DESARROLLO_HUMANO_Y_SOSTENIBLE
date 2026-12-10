<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Regiones</title>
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
