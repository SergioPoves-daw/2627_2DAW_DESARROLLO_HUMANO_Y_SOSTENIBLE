<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/gestion.css">
    <link rel="stylesheet" href="css/soluciones.css">
    <link rel="stylesheet" href="css/regiones.css">

    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Gestión de regiones</title>
</head>

<body class="paginaRegiones">

    <header>
        <h1>GESTIÓN DE REGIONES</h1>
        <a href="index.php" class="volver">Volver</a>
    </header>

    <main id="ctn-regiones">

        <?php

        foreach ($datos as $region)
        {
            echo '<div class="tarjeta-region">';

            echo '<h2>' . $region["nombre"] . '</h2>';

            echo '<p>Bienestar inicial: ' . $region["bienestar_inicial"] . '%</p>';

            echo '<p>' . $region["contexto"] . '</p>';

            echo '<section class="banderasListado">';

            for ($i = 1; $i <= 3; $i++)
            {
                $campo = "bandera" . $i;

                if (!empty($region[$campo]))
                {
                    echo '<img src="../juego/' . $region[$campo] . '" alt="Bandera">';
                }
            }

            echo '</section>';

            echo '<a class="botonEditarRegion" href="index.php?controlador=cRegiones&metodo=modificar&idRegion=' . $region["idRegion"] . '">Editar región</a>';

            echo '</div>';
        }

        ?>

    </main>

</body>
</html>