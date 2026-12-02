<?php

// Cargar la configuración del servidor y las rutas de la API.
$config = require __DIR__ . '/configDB.php';
$api = $config['api'];

// Abrir la sesión para que cPartidas pueda leer el ID del usuario.
session_start();
$_SESSION['idUsuario'] = 1; // Usuario provisional para las pruebas.

// Controlador y método que se usan si abres index.php sin parámetros.
// Los valores por defecto se definen en configDB.php.
$controlador = $api['controladorPorDefecto'];
$metodo = $api['metodoPorDefecto'];

// Si la URL trae los dos parámetros, usamos los de la URL.
if (isset($_GET['controlador']) && isset($_GET['metodo'])) {
    $controlador = $_GET['controlador'];
    $metodo = $_GET['metodo'];
}

// Las respuestas se envían en JSON.
header('Content-Type: application/json; charset=utf-8');

// Comprobar si la pareja de controlador y método está permitida.
$rutaValida = is_string($controlador)
    && is_string($metodo)
    && isset($api['rutas'][$controlador])
    && in_array($metodo, $api['rutas'][$controlador], true);

// Si la ruta no está permitida, devolver un error y parar.
if (!$rutaValida) {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada']);
    exit;
}

// Cargar el archivo y crear el objeto del controlador elegido.
require_once $config['carpetas']['controladores'] . $controlador . '.php';
$objeto = new $controlador();

// Ejecutar el método indicado en la URL o el método por defecto.
$datos = $objeto->$metodo();

// Convertir los datos que devuelve el controlador a JSON.
echo json_encode($datos, JSON_UNESCAPED_UNICODE);