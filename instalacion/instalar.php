<?php

    session_start();

    // Comprobar el acceso al instalador

    if (PHP_SAPI != "cli-server" || !in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"]))
    {
        exit("Instalación disponible únicamente en local.");
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST")
    {
        exit("Acceso incorrecto.");
    }

    if (!isset($_SESSION["tokenInstalacion"], $_POST["token"]))
    {
        exit("Acceso incorrecto.");
    }

    if (!hash_equals($_SESSION["tokenInstalacion"], $_POST["token"]))
    {
        exit("Token incorrecto.");
    }

    // Comprobar si el juego está instalado

    if (file_exists(__DIR__ . "/instalado.lock"))
    {
        exit("El juego ya está instalado.");
    }

    $rutaConfig = __DIR__ . "/../administracion/config/configDB.php";
    $rutaEjemplo = __DIR__ . "/../administracion/config/configDB.example.php";

    if (file_exists($rutaConfig))
    {
        exit("Ya existe una configuración de la base de datos.");
    }

    if (!file_exists($rutaEjemplo))
    {
        exit("No se encuentra configDB.example.php.");
    }

    // Recoger los datos del formulario

    $servidor = trim($_POST["servidor"]);
    $puerto = (int) $_POST["puerto"];
    $bbdd = "impacto_global";
    $usuario = trim($_POST["usuario"]);
    $contrasena = $_POST["contrasena"];

    $admin = trim($_POST["admin"]);
    $contrasenaAdmin = $_POST["contrasenaAdmin"];
    $repetirContrasena = $_POST["repetirContrasena"];

    // Validar los datos

    if (empty($servidor) || empty($bbdd) || empty($usuario) || empty($admin))
    {
        exit("Debes rellenar todos los campos obligatorios.");
    }

    if ($puerto < 1 || $puerto > 65535)
    {
        exit("El puerto es incorrecto.");
    }

    if ($contrasenaAdmin !== $repetirContrasena)
    {
        exit("Las contraseñas no coinciden.");
    }

    if (strlen($contrasenaAdmin) < 12)
    {
        exit("La contraseña debe tener al menos 12 caracteres.");
    }

    // Comprobar los archivos SQL

    if (!is_readable(__DIR__ . "/estructura.sql") || !is_readable(__DIR__ . "/datos.sql"))
    {
        exit("No se encuentran los archivos SQL.");
    }

    if (!is_writable(dirname($rutaConfig)) || !is_writable(__DIR__))
    {
        exit("No hay permisos de escritura.");
    }

    // Conectar al servidor MySQL

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try
    {
        $conexion = new mysqli($servidor, $usuario, $contrasena, "", $puerto);
        $conexion->set_charset("utf8mb4");
    }
    catch (mysqli_sql_exception $error)
    {
        exit("Error al conectar con el servidor.");
    }

    // Crear la base de datos

    try
    {
        $sql = "CREATE DATABASE IF NOT EXISTS impacto_global
                CHARACTER SET utf8mb4
                COLLATE utf8mb4_unicode_ci";

        $conexion->query($sql);

        $conexion->select_db($bbdd);
    }
    catch (mysqli_sql_exception $error)
    {
        exit("Error al crear o seleccionar la base de datos.");
    }

    // Comprobar si existen tablas

    $sql = "SHOW TABLES";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0)
    {
        exit("La base de datos ya contiene tablas.");
    }
    // Comprobar que la base de datos esté vacía

    $sql = "SHOW TABLES";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0)
    {
        exit("La base de datos debe estar vacía.");
    }

    // Función para ejecutar los archivos SQL

    function ejecutarSQL($conexion, $archivo)
    {
        $sql = file_get_contents($archivo);

        if ($sql === false || trim($sql) == "")
        {
            throw new Exception("Archivo SQL vacío o incorrecto.");
        }

        $conexion->multi_query($sql);

        do
        {
            $resultado = $conexion->store_result();

            if ($resultado)
            {
                $resultado->free();
            }

            if (!$conexion->more_results())
            {
                break;
            }

            $conexion->next_result();

        } while (true);
    }

    // Crear las tablas

    try
    {
        ejecutarSQL($conexion, __DIR__ . "/estructura.sql");
    }
    catch (Throwable $error)
    {
        error_log($error->getMessage());
        exit("Error al crear las tablas.");
    }

    // Insertar los datos iniciales

    try
    {
        $conexion->begin_transaction();

        ejecutarSQL($conexion, __DIR__ . "/datos.sql");

        // Crear el administrador

        $hash = password_hash($contrasenaAdmin, PASSWORD_DEFAULT);

        $sql = "INSERT INTO USUARIOS (nombre_usuario, contrasena_hash, es_admin)
                VALUES (?, ?, 1)";

        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("ss", $admin, $hash);
        $consulta->execute();

        $conexion->commit();
    }
    catch (Throwable $error)
    {
        $conexion->rollback();

        error_log($error->getMessage());
        exit("Error al insertar los datos iniciales o crear el administrador.");
    }

    // Generar el archivo de configuración

    $contenido = "<?php\n\n";

    $contenido .= '$config = require __DIR__ . "/configDB.example.php";' . "\n\n";

    $contenido .= '$config["bd"]["host"] = ' . var_export($servidor, true) . ";\n";
    $contenido .= '$config["bd"]["usuario"] = ' . var_export($usuario, true) . ";\n";
    $contenido .= '$config["bd"]["contrasena"] = ' . var_export($contrasena, true) . ";\n";
    $contenido .= '$config["bd"]["nombre"] = ' . var_export($bbdd, true) . ";\n";
    $contenido .= '$config["bd"]["puerto"] = ' . var_export($puerto, true) . ";\n";

    $contenido .= "\n";
    $contenido .= 'return $config;';

    $archivo = fopen($rutaConfig, "x");

    if ($archivo === false)
    {
        exit("Error al crear configDB.php.");
    }

    $resultado = fwrite($archivo, $contenido);

    fclose($archivo);

    if ($resultado !== strlen($contenido))
    {
        exit("Error al escribir la configuración.");
    }

    // Bloquear futuras instalaciones

    $resultado = file_put_contents(__DIR__ . "/instalado.lock", "Instalado");

    if ($resultado === false)
    {
        exit("Error al bloquear la instalación.");
    }

    unset($_SESSION["tokenInstalacion"]);

    $conexion->close();

    // Redirigir al inicio de sesión

    header("Location: ../administracion/index.php?controlador=cUsuario&metodo=iniciarSesion");
    exit;

?>