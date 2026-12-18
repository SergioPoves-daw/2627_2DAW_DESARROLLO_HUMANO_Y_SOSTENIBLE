<?php

require_once __DIR__ . '/../../administracion/config/conexionDB.php';
require_once __DIR__ . '/../../administracion/modelos/mPartidas.php';

require_once __DIR__ . '/informeRegion.php';

require_once __DIR__ . '/../../administracion/config/sesion.php';
iniciarSesionImpactoGlobal();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const PROBLEMAS_POR_REGION = 4;
// Las partidas guardadas deben tener la misma estructura que esta versión.
const VERSION_JUEGO_MAPA = 4;

// Devolvemos el código HTTP y terminamos la petición con una única respuesta JSON.
function enviar($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

// Solo enviamos al navegador los datos que puede consultar el jugador.
function enviarJuego($juego)
{
    // La vista previa muestra destinos, sin revelar puntos ni resultados.
    $activa = $juego['regionActiva'];
    if ($activa !== null) {
        $indice = $juego['regiones'][$activa]['respondidos'];
        $opciones = $juego['preguntas'][$activa][$indice]['opciones'] ?? [];
        foreach ($opciones as $posicion => $opcion) {
            $efectos = $juego['efectos'][$opcion['idSolucion']] ?? [];
            $juego['preguntas'][$activa][$indice]['opciones'][$posicion]['regionesAfectadas'] =
                array_values(array_unique(array_map('intval', array_column($efectos, 'idRegion'))));
        }
    }

    unset($juego['efectos'], $juego['fronteras'], $juego['version']);

    $archivo = __DIR__ . '/banderas-regiones.json';
    $json = file_get_contents($archivo);
    $banderas = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    foreach ($juego['regiones'] as $id => $region) {
        $lista = [];
        if (isset($banderas[$id])) {
            $lista = $banderas[$id];
        }
        $juego['regiones'][$id]['banderas'] = $lista;
    }

    enviar($juego);
}

// Guardamos el progreso y el tiempo acumulado de la partida.
function guardarJuego($juego)
{
    if (!isset($juego["idPartida"])) {
        enviar(["error" => "No hay ninguna partida seleccionada."], 409);
    }

    $idPartida = $juego["idPartida"];
    $idUsuario = $_SESSION["idJugador"];

    $tiempoActual = time();

    // Comprobamos si la partida tiene duración registrada.
    if (!isset($juego["duracion_seg"])) 
    {
        $juego["duracion_seg"] = 0;
    }

    // Calculamos los segundos transcurridos desde el último guardado.
    if (isset($_SESSION["inicioTiempoPartida"])) 
    {
        $tiempoTranscurrido = $tiempoActual - $_SESSION["inicioTiempoPartida"];

        if ($tiempoTranscurrido > 0) 
        {
            $juego["duracion_seg"] += $tiempoTranscurrido;
        }
    }

    $modelo = new mPartidas();

    $resultado = $modelo->guardarPartida($idPartida, $idUsuario, $juego);

    if ($resultado == false) 
    {
        enviar(["error" => "La partida ha cambiado. Vuelve a cargarla desde Continuar."], 409);
    }

    // Reiniciamos el contador después de guardar correctamente.
    $_SESSION["inicioTiempoPartida"] = $tiempoActual;
    $_SESSION["juegoMapa"] = $juego;
}

// Sorteamos los problemas de cada región y guardamos sus posibles consecuencias.
function crearJuego()
{
    $conexion = new Conexion();
    $bd = $conexion->conectar();
    $regiones = [];
    $preguntas = [];
    $catalogo = [];
    $efectos = [];

    $filas = $bd->query(
        'SELECT idRegion, nombre, contexto, bienestar_inicial
         FROM REGIONES
         ORDER BY idRegion'
    );
    foreach ($filas as $fila) {
        $fila['bienestar_actual'] = (float) $fila['bienestar_inicial'];
        $fila['estado'] = 'desbloqueada';
        $fila['respondidos'] = 0;
        $regiones[$fila['idRegion']] = $fila;
    }

    $opciones = $bd->query(
        'SELECT PROBLEMAS.idRegion, PROBLEMAS.idProblema, PROBLEMAS.enunciado,
                SOLUCIONES.idSolucion, SOLUCIONES.opcion, SOLUCIONES.texto
         FROM PROBLEMAS
         JOIN SOLUCIONES ON SOLUCIONES.idProblema = PROBLEMAS.idProblema
         ORDER BY PROBLEMAS.idProblema, SOLUCIONES.opcion'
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
        $problemas = [];
        if (isset($catalogo[$idRegion])) {
            $problemas = array_values($catalogo[$idRegion]);
        }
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
        'SELECT idSolucion, idRegion, puntos_min, puntos_max
         FROM SOLUCIONES_CONSECUENCIAS'
    );
    foreach ($consecuencias as $fila) {
        if (isset($efectos[$fila['idSolucion']], $regiones[$fila['idRegion']])) {
            $efectos[$fila['idSolucion']][] = $fila;
        }
    }

    // Podemos recorrer cada frontera en los dos sentidos.
    $fronteras = [];
    foreach ($bd->query('SELECT idRegion1, idRegion2 FROM FRONTERAS') as $fila) {
        $primeraRegion = (int) $fila['idRegion1'];
        $segundaRegion = (int) $fila['idRegion2'];
        $fronteras[$primeraRegion][] = $segundaRegion;
        $fronteras[$segundaRegion][] = $primeraRegion;
    }

    return [
        'regionActiva' => null,
        'ultimaRegion' => null,
        'duracion_seg' => 0,
        'fronteras' => $fronteras,
        'version' => VERSION_JUEGO_MAPA,
        'token' => bin2hex(random_bytes(32)),
        'regiones' => $regiones,
        'preguntas' => $preguntas,
        'decisiones' => [],
        'efectos' => $efectos,
    ];
}

// Marcamos como posibles destinos las vecinas que aún no se han completado.
function marcarVecinas(&$juego, $idRegion)
{
    $hayVecinas = false;
    if (!isset($juego['fronteras'][$idRegion])) {
        return false;
    }

    foreach ($juego['fronteras'][$idRegion] as $vecina) {
        if ($juego['regiones'][$vecina]['estado'] !== 'completada') {
            $juego['regiones'][$vecina]['estado'] = 'desbloqueable';
            $hayVecinas = true;
        }
    }
    return $hayVecinas;
}

// Primero probamos las fronteras de la última región que se ha completado.
function abrirSiguienteFrontera(&$juego, $idRegion)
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
        foreach ($juego['regiones'] as $id => $region) {
            if ($region['estado'] === 'bloqueada') {
                $juego['regiones'][$id]['estado'] = 'desbloqueable';
            }
        }
    }
}

// Mantenemos las regiones terminadas y bloqueamos las demás mientras se juega.
function elegirRegion($juego, $idRegion)
{
    if ($juego['regionActiva'] === $idRegion) {
        enviarJuego($juego);
    }

    $estado = $juego['regiones'][$idRegion]['estado'];
    $elegible = $estado === 'desbloqueada' || $estado === 'desbloqueable';
    if ($juego['regionActiva'] !== null || !$elegible) {
        enviar(['error' => 'Esta región no se puede elegir ahora.'], 409);
    }

    foreach ($juego['regiones'] as $id => $region) {
        if ($region['estado'] === 'completada') {
            continue;
        }

        if ((int) $id === $idRegion) {
            $juego['regiones'][$id]['estado'] = 'desbloqueada';
        } else {
            $juego['regiones'][$id]['estado'] = 'bloqueada';
        }
    }

    $juego['regionActiva'] = $idRegion;

    // Captura el bienestar al elegir la región, incluidos los efectos previos de sus vecinas.
    $juego['regiones'][$idRegion]['bienestar_al_empezar'] =
        $juego['regiones'][$idRegion]['bienestar_actual'];
    return $juego;
}

// Validamos la respuesta, aplicamos sus efectos y actualizamos el progreso.
function responderPregunta($juego, $idRegion)
{
    // Solo aceptamos una opción de la pregunta actual.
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
    $opcionValida = false;
    if (isset($juego['preguntas'][$idRegion][$indice])) {
        $pregunta = $juego['preguntas'][$idRegion][$indice];
        if ($pregunta['idProblema'] === $idProblema) {
            $soluciones = array_column($pregunta['opciones'], 'idSolucion');
            $opcionValida = in_array($idSolucion, $soluciones, true);
        }
    }

    if (!$opcionValida) {
        enviar(['error' => 'La opción no pertenece al problema actual de la región.'], 422);
    }

    // Los puntos que mostramos son los aplicados tras limitar el bienestar entre 0 y 100.
    $cambios = [];
    foreach ($juego['efectos'][$idSolucion] as $efecto) {
        $destino = $efecto['idRegion'];
        $antes = $juego['regiones'][$destino]['bienestar_actual'];
        $puntos = random_int((int) $efecto['puntos_min'], (int) $efecto['puntos_max']);
        $despues = $antes + $puntos;
        if ($despues > 100) {
            $despues = 100;
        } elseif ($despues < 0) {
            $despues = 0;
        }
        $despues = round($despues, 2);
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

        // Guarda el resultado de la cuarta respuesta antes de que otras decisiones cambien el bienestar.
        $juego['regiones'][$idRegion]['informe'] = crearInformeRegion($juego, $idRegion);
        $juego['regionActiva'] = null;
        $juego['ultimaRegion'] = $idRegion;
        abrirSiguienteFrontera($juego, $idRegion);
    }

    return $juego;
}

// A partir de aquí atendemos la petición del navegador.
if (!isset($_SESSION["idJugador"])) {
    enviar(["error" => "Debes iniciar sesión."], 401);
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'];
    $juego = null;
    if (isset($_SESSION['juegoMapa'])) {
        $juego = $_SESSION['juegoMapa'];
    }

    $versionValida = isset($juego['version']) && $juego['version'] === VERSION_JUEGO_MAPA;
    if ($metodo === 'GET') {
        if (!isset($juego["idPartida"]) || !$versionValida) {
            enviar(["error" => "No hay ninguna partida seleccionada."], 404);
        }

        enviarJuego($juego);
    }

    if ($metodo !== 'POST') {
        header('Allow: GET, POST');
        enviar(['error' => 'Método no permitido.'], 405);
    }

    // La cabecera personalizada distingue el inicio del juego de un envío de formulario externo.
    $accion = '';
    if (isset($_SERVER['HTTP_X_JUEGO_ACCION'])) {
        $accion = $_SERVER['HTTP_X_JUEGO_ACCION'];
    }

    // Recuperamos una partida guardada del jugador.
    if ($accion === 'cargar') {
        $idPartida = filter_input(INPUT_POST, 'idPartida', FILTER_VALIDATE_INT);
        $idUsuario = $_SESSION["idJugador"];

        if (!$idPartida || $idPartida < 1) {
            enviar(["error" => "Identificador de partida no válido."], 400);
        }

        $modelo = new mPartidas();
        $partida = $modelo->buscarPorId($idPartida, $idUsuario);

        if ($partida === null) {
            enviar(["error" => "Partida no encontrada."], 404);
        }

        if (empty($partida["estado_juego"])) {
            enviar(["error" => "Esta partida no tiene progreso guardado."], 409);
        }

        // Convertimos el JSON guardado en un array de PHP.
        $juego = json_decode($partida["estado_juego"], true);

        if (!is_array($juego) || !isset($juego["version"]) ||
            $juego["version"] !== VERSION_JUEGO_MAPA) {
            enviar(["error" => "La partida no es compatible."], 409);
        }

        foreach (["regiones", "preguntas", "decisiones", "efectos", "fronteras"] as $campo) {
            if (!isset($juego[$campo]) || !is_array($juego[$campo])) {
                enviar(["error" => "La partida está incompleta."], 409);
            }
        }

        // Asignamos el identificador real y generamos un nuevo token.
        $juego["idPartida"] = $idPartida;
        $juego["token"] = bin2hex(random_bytes(32));
        // Las partidas antiguas todavía no tienen duración registrada.
        if (!isset($juego["duracion_seg"])) 
        {
            $juego["duracion_seg"] = 0;
        }
        // Registramos el momento en el que se entra en la partida.
        $_SESSION["inicioTiempoPartida"] = time();

        // Guardamos la partida recuperada en la sesión actual.
        $_SESSION["juegoMapa"] = $juego;

        enviarJuego($juego);
    }
    // Creamos una partida en la ranura seleccionada.
    if ($accion === 'nueva') {
        $idUsuario = $_SESSION["idJugador"];

        $ranura = filter_input(INPUT_POST, "ranura", FILTER_VALIDATE_INT);

        if (!$ranura || $ranura < 1 || $ranura > 4) {
            enviar(["error" => "Ranura no válida."], 400);
        }

        // Comprobamos si se ha solicitado sobrescribir una partida.
        $idPartidaAnterior = null;

        if (isset($_POST["idPartida"])) {
            $idPartidaAnterior = filter_input(INPUT_POST, "idPartida", FILTER_VALIDATE_INT);

            if (!$idPartidaAnterior || $idPartidaAnterior < 1) {
                enviar(["error" => "Identificador de partida no válido."], 400);
            }
        }

        $modelo = new mPartidas();
        $juego = crearJuego();

        $idPartida = $modelo->crearPartida(
            $idUsuario,
            $juego,
            $ranura,
            $idPartidaAnterior
        );

        if ($idPartida === false) {
            enviar(["error" => "La ranura ha cambiado. Vuelve a seleccionar una partida."], 409);
        }

        $juego["idPartida"] = $idPartida;

        // Iniciamos el contador de la partida.
        $_SESSION["inicioTiempoPartida"] = time();

        $_SESSION["juegoMapa"] = $juego;

        enviarJuego($juego);
    }

    // Una pestaña antigua no debe poder modificar la partida nueva.
    $token = '';
    if (isset($_SERVER['HTTP_X_JUEGO_TOKEN'])) {
        $token = $_SERVER['HTTP_X_JUEGO_TOKEN'];
    }
    if (!$versionValida || !hash_equals($juego['token'], $token)) {
        enviar(['error' => 'La partida ha cambiado. Recarga el mapa.'], 403);
    }

    $idRegion = filter_input(INPUT_POST, 'idRegion', FILTER_VALIDATE_INT);
    if (!isset($juego['regiones'][$idRegion])) {
        enviar(['error' => 'Región no encontrada.'], 404);
    }

    if ($accion === 'elegir') {
        $juego = elegirRegion($juego, $idRegion);
    } else {
        $juego = responderPregunta($juego, $idRegion);
    }

    guardarJuego($juego);
    enviarJuego($juego);
} catch (Throwable $error) {
    error_log($error->getMessage());
    enviar(['error' => 'No se pudo cargar o guardar la jugada.'], 500);
}
