<?php

require_once __DIR__ . '/conexionDB.php';

session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function enviar($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

try {
    $bd = (new Conexion())->conectar();
    $metodo = $_SERVER['REQUEST_METHOD'];

    if ($metodo === 'GET') {
        if (!isset($_SESSION['juegoMapa'])) {
            $regiones = [];
            $preguntas = [];

            $filas = $bd->query(
                'SELECT idRegion, nombre, contexto, bienestar_inicial
                 FROM REGIONES ORDER BY idRegion'
            );

            foreach ($filas as $fila) {
                $fila['bienestar_actual'] = (float) $fila['bienestar_inicial'];
                $fila['estado'] = 'desbloqueada';
                $regiones[$fila['idRegion']] = $fila;
            }

            $opciones = $bd->query(
                'SELECT p.idRegion, p.idProblema, p.enunciado,
                        s.idSolucion, s.opcion, s.texto
                 FROM PROBLEMAS p
                 JOIN SOLUCIONES s ON s.idProblema = p.idProblema
                 ORDER BY p.idProblema, s.opcion'
            );

            $catalogo = [];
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

            foreach ($catalogo as $region => $problemas) {
                $preguntas[$region] = $problemas[array_rand($problemas)];
            }

            $_SESSION['juegoMapa'] = [
                'token' => bin2hex(random_bytes(32)),
                'regiones' => $regiones,
                'preguntas' => $preguntas,
                'decisiones' => [],
            ];
        }

        enviar($_SESSION['juegoMapa']);
    }

    if ($metodo !== 'POST') {
        header('Allow: GET, POST');
        enviar(['error' => 'Método no permitido.'], 405);
    }

    $juego = $_SESSION['juegoMapa'] ?? null;
    if (!$juego || !hash_equals($juego['token'], $_SERVER['HTTP_X_JUEGO_TOKEN'] ?? '')) {
        enviar(['error' => 'Recarga el mapa para recuperar tu sesión.'], 403);
    }

    $idRegion = filter_input(INPUT_POST, 'idRegion', FILTER_VALIDATE_INT);
    $idSolucion = filter_input(INPUT_POST, 'idSolucion', FILTER_VALIDATE_INT);
    $pregunta = $juego['preguntas'][$idRegion] ?? null;

    if (!$pregunta || !in_array($idSolucion, array_column($pregunta['opciones'], 'idSolucion'), true)) {
        enviar(['error' => 'La respuesta no pertenece a esta pregunta.'], 422);
    }

    if (isset($juego['decisiones'][$idRegion])) {
        // Si el cliente repite el envío, devolver la decisión ya aplicada.
        enviar($juego);
    }

    $consulta = $bd->prepare(
        'SELECT idRegion, puntos_min, puntos_max
         FROM SOLUCIONES_CONSECUENCIAS WHERE idSolucion = ?'
    );
    $consulta->bind_param('i', $idSolucion);
    $consulta->execute();

    $cambios = [];
    foreach ($consulta->get_result() as $efecto) {
        $destino = $efecto['idRegion'];
        $antes = $juego['regiones'][$destino]['bienestar_actual'];
        $puntos = random_int((int) $efecto['puntos_min'], (int) $efecto['puntos_max']);
        $despues = max(0, min(100, $antes + $puntos));

        $juego['regiones'][$destino]['bienestar_actual'] = $despues;
        $cambios[] = [
            'nombre' => $juego['regiones'][$destino]['nombre'],
            'puntos' => round($despues - $antes, 2),
        ];
    }

    $juego['regiones'][$idRegion]['estado'] = 'completada';
    $juego['decisiones'][$idRegion] = [
        'idSolucion' => $idSolucion,
        'cambios' => $cambios,
    ];
    $_SESSION['juegoMapa'] = $juego;

    enviar($juego);
} catch (Throwable $error) {
    error_log($error->getMessage());
    enviar(['error' => 'No se pudo cargar o guardar la jugada.'], 500);
}