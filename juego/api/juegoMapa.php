<?php

require_once __DIR__ . '/../../administracion/config/conexionDB.php';
require_once __DIR__ . '/../../administracion/modelos/mPartidas.php';

// INFORME REGIONAL. Carga el generador que combina el historial con el catálogo JSON.
require_once __DIR__ . '/informeRegion.php';

require_once __DIR__ . '/../../administracion/config/sesion.php';
iniciarSesionImpactoGlobal();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const PROBLEMAS_POR_REGION = 4;
// INFORME REGIONAL. La sesión incluye el bienestar de entrada y el resultado guardado.
const VERSION_JUEGO_MAPA = 4;

function enviar($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
if (!isset($_SESSION["idJugador"])) 
{
    enviar(["error" => "Debes iniciar sesión."], 401);
}
function enviarJuego(array $juego)
{
    unset($juego['efectos'], $juego['fronteras'], $juego['version']);

    $banderas = json_decode(file_get_contents(__DIR__ . '/banderas-regiones.json'), true, 512, JSON_THROW_ON_ERROR);
    foreach ($juego['regiones'] as $id => $region) {
        $juego['regiones'][$id]['banderas'] = $banderas[$id] ?? [];
    }

    enviar($juego);
}
function guardarJuego(array $juego)
{
    if (!isset($juego["idPartida"])) {
        enviar(["error" => "No hay ninguna partida seleccionada."], 409);
    }

    $idPartida = $juego["idPartida"];
    $idUsuario = $_SESSION["idJugador"];

    $modelo = new mPartidas();

    $resultado = $modelo->guardarPartida($idPartida, $idUsuario, $juego);

    if ($resultado == false) {
        enviar(["error" => "No se pudo guardar la partida."], 500);
    }

    $_SESSION["juegoMapa"] = $juego;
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

    $fronteras = [];
    foreach ($bd->query('SELECT idRegion1, idRegion2 FROM FRONTERAS') as $fila) {
        $a = (int) $fila['idRegion1'];
        $b = (int) $fila['idRegion2'];
        $fronteras[$a][] = $b;
        $fronteras[$b][] = $a;
    }

    return [
        'regionActiva' => null,
        'ultimaRegion' => null,
        'fronteras' => $fronteras,
        'version' => VERSION_JUEGO_MAPA,
        'token' => bin2hex(random_bytes(32)),
        'regiones' => $regiones,
        'preguntas' => $preguntas,
        'decisiones' => [],
        'efectos' => $efectos,
    ];
}

function marcarVecinas(array &$juego, int $idRegion): bool
{
    $hayVecinas = false;
    foreach ($juego['fronteras'][$idRegion] ?? [] as $vecina) {
        if ($juego['regiones'][$vecina]['estado'] !== 'completada') {
            $juego['regiones'][$vecina]['estado'] = 'desbloqueable';
            $hayVecinas = true;
        }
    }
    return $hayVecinas;
}

function abrirSiguienteFrontera(array &$juego, int $idRegion): void
{
    if (marcarVecinas($juego, $idRegion)) {
        return;
    }

    // Al llegar a un extremo del mapa, retomar las fronteras pendientes.
    $hayOpciones = false;
    foreach ($juego['regiones'] as $id => $region) {
        if ($region['estado'] === 'completada' && marcarVecinas($juego, (int) $id)) {
            $hayOpciones = true;
        }
    }
    if (!$hayOpciones) {
        // Si el catálogo contiene zonas desconectadas, permitir llegar a ellas.
        foreach ($juego['regiones'] as &$region) {
            if ($region['estado'] === 'bloqueada') {
                $region['estado'] = 'desbloqueable';
            }
        }
        unset($region);
    }
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'];
    $juego = $_SESSION['juegoMapa'] ?? null;

    if ($metodo === 'GET') {
        if (!isset($juego["idPartida"]) ||($juego["version"] ?? null) !== VERSION_JUEGO_MAPA) 
        {
            enviar(["error" => "No hay ninguna partida seleccionada."], 404);
        }

        enviarJuego($juego);
    }

    if ($metodo !== 'POST') {
        header('Allow: GET, POST');
        enviar(['error' => 'Método no permitido.'], 405);
    }

    // La cabecera personalizada distingue el inicio del juego de un envío de formulario externo.
    if (($_SERVER['HTTP_X_JUEGO_ACCION'] ?? '') === 'nueva') 
    {
        $idUsuario = $_SESSION["idJugador"];

        $modelo = new mPartidas();

        $juego = crearJuego();

        $idPartida = $modelo->crearPartida($idUsuario, $juego);

        if ($idPartida === false) {
            enviar([
                "error" => "Ya tienes cuatro partidas guardadas. Debes eliminar una para empezar otra."
            ], 409);
        }

        $juego["idPartida"] = $idPartida;

        $_SESSION["juegoMapa"] = $juego;

        enviarJuego($juego);
    }

    if (($juego['version'] ?? null) !== VERSION_JUEGO_MAPA ||
        !hash_equals($juego['token'], $_SERVER['HTTP_X_JUEGO_TOKEN'] ?? '')) {
        enviar(['error' => 'La partida ha cambiado. Recarga el mapa.'], 403);
    }

    $idRegion = filter_input(INPUT_POST, 'idRegion', FILTER_VALIDATE_INT);
    if (!isset($juego['regiones'][$idRegion])) {
        enviar(['error' => 'Región no encontrada.'], 404);
    }

    if (($_SERVER['HTTP_X_JUEGO_ACCION'] ?? '') === 'elegir') {
        if ($juego['regionActiva'] === $idRegion) {
            enviarJuego($juego);
        }

        $estado = $juego['regiones'][$idRegion]['estado'];
        $elegible = $estado === 'desbloqueada' || $estado === 'desbloqueable';
        if ($juego['regionActiva'] !== null || !$elegible) {
            enviar(['error' => 'Esta región no se puede elegir ahora.'], 409);
        }

        foreach ($juego['regiones'] as $id => &$region) {
            if ($region['estado'] !== 'completada') {
                $region['estado'] = (int) $id === $idRegion ? 'desbloqueada' : 'bloqueada';
            }
        }
        unset($region);

        $juego['regionActiva'] = $idRegion;

        // INFORME REGIONAL. Captura el bienestar al elegir la región, incluidos los efectos previos de sus vecinas.
        $juego['regiones'][$idRegion]['bienestar_al_empezar'] =
            $juego['regiones'][$idRegion]['bienestar_actual'];
        guardarJuego($juego);
        enviarJuego($juego);
    }

    $idProblema = filter_input(INPUT_POST, 'idProblema', FILTER_VALIDATE_INT);
    $idSolucion = filter_input(INPUT_POST, 'idSolucion', FILTER_VALIDATE_INT);

    if (isset($juego['decisiones'][$idRegion][$idProblema])) {
        // Repetir un envío devuelve la decisión guardada sin aplicar puntos de nuevo.
        enviarJuego($juego);
    }

    if ($juego['regionActiva'] !== $idRegion) {
        enviar(['error' => 'Solo puedes responder en la región activa.'], 409);
    }

    $indice = $juego['regiones'][$idRegion]['respondidos'];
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

        // INFORME REGIONAL. Guarda el resultado de la cuarta respuesta antes de que otras decisiones cambien el bienestar.
        $juego['regiones'][$idRegion]['informe'] = crearInformeRegion($juego, $idRegion);
        $juego['regionActiva'] = null;
        $juego['ultimaRegion'] = $idRegion;
        abrirSiguienteFrontera($juego, $idRegion);
    }

    guardarJuego($juego);
    enviarJuego($juego);
} catch (Throwable $error) {
    error_log($error->getMessage());
    enviar(['error' => 'No se pudo cargar o guardar la jugada.'], 500);
}