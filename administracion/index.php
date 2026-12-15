<?php

$config = require __DIR__ . "/config/configDB.php";
$api = $config["api"];
require_once __DIR__ . "/config/sesion.php";
iniciarSesionImpactoGlobal();

// Si no se indica una ruta, abrimos la pantalla inicial del panel.
$controlador = $api["controladorPorDefecto"];
if (isset($_GET["controlador"])) {
    $controlador = $_GET["controlador"];
}

$metodo = $api["metodoPorDefecto"];
if (isset($_GET["metodo"])) {
    $metodo = $_GET["metodo"];
}

$esPost = $_SERVER["REQUEST_METHOD"] == "POST";

// Admitir también los enlaces anteriores del panel.
if ($metodo == "listado") {
    $metodo = "listar";
}
if ($metodo == "formulario") {
    $metodo = "modificar";
}

// Solo permitimos las acciones incluidas en la lista de cada método HTTP.
$rutas = $api["rutas"];
if ($esPost) {
    $rutas = $api["rutasPost"];
}

$valido = false;
if (is_string($controlador) && isset($rutas[$controlador])) {
    if (in_array($metodo, $rutas[$controlador], true)) {
        $valido = true;
    }
}

if ($valido == false) {
    http_response_code(404);
    exit("Ruta no encontrada.");
}

try {
    $esApi = in_array($metodo, ["listarRegiones", "verRegion", "listarPartidas", "verPartida"], true);

    require_once __DIR__ . "/permisosAdmin.php";
    comprobarAcceso($controlador, $metodo, $esPost, $esApi);

    // El controlador devuelve los datos y elige qué vista mostrar.
    require_once $config["carpetas"]["controladores"] . $controlador . ".php";
    $objeto = new $controlador();
    $datos = $objeto->$metodo();

    if ($esApi) {
        header("Content-Type: application/json");
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    } else {
        require __DIR__ . "/vistas/" . $objeto->vista;
    }
} catch (Throwable $error) {
    echo $error->getMessage();
    http_response_code(500);
    echo "<p>No se pudo completar la operación. Revisa el registro de errores de PHP.</p>";
}
