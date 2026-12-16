<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="../juego/img/logo.png">
    <title>Opciones de administrador</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/gestion.css">
</head>

<body class="paginaAdmin">
    <main class="contenedorAdmin contenedorAdmin--portada">
        <img class="marcaAdmin" src="../juego/img/titulo.png" alt="Impacto Global" width="1200" height="192">

        <section class="panelAdmin" aria-labelledby="tituloAdmin">
            <header class="cabeceraAdmin cabeceraAdmin--centrada">
                <h1 id="tituloAdmin">Opciones de administrador</h1>
            </header>

            <nav aria-label="Áreas de administración">
                <ul class="menuAdmin">
                    <li><a href="?controlador=cPartidas">
                        <strong>Partidas</strong>
                        <span>Consultar y editar partidas guardadas</span>
                    </a></li>
                    <li><a href="?controlador=cRegiones">
                        <strong>Regiones</strong>
                        <span>Editar el contexto y el bienestar inicial</span>
                    </a></li>
                    <li><a href="?controlador=cRanking">
                        <strong>Ranking</strong>
                        <span>Revisar la clasificación global</span>
                    </a></li>
                    <li><a href="?controlador=cUsuario&amp;metodo=listar">
                        <strong>Usuarios</strong>
                        <span>Gestionar cuentas y roles</span>
                    </a></li>
                    <li><a href="?controlador=cProblemas&amp;metodo=listar">
                        <strong>Preguntas</strong>
                        <span>Crear y editar preguntas y respuestas</span>
                    </a></li>
                    <li><a href="?controlador=cSoluciones&amp;metodo=listar">
                        <strong>Soluciones</strong>
                        <span>Editar las soluciones y su puntuación</span>
                    </a></li>
                </ul>
            </nav>

            <footer class="accionesAdmin pieAdmin">
                <div class="accionesAdmin">
                    <form method="get" action="index.php" id="jugar">
                        <input type="hidden" name="controlador" value="cPartidas">
                        <input type="hidden" name="metodo" value="jugar">
                        <button class="botonAdmin" type="submit">Jugar</button>
                    </form>
                    <a href="../juego/index.php" class="botonAdmin botonAdmin--secundario">Volver al juego</a>
                </div>

                <form method="post" action="index.php?controlador=cAdmin&amp;metodo=salir" id="formCerrarSesion">
                    <?php require __DIR__ . '/tokenAdmin.php'; ?>
                    <button class="botonAdmin botonAdmin--peligro" type="submit">Cerrar sesión</button>
                </form>
            </footer>
        </section>
    </main>
</body>

</html>
