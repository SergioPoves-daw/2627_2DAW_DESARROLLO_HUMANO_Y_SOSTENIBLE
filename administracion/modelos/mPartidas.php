<?php

require_once __DIR__ . '/../config/conexionDB.php';

class mPartidas
{
    private $conexion;

    // Tablas que forman el estado de una partida y campos editables de cada una.
    private $tablas = [
        'REGIONES_PARTIDA' => ['idRegion', 'bienestar_inicial', 'bienestar_actual', 'estado'],
        'PROBLEMAS_SORTEADOS' => ['idProblema'],
        'DECISIONES' => ['idProblema', 'idSolucion'],
        'RESULTADO' => ['idRegion', 'idSolucion'],
        'RANKING' => ['bienestar_global', 'duracion_seg', 'fecha_actualizacion'],
    ];

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    public function obtenerTablas()
    {
        return $this->tablas;
    }

    // El panel necesita el estado completo para calcular las estadísticas.
    public function listar()
    {
        $sql = "SELECT PARTIDAS.*, USUARIOS.nombre_usuario
                FROM PARTIDAS
                JOIN USUARIOS ON USUARIOS.idUsuario = PARTIDAS.idUsuario
                ORDER BY PARTIDAS.fecha DESC, PARTIDAS.idPartida DESC";
        return $this->conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // El selector de ranuras solo necesita un resumen de las partidas del jugador.
    public function listarPartidasJugador($idUsuario)
    {
        $sql = "SELECT p.idPartida, p.ranura, p.ultimo_guardado, p.estado, u.nombre_usuario,
                       (p.estado_juego IS NOT NULL AND p.estado_juego <> '') AS tieneProgreso
                FROM PARTIDAS p
                JOIN USUARIOS u ON u.idUsuario = p.idUsuario
                WHERE p.idUsuario = ?
                ORDER BY p.ranura";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("i", $idUsuario);
        $consulta->execute();
        return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Cuando se indica un jugador, comprobamos también que la partida le pertenece.
    public function buscarPorId($idPartida, $idUsuario = null)
    {
        $sql = 'SELECT * FROM PARTIDAS WHERE idPartida = ?';
        if ($idUsuario === null) {
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("i", $idPartida);
        } else {
            $consulta = $this->conexion->prepare($sql . ' AND idUsuario = ?');
            $consulta->bind_param("ii", $idPartida, $idUsuario);
        }
        $consulta->execute();
        $resultado = $consulta->get_result();
        $partida = $resultado->fetch_assoc();

        // Sin una fila principal, no hay datos asociados que leer.
        if ($partida === null) {
            return null;
        }

        return $this->leerEstado($partida);
    }

    public function listarCompletas()
    {
        $partidas = $this->listar();
        foreach ($partidas as $indice => $partida) {
            $partidas[$indice] = $this->leerEstado($partida);
        }

        return $partidas;
    }

    // Guardamos la ficha y las tablas asociadas en una única transacción.
    public function modificar($idPartida, $datos, $estado)
    {
        $this->conexion->begin_transaction();

        try {
            $consulta = $this->conexion->prepare(
                'SELECT idUsuario, ranura, estado, estado_juego
                FROM PARTIDAS
                WHERE idPartida = ?
                FOR UPDATE'
            );
            
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $partida = $resultado->fetch_assoc();

            if ($partida === null) {
                throw new RuntimeException('Partida no encontrada');
            }
            // Recuperamos el progreso actual de la partida.
            if (empty($partida["estado_juego"])) {
                throw new RuntimeException("La partida no tiene progreso guardado.");
            }

            $juego = json_decode($partida["estado_juego"], true);

            // Comprobamos que el progreso sea válido.
            if (!is_array($juego) || !isset($juego["regiones"]) ||
                !is_array($juego["regiones"])) {
                throw new RuntimeException("El estado de la partida no es válido.");
            }
            // Comprobamos que la ranura sea válida.
            $ranura = filter_var($datos["ranura"], FILTER_VALIDATE_INT);

            if (!$ranura || $ranura < 1 || $ranura > 4) {
                throw new RuntimeException("Ranura no válida.");
            }

            // Comprobamos que la nueva ranura esté libre.
            $consulta = $this->conexion->prepare(
                "SELECT idPartida FROM PARTIDAS
                WHERE idUsuario = ? AND ranura = ? AND idPartida != ?
                FOR UPDATE"
            );
            $consulta->bind_param("iii", $partida["idUsuario"], $ranura, $idPartida);
            $consulta->execute();

            $resultado = $consulta->get_result();

            if ($resultado->num_rows > 0) {
                throw new RuntimeException("La ranura seleccionada está ocupada.");
            }

            // Comprobamos que nadie haya modificado la partida mientras la editamos.
            $revision = 0;

            if (isset($juego["revision"])) {
                $revision = $juego["revision"];
            }

            if (!isset($datos["revision"]) ||
                filter_var($datos["revision"], FILTER_VALIDATE_INT) !== $revision) {
                throw new RuntimeException("La partida ha cambiado. Vuelve a abrirla.");
            }

            // Preparamos la actualización de las regiones.
            $consulta = $this->conexion->prepare(
                "INSERT INTO REGIONES_PARTIDA
                (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                bienestar_inicial = ?, bienestar_actual = ?"
            );
            $cambioBienestar = false;
            // Modificamos el bienestar de las regiones.
            foreach ($estado as $idRegion => $region) {
                if (!isset($juego["regiones"][$idRegion])) {
                    throw new RuntimeException("Región no válida.");
                }

                $inicial = filter_var($region["bienestar_inicial"], FILTER_VALIDATE_FLOAT);
                $actual = filter_var($region["bienestar_actual"], FILTER_VALIDATE_FLOAT);

                if ($inicial === false || $actual === false ||
                    $inicial < 0 || $inicial > 100 ||
                    $actual < 0 || $actual > 100) {
                    throw new RuntimeException("El bienestar debe estar entre 0 y 100.");
                }

                $estadoRegion = $juego["regiones"][$idRegion]["estado"];
                // Comprobamos si ha cambiado el bienestar actual.
                if ((float) $juego["regiones"][$idRegion]["bienestar_actual"] !== $actual) 
                {
                    $cambioBienestar = true;
                }
                // Actualizamos el JSON.
                $juego["regiones"][$idRegion]["bienestar_inicial"] = $inicial;
                $juego["regiones"][$idRegion]["bienestar_actual"] = $actual;

                // Actualizamos la tabla REGIONES_PARTIDA.
                $consulta->bind_param(
                    "iiddsdd",
                    $idPartida,
                    $idRegion,
                    $inicial,
                    $actual,
                    $estadoRegion,
                    $inicial,
                    $actual
                );
                $consulta->execute();
            }

            // Actualizamos la revisión del progreso.
            $juego["revision"] = $revision + 1;

            // Convertimos el juego actualizado a JSON.
            $estadoJuego = json_encode($juego, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

            // Guardamos los cambios de la partida.
            $consulta = $this->conexion->prepare(
                "UPDATE PARTIDAS
                SET fecha = ?, ranura = ?, estado_juego = ?, ultimo_guardado = NOW()
                WHERE idPartida = ?"
            );
            $consulta->bind_param("sisi", $datos["fecha"], $ranura, $estadoJuego, $idPartida);
            $consulta->execute();
            // Recalculamos el ranking si cambia el bienestar de una partida finalizada.
            if ($partida["estado"] === "finalizada" && $cambioBienestar) {

                $idUsuario = $partida["idUsuario"];

                // Retiramos la puntuación anterior si era su récord.
                $consulta = $this->conexion->prepare(
                    "DELETE FROM RANKING
                    WHERE idUsuario = ? AND idPartida = ?"
                );

                $consulta->bind_param("ii", $idUsuario, $idPartida);
                $consulta->execute();

                // Comparamos nuevamente todas sus partidas finalizadas.
                $this->recuperarRanking($idUsuario, 0);
            }
            $this->conexion->commit();
        } catch (Throwable $error) {
            // Si falla una tabla, recuperar la partida entera tal como estaba.
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Borramos primero el progreso y después la partida.
    public function eliminarPartida($idPartida)
    {
        $this->conexion->begin_transaction();

        try {
            $consulta = $this->conexion->prepare(
                'SELECT idPartida FROM PARTIDAS WHERE idPartida = ?
                FOR UPDATE'
            );
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            $resultado = $consulta->get_result();
            if ($resultado->fetch_assoc() === null) {
                $this->conexion->rollback();
                return false;
            }

            $this->borrarEstado($idPartida);
            $consulta = $this->conexion->prepare('DELETE FROM PARTIDAS WHERE idPartida = ?');
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            $this->conexion->commit();
            return true;
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Bloqueamos al usuario mientras buscamos la primera de sus cuatro ranuras libres.
    // Creamos una partida en la ranura elegida por el jugador.
    public function crearPartida($idUsuario, $juego, $ranura, $idPartidaAnterior)
    {
        $this->conexion->begin_transaction();

        try {
            // Bloqueamos al usuario mientras se crea la partida.
            $consulta = $this->conexion->prepare(
                "SELECT idUsuario FROM USUARIOS
                WHERE idUsuario = ? FOR UPDATE"
            );
            $consulta->bind_param("i", $idUsuario);
            $consulta->execute();

            $resultado = $consulta->get_result();

            if ($resultado->num_rows == 0) {
                throw new Exception("El usuario no existe.");
            }

            // Comprobamos si la ranura está ocupada.
            $consulta = $this->conexion->prepare(
                "SELECT idPartida FROM PARTIDAS
                WHERE idUsuario = ? AND ranura = ? FOR UPDATE"
            );
            $consulta->bind_param("ii", $idUsuario, $ranura);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $partida = $resultado->fetch_assoc();

            // Si está ocupada, comprobamos que sea la partida seleccionada.
            if ($partida != null) {
                if ($idPartidaAnterior === null ||
                    (int) $partida["idPartida"] !== $idPartidaAnterior) {
                    $this->conexion->rollback();
                    return false;
                }

                // Eliminamos los datos asociados a la partida anterior.
                $this->borrarEstado($idPartidaAnterior);

                $consulta = $this->conexion->prepare(
                    "DELETE FROM PARTIDAS
                    WHERE idPartida = ? AND idUsuario = ? AND ranura = ?"
                );
                $consulta->bind_param("iii", $idPartidaAnterior, $idUsuario, $ranura);
                $consulta->execute();

            } elseif ($idPartidaAnterior !== null) {
                $this->conexion->rollback();
                return false;
            }

            // Convertimos el estado inicial del juego a JSON.
            $estadoJuego = json_encode($juego, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

            // Insertamos la nueva partida en la ranura seleccionada.
            $consulta = $this->conexion->prepare(
                "INSERT INTO PARTIDAS
                (idUsuario, ranura, fecha, ultimo_guardado, modo_inicio, estado, estado_juego)
                VALUES (?, ?, NOW(), NOW(), 'defecto', 'en_curso', ?)"
            );
            $consulta->bind_param("iis", $idUsuario, $ranura, $estadoJuego);
            $consulta->execute();

            $idPartida = $this->conexion->insert_id;

            // Preparamos las tablas relacionadas con la partida.
            $estado = [
                "REGIONES_PARTIDA" => [],
                "PROBLEMAS_SORTEADOS" => [],
                "DECISIONES" => [],
                "RESULTADO" => [],
                "RANKING" => []
            ];

            // Guardamos el estado inicial de cada región.
            foreach ($juego["regiones"] as $region) {
                $estado["REGIONES_PARTIDA"][] = [
                    "idRegion" => $region["idRegion"],
                    "bienestar_inicial" => $region["bienestar_inicial"],
                    "bienestar_actual" => $region["bienestar_actual"],
                    "estado" => $region["estado"]
                ];
            }

            // Guardamos los problemas sorteados de cada región.
            foreach ($juego["preguntas"] as $preguntas) {
                foreach ($preguntas as $pregunta) {
                    $estado["PROBLEMAS_SORTEADOS"][] = [
                        "idProblema" => $pregunta["idProblema"]
                    ];
                }
            }

            // Insertamos los datos en sus correspondientes tablas.
            $this->guardarEstado($idPartida, $idUsuario, $estado);

            $this->conexion->commit();

            return $idPartida;

        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Guardamos el mapa completo y comprobamos si quedan regiones por terminar.
    // Guardamos el progreso de la partida y sus tablas relacionadas.
    public function guardarPartida($idPartida, $idUsuario, &$juego)
    {
        $this->conexion->begin_transaction();

        try {
            // Comprobamos que la partida pertenece al jugador.
            $consulta = $this->conexion->prepare(
                "SELECT estado_juego FROM PARTIDAS
                WHERE idPartida = ? AND idUsuario = ? FOR UPDATE"
            );
            $consulta->bind_param("ii", $idPartida, $idUsuario);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $partida = $resultado->fetch_assoc();

            if ($partida === null) {
                $this->conexion->rollback();
                return false;
            }

            // Evitamos sobrescribir el progreso de otra sesión.
            $anterior = json_decode($partida["estado_juego"], true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($anterior)) {
                $this->conexion->rollback();
                return false;
            }

            $revisionAnterior = 0;
            $revisionActual = 0;

            if (isset($anterior["revision"])) {
                $revisionAnterior = $anterior["revision"];
            }

            if (isset($juego["revision"])) {
                $revisionActual = $juego["revision"];
            }

            if ($revisionAnterior != $revisionActual) {
                $this->conexion->rollback();
                return false;
            }

            $juego["revision"] = $revisionActual + 1;

            // Comprobamos si se ha terminado la partida.
            $estado = "finalizada";

            foreach ($juego["regiones"] as $region) {
                if ($region["estado"] != "completada") {
                    $estado = "en_curso";
                    break;
                }
            }

            // Actualizamos el JSON de la partida.
            $estadoJuego = json_encode($juego, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

            $consulta = $this->conexion->prepare(
                "UPDATE PARTIDAS SET
                    estado_juego = ?,
                    ultimo_guardado = NOW(),
                    estado = ?
                WHERE idPartida = ? AND idUsuario = ?"
            );
            $consulta->bind_param("ssii", $estadoJuego, $estado, $idPartida, $idUsuario);
            $consulta->execute();

            // Actualizamos el bienestar y el estado de cada región.
            $consulta = $this->conexion->prepare(
                "INSERT INTO REGIONES_PARTIDA
                (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                bienestar_actual = ?, estado = ?"
            );

            foreach ($juego["regiones"] as $region) {
                $consulta->bind_param(
                    "iiddsds",
                    $idPartida,
                    $region["idRegion"],
                    $region["bienestar_inicial"],
                    $region["bienestar_actual"],
                    $region["estado"],
                    $region["bienestar_actual"],
                    $region["estado"]
                );
                $consulta->execute();
            }
            // Recuperamos los problemas sorteados de partidas antiguas.
            $consulta = $this->conexion->prepare(
                "SELECT idProblema FROM PROBLEMAS_SORTEADOS
                WHERE idPartida = ?"
            );
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();

            $resultado = $consulta->get_result();

            $problemasGuardados = [];

            while ($fila = $resultado->fetch_assoc()) {
                $problemasGuardados[] = (int) $fila["idProblema"];
            }

            // Insertamos únicamente los problemas que faltan.
            $consulta = $this->conexion->prepare(
                "INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema)
                VALUES (?, ?)"
            );

            foreach ($juego["preguntas"] as $preguntas) {
                foreach ($preguntas as $pregunta) {
                    $idProblema = (int) $pregunta["idProblema"];

                    if (!in_array($idProblema, $problemasGuardados, true)) {
                        $consulta->bind_param("ii", $idPartida, $idProblema);
                        $consulta->execute();
                        $problemasGuardados[] = $idProblema;
                    }
                }
            }
            // Preparamos las consultas de decisiones y resultados.
            $consultaDecision = $this->conexion->prepare(
                "INSERT INTO DECISIONES (idPartida, idProblema, idSolucion)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE idSolucion = ?"
            );

            $consultaResultado = $this->conexion->prepare(
                "INSERT INTO RESULTADO (idPartida, idRegion, idSolucion)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE idSolucion = ?"
            );

            // Recorremos las decisiones tomadas en cada región.
            foreach ($juego["decisiones"] as $decisiones) {
                foreach ($decisiones as $idProblema => $decision) {
                    $idSolucion = $decision["idSolucion"];

                    $consultaDecision->bind_param(
                        "iiii",
                        $idPartida,
                        $idProblema,
                        $idSolucion,
                        $idSolucion
                    );
                    $consultaDecision->execute();

                    // Guardamos las regiones afectadas por la solución.
                    foreach ($juego["efectos"][$idSolucion] as $efecto) {
                        $idRegion = $efecto["idRegion"];

                        $consultaResultado->bind_param(
                            "iiii",
                            $idPartida,
                            $idRegion,
                            $idSolucion,
                            $idSolucion
                        );
                        $consultaResultado->execute();
                    }
                }
            }

           // Actualizamos el ranking cuando se completan todas las regiones.
            if ($estado == "finalizada") {
                $this->actualizarRanking($idPartida, $idUsuario, $juego);
            }

            $this->conexion->commit();
            return true;

        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Registramos la mejor partida de cada jugador.
    private function actualizarRanking($idPartida, $idUsuario, $juego)
    {
        // Calculamos el bienestar global.
        $sumaBienestar = 0;
        $totalRegiones = count($juego["regiones"]);

        if ($totalRegiones == 0) {
            return;
        }

        foreach ($juego["regiones"] as $region) {
            $sumaBienestar += $region["bienestar_actual"];
        }

        $bienestarGlobal = round($sumaBienestar / $totalRegiones, 2);

        // Recuperamos la duración de la partida.
        $duracion = $juego["duracion_seg"];

        // Bloqueamos al usuario mientras comprobamos su récord.
        $consulta = $this->conexion->prepare(
            "SELECT idUsuario FROM USUARIOS
            WHERE idUsuario = ? FOR UPDATE"
        );
        $consulta->bind_param("i", $idUsuario);
        $consulta->execute();
        $consulta->get_result()->free();

        // Comprobamos si el jugador ya aparece en el ranking.
        $consulta = $this->conexion->prepare(
            "SELECT bienestar_global, duracion_seg
            FROM RANKING
            WHERE idUsuario = ? FOR UPDATE"
        );
        $consulta->bind_param("i", $idUsuario);
        $consulta->execute();

        $resultado = $consulta->get_result();
        $record = $resultado->fetch_assoc();

        // Si todavía no tiene puntuación, la registramos.
        if ($record === null) {
            $consulta = $this->conexion->prepare(
                "INSERT INTO RANKING
                (idUsuario, idPartida, bienestar_global, duracion_seg)
                VALUES (?, ?, ?, ?)"
            );

            $consulta->bind_param(
                "iidi",
                $idUsuario,
                $idPartida,
                $bienestarGlobal,
                $duracion
            );

            $consulta->execute();

        } else {

            // Comprobamos si ha superado su récord anterior.
            $mejorPartida = false;

            if ($bienestarGlobal > $record["bienestar_global"]) {
                $mejorPartida = true;
            }

            // En caso de empate, gana la partida de menor duración.
            if ($bienestarGlobal == $record["bienestar_global"] &&
                $duracion < $record["duracion_seg"]) {

                $mejorPartida = true;
            }

            // Actualizamos la clasificación únicamente si ha mejorado.
            if ($mejorPartida) {
                $consulta = $this->conexion->prepare(
                    "UPDATE RANKING
                    SET idPartida = ?,
                        bienestar_global = ?,
                        duracion_seg = ?,
                        fecha_actualizacion = NOW()
                    WHERE idUsuario = ?"
                );

                $consulta->bind_param(
                    "idii",
                    $idPartida,
                    $bienestarGlobal,
                    $duracion,
                    $idUsuario
                );

                $consulta->execute();
            }
        }
    }
    // Recuperamos el mejor resultado de las partidas restantes.
    private function recuperarRanking($idUsuario, $idPartidaEliminada)
    {
        // Buscamos las demás partidas finalizadas del jugador.
        $consulta = $this->conexion->prepare(
            "SELECT idPartida, estado_juego
            FROM PARTIDAS
            WHERE idUsuario = ?
            AND idPartida != ?
            AND estado = 'finalizada'
            ORDER BY idPartida
            FOR UPDATE"
        );

        $consulta->bind_param("ii", $idUsuario, $idPartidaEliminada);
        $consulta->execute();

        $resultado = $consulta->get_result();

        // Comprobamos la puntuación de cada partida.
        while ($partida = $resultado->fetch_assoc()) {

            if (empty($partida["estado_juego"])) {
                continue;
            }

            $juego = json_decode($partida["estado_juego"], true);

            if (!is_array($juego) || empty($juego["regiones"]) ||
                !is_array($juego["regiones"])) {
                continue;
            }

            // Evitamos clasificar partidas antiguas sin duración registrada.
            if (!isset($juego["duracion_seg"])) {
                continue;
            }

            // Aprovechamos el método que compara los récords.
            $this->actualizarRanking(
                $partida["idPartida"],
                $idUsuario,
                $juego
            );
        }
    }
    // Eliminamos los datos asociados a una partida.
    private function borrarEstado($idPartida)
    {
        // Comprobamos si la partida aparece en el ranking.
        $consulta = $this->conexion->prepare(
            "SELECT idUsuario FROM RANKING
            WHERE idPartida = ? FOR UPDATE"
        );

        $consulta->bind_param("i", $idPartida);
        $consulta->execute();

        $resultado = $consulta->get_result();
        $clasificacion = $resultado->fetch_assoc();

        // Eliminamos los registros de las tablas relacionadas.
        foreach (array_keys($this->tablas) as $tabla) {
            $consulta = $this->conexion->prepare(
                "DELETE FROM $tabla WHERE idPartida = ?"
            );

            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
        }

        // Si era su mejor partida, recuperamos el siguiente récord.
        if ($clasificacion !== null) {
            $idUsuario = $clasificacion["idUsuario"];

            $this->recuperarRanking($idUsuario, $idPartida);
        }
    }

    // Añadimos a la partida las filas de cada tabla relacionada.
    private function leerEstado($partida)
    {
        foreach (array_keys($this->tablas) as $tabla) {
            $consulta = $this->conexion->prepare("SELECT * FROM $tabla WHERE idPartida = ?");
            $consulta->bind_param("i", $partida['idPartida']);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $partida[$tabla] = $resultado->fetch_all(MYSQLI_ASSOC);
        }

        return $partida;
    }

    // Usamos los tipos de datos y los campos propios de cada tabla.
    private function guardarEstado($idPartida, $idUsuario, $estado)
    {
        // Guardar primero las regiones y las preguntas de la partida.
        $sql = "INSERT INTO REGIONES_PARTIDA
                (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
                VALUES (?, ?, ?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["REGIONES_PARTIDA"] as $fila) {
            $consulta->bind_param("iidds", $idPartida, $fila["idRegion"],
                $fila["bienestar_inicial"], $fila["bienestar_actual"], $fila["estado"]);
            $consulta->execute();
        }

        $sql = "INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema)
                VALUES (?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["PROBLEMAS_SORTEADOS"] as $fila) {
            $consulta->bind_param("ii", $idPartida, $fila["idProblema"]);
            $consulta->execute();
        }

        // Guardar las decisiones y sus resultados.
        $sql = "INSERT INTO DECISIONES (idPartida, idProblema, idSolucion)
                VALUES (?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["DECISIONES"] as $fila) {
            $consulta->bind_param("iii", $idPartida, $fila["idProblema"], $fila["idSolucion"]);
            $consulta->execute();
        }

        $sql = "INSERT INTO RESULTADO (idPartida, idRegion, idSolucion)
                VALUES (?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["RESULTADO"] as $fila) {
            $consulta->bind_param("iii", $idPartida, $fila["idRegion"], $fila["idSolucion"]);
            $consulta->execute();
        }

        // La entrada del ranking, si existe, pertenece al dueño de la partida.
        $sql = "INSERT INTO RANKING (idPartida, idUsuario, bienestar_global, duracion_seg, fecha_actualizacion)
                VALUES (?, ?, ?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["RANKING"] as $fila) {
            $consulta->bind_param("iidis", $idPartida, $idUsuario, $fila["bienestar_global"],
                $fila["duracion_seg"], $fila["fecha_actualizacion"]);
            $consulta->execute();
        }
    }
}
