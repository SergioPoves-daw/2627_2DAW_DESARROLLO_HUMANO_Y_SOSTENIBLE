<?php

require_once __DIR__ . '/conexionDB.php';

session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const PROBLEMAS_POR_REGION = 4;
const VERSION_JUEGO_MAPA = 2;

function enviar($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function enviarJuego(array $juego)
{
    unset($juego['efectos'], $juego['version']);
    enviar($juego);
}

function crearJuego()
{
    $bd = (new Conexion())->conectar();
    $regiones = [];
    $preguntas = [];
    $catalogo = [];
    $efectos = [];

    $filas = $bd->query(
        'SELECT idRegion, nombre, contexto, bienestar_inicial FROM REGIONES ORDER BY idRegion'
    );
    foreach ($filas as $fila) {
        $fila['bienestar_actual'] = (float) $fila['bienestar_inicial'];
        $fila['estado'] = 'desbloqueada';
        $fila['respondidos'] = 0;
        $regiones[$fila['idRegion']] = $fila;
    }

    $opciones = $bd->query(
        'SELECT p.idRegion, p.idProblema, p.enunciado, s.idSolucion, s.opcion, s.texto
         FROM PROBLEMAS p
         JOIN SOLUCIONES s ON s.idProblema = p.idProblema
         ORDER BY p.idProblema, s.opcion'
    );
    foreach ($opciones as $fila) {
        $region = $fila['idRegion'];
        $problema = $fila['idProblema'];
        $catalogo[$region][$problema]['idProblema'] = (int) $problema;
        $catalogo[$region][$problema]['enunciado'] = $fila['enunciado'];
        $catalogo[$region][$problema]['opciones'][] = [
            'idSolucion' => (int) $fila['idSolucion'],
            'opcion' => $fila['opcion'],
            'texto' => $fila['texto'],
        ];
    }

    foreach ($regiones as $idRegion => $region) {
        $problemas = array_values($catalogo[$idRegion] ?? []);
        if (count($problemas) < PROBLEMAS_POR_REGION) {
            enviar(['error' => $region['nombre'] . ' necesita al menos cuatro problemas con respuestas.'], 422);
        }

        shuffle($problemas);
        $preguntas[$idRegion] = array_slice($problemas, 0, PROBLEMAS_POR_REGION);
        foreach ($preguntas[$idRegion] as $problema) {
            foreach ($problema['opciones'] as $opcion) {
                $efectos[$opcion['idSolucion']] = [];
            }
        }
    }

    // Conservar los efectos del mismo catálogo del que salieron las preguntas.
    $consecuencias = $bd->query(
        'SELECT idSolucion, idRegion, puntos_min, puntos_max FROM SOLUCIONES_CONSECUENCIAS'
    );
    foreach ($consecuencias as $fila) {
        if (isset($efectos[$fila['idSolucion']], $regiones[$fila['idRegion']])) {
            $efectos[$fila['idSolucion']][] = $fila;
        }
    }

    return [
        'version' => VERSION_JUEGO_MAPA,
        'token' => bin2hex(random_bytes(32)),
        'regiones' => $regiones,
        'preguntas' => $preguntas,
        'decisiones' => [],
        'efectos' => $efectos,
    ];
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'];
    $juego = $_SESSION['juegoMapa'] ?? null;

    if ($metodo === 'GET') {
        if (($juego['version'] ?? null) !== VERSION_JUEGO_MAPA) {
            $juego = $_SESSION['juegoMapa'] = crearJuego();
        }
        enviarJuego($juego);
    }

    if ($metodo !== 'POST') {
        header('Allow: GET, POST');
        enviar(['error' => 'Método no permitido.'], 405);
    }

    // La cabecera personalizada distingue el inicio del juego de un envío de formulario externo.
    if (($_SERVER['HTTP_X_JUEGO_ACCION'] ?? '') === 'nueva') {
        $juego = $_SESSION['juegoMapa'] = crearJuego();
        enviarJuego($juego);
    }

    if (($juego['version'] ?? null) !== VERSION_JUEGO_MAPA ||
        !hash_equals($juego['token'], $_SERVER['HTTP_X_JUEGO_TOKEN'] ?? '')) {
        enviar(['error' => 'La partida ha cambiado. Recarga el mapa.'], 403);
    }

    $idRegion = filter_input(INPUT_POST, 'idRegion', FILTER_VALIDATE_INT);
    $idProblema = filter_input(INPUT_POST, 'idProblema', FILTER_VALIDATE_INT);
    $idSolucion = filter_input(INPUT_POST, 'idSolucion', FILTER_VALIDATE_INT);

    if (isset($juego['decisiones'][$idRegion][$idProblema])) {
        // Repetir un envío devuelve la decisión guardada sin aplicar puntos de nuevo.
        enviarJuego($juego);
    }

    $indice = $juego['regiones'][$idRegion]['respondidos'] ?? 0;
    $pregunta = $juego['preguntas'][$idRegion][$indice] ?? null;
    if (!$pregunta || $pregunta['idProblema'] !== $idProblema ||
        !in_array($idSolucion, array_column($pregunta['opciones'], 'idSolucion'), true)) {
        enviar(['error' => 'La opción no pertenece al problema actual de la región.'], 422);
    }

    $cambios = [];
    foreach ($juego['efectos'][$idSolucion] as $efecto) {
        $destino = $efecto['idRegion'];
        $antes = $juego['regiones'][$destino]['bienestar_actual'];
        $puntos = random_int((int) $efecto['puntos_min'], (int) $efecto['puntos_max']);
        $despues = round(max(0, min(100, $antes + $puntos)), 2);
        $juego['regiones'][$destino]['bienestar_actual'] = $despues;
        $cambios[] = [
            'nombre' => $juego['regiones'][$destino]['nombre'],
            'puntos' => round($despues - $antes, 2),
        ];
    }

    $juego['decisiones'][$idRegion][$idProblema] = [
        'idSolucion' => $idSolucion,
        'cambios' => $cambios,
    ];
    $juego['regiones'][$idRegion]['respondidos'] = $indice + 1;
    if ($indice + 1 === PROBLEMAS_POR_REGION) {
        $juego['regiones'][$idRegion]['estado'] = 'completada';
    }

    $_SESSION['juegoMapa'] = $juego;
    enviarJuego($juego);
} catch (Throwable $error) {
    error_log($error->getMessage());
    enviar(['error' => 'No se pudo cargar o guardar la jugada.'], 500);
}
