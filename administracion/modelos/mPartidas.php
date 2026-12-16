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

    // El panel consulta todas las partidas y el juego solo las del jugador.
    public function listar($idUsuario = null)
    {
        $sql = 'SELECT PARTIDAS.*, USUARIOS.nombre_usuario
                FROM PARTIDAS
                JOIN USUARIOS ON USUARIOS.idUsuario = PARTIDAS.idUsuario';
        $orden = ' ORDER BY PARTIDAS.fecha DESC, PARTIDAS.idPartida DESC';
        if ($idUsuario === null) {
            $resultado = $this->conexion->query($sql . $orden);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }

        $consulta = $this->conexion->prepare($sql . ' WHERE PARTIDAS.idUsuario = ?' . $orden);
        $consulta->bind_param("i", $idUsuario);
        $consulta->execute();
        $resultado = $consulta->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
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
                'SELECT idUsuario FROM PARTIDAS WHERE idPartida = ?
                FOR UPDATE'
            );
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $partida = $resultado->fetch_assoc();

            if ($partida === null) {
                throw new RuntimeException('Partida no encontrada');
            }

            // Actualizar los campos de la partida y reemplazar su estado guardado.
            $consulta = $this->conexion->prepare(
                'UPDATE PARTIDAS
                        SET fecha = ?, modo_inicio = ?
                        WHERE idPartida = ?'
            );
            $consulta->bind_param("ssi", $datos['fecha'], $datos['modo_inicio'], $idPartida);
            $consulta->execute();

            $this->borrarEstado($idPartida);

            $this->guardarEstado($idPartida, $partida['idUsuario'], $estado);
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

            $this->conexion->commit();

            return $idPartida;

        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Guardamos el mapa completo y comprobamos si quedan regiones por terminar.
    public function guardarPartida($idPartida, $idUsuario, $juego)
    {
        $estadoJuego = json_encode($juego, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $estado = "finalizada";

        foreach ($juego["regiones"] as $region) {
            if ($region["estado"] != "completada") {
                $estado = "en_curso";
                break;
            }
        }

        $consulta = $this->conexion->prepare(
            "UPDATE PARTIDAS SET
                    estado_juego = ?,
                    ultimo_guardado = NOW(),
                    estado = ?
            WHERE idPartida = ? AND idUsuario = ?"
        );
        $consulta->bind_param("ssii", $estadoJuego, $estado, $idPartida, $idUsuario);

        return $consulta->execute();
    }

    // Los nombres de las tablas proceden de la lista fija del modelo.
    private function borrarEstado($idPartida)
    {
        foreach (array_keys($this->tablas) as $tabla) {
            $consulta = $this->conexion->prepare("DELETE FROM $tabla WHERE idPartida = ?");
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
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
