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
    <title>Gestión de regiones</title>
</head>
<body class="paginaRegiones">
    <header>
        <h1>GESTIÓN DE REGIONES</h1>
        <a href="index.php" class="volver">Volver</a>
    </header>
    <main id="ctn-regiones">
        <?php foreach ($datos as $region) { ?>
            <div class="tarjeta-region">
                <h2>
                    <?php echo $region["nombre"]; ?>
                </h2>
                <p>
                    Bienestar inicial:<?php echo $region["bienestar_inicial"]; ?>%
                </p>
                <p>
                    <?php
                    if (isset($region["contexto"])) 
                    {

                        echo $region["contexto"];
                    }
                    ?>
                </p>
                <section class="banderasListado">
                    <?php
                    for ($i = 1; $i <= 3; $i++) 
                    {
                        $campo = "bandera" . $i;
                        if (!empty($region[$campo])) 
                        {
                            echo '<img src="../juego/'. $region[$campo]. '" alt="Bandera ' . $i . '">';
                        }
                    }
                    ?>
                </section>
                <a class="botonEditarRegion" href="index.php?controlador=cRegiones&metodo=modificar&idRegion=<?php echo (int) $region["idRegion"]; ?>">
                    Editar región
                </a>
            </div>
        <?php } ?>
    </main>
</body>
</html>