<?php

// Abrir la sesión para que cPartidas pueda leer el ID del usuario.
session_start();
$_SESSION['idUsuario'] = 1;

// Controlador y método que se usan si abres index.php sin parámetros.
$controlador = 'cRegiones';
$metodo = 'listarRegiones';

// Si la URL trae los dos parámetros, usamos los de la URL.
if (isset($_GET['controlador']) && isset($_GET['metodo'])) {
    $controlador = $_GET['controlador'];
    $metodo = $_GET['metodo'];
}

// Las respuestas se envían en JSON.
header('Content-Type: application/json; charset=utf-8');

// Comprobar si la pareja de controlador y método está permitida.
$rutaRegiones = $controlador === 'cRegiones'
    && $metodo === 'listarRegiones';

$rutaPartidas = $controlador === 'cPartidas'
    && $metodo === 'listarPartidas';

// Si la ruta no está permitida, devolver un error y parar.
if (!$rutaRegiones && !$rutaPartidas) {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada']);
    exit;
}

// Cargar el archivo y crear el objeto del controlador elegido.
require_once __DIR__ . '/controladores/' . $controlador . '.php';
$objeto = new $controlador();

// Ejecutar el método indicado en la URL.
$datos = $objeto->$metodo();

// Convertir los datos que devuelve el controlador a JSON.
echo json_encode($datos, JSON_UNESCAPED_UNICODE);