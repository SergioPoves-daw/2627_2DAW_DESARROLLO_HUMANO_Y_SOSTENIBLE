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
    <title>Modificar región</title>
</head>

<body class="paginaModificarRegion">

    <h1>MODIFICAR REGIÓN</h1>

    <a href="index.php?controlador=cRegiones&metodo=listar" class="volver">
        Volver
    </a>

    <?php

    if ($datos == null)
    {
        echo '<p>Región no encontrada.</p>';
    }
    else
    {
        if (isset($datos["error"]))
        {
            echo '<p class="mensajeErrorRegion">' . $datos["error"] . '</p>';
        }


        echo '<form id="formModificarRegion" method="post" action="index.php?controlador=cRegiones&metodo=modificar">';


        require __DIR__ . "/tokenAdmin.php";


        echo '<input type="hidden" name="idRegion" value="' . $datos["idRegion"] . '">';


        // NOMBRE

        echo '<label for="nombre">Nombre:</label>';

        echo '<input type="text" id="nombre" name="nombre" maxlength="100" value="' . $datos["nombre"] . '" required>';


        // BIENESTAR

        echo '<label for="bienestar">Bienestar inicial:</label>';

        echo '<input type="number" id="bienestar" name="bienestar_inicial" min="0" max="100" step="0.01" value="' . $datos["bienestar_inicial"] . '" required>';


        // CONTEXTO

        echo '<label for="contexto">Contexto:</label>';

        echo '<textarea name="contexto" id="contexto" rows="5" required>' . $datos["contexto"] . '</textarea>';


        // BANDERAS ESTATICAS

        echo '<h2>Banderas de la región</h2>';

        echo '<section class="banderasEstaticas">';


        for ($i = 1; $i <= 3; $i++)
        {
            $campo = "bandera" . $i;

            if (!empty($datos[$campo]))
            {
                echo '<img src="../juego/' . $datos[$campo] . '" alt="Bandera">';
            }
        }


        echo '</section>';


        // BOTON GUARDAR

        echo '<input type="submit" name="guardar" value="Guardar cambios">';

        echo '</form>';
    }

    ?>

</body>
</html>