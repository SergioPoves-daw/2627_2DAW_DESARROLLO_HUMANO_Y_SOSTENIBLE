<?php

require_once __DIR__ . '/../config/conexionDB.php';

class mPartidas
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // Tablas que forman el estado de una partida y campos editables de cada una.
    private $tablas = [
        'REGIONES_PARTIDA' => ['idRegion', 'bienestar_inicial', 'bienestar_actual', 'estado'],
        'PROBLEMAS_SORTEADOS' => ['idProblema'],
        'DECISIONES' => ['idProblema', 'idSolucion'],
        'RESULTADO' => ['idRegion', 'idSolucion'],
        'RANKING' => ['bienestar_global', 'duracion_seg', 'fecha_actualizacion'],
    ];

    public function obtenerTablas()
    {
        return $this->tablas;
    }

    public function listar($idUsuario = null)
    {
        $sql = 'SELECT p.*, u.nombre_usuario FROM PARTIDAS p
                JOIN USUARIOS u ON u.idUsuario = p.idUsuario';
        $orden = ' ORDER BY p.fecha DESC, p.idPartida DESC';
        if ($idUsuario === null) {
            return $this->conexion->query($sql . $orden)->fetch_all(MYSQLI_ASSOC);
        }

        $consulta = $this->conexion->prepare($sql . ' WHERE p.idUsuario = ?' . $orden);
        $consulta->bind_param("i", $idUsuario);
        $consulta->execute();
        return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    }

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
        $partida = $consulta->get_result()->fetch_assoc();

        // Sin una fila principal, no hay datos asociados que leer.
        if ($partida === null) {
            return null;
        }

        return $this->leerEstado($partida);
    }

    public function listarCompletas()
    {

        // La vista de pruebas recoge también las filas de las tablas asociadas.
        $partidas = $this->listar();
        foreach ($partidas as &$partida) {
            $partida = $this->leerEstado($partida);
        }

        return $partidas;
    }

    public function modificar($idPartida, $datos, $estado)
    {
        $this->conexion->begin_transaction();

        try {
            // Bloquear la partida para hacer todos los cambios juntos.
            $consulta = $this->conexion->prepare(
                'SELECT idUsuario FROM PARTIDAS WHERE idPartida = ? FOR UPDATE'
            );
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            $partida = $consulta->get_result()->fetch_assoc();

            if ($partida === null) {
                throw new RuntimeException('Partida no encontrada');
            }

            // Actualizar los campos de la partida y reemplazar su estado guardado.
            $consulta = $this->conexion->prepare(
                'UPDATE PARTIDAS SET fecha = ?, modo_inicio = ? WHERE idPartida = ?'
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

    public function eliminarPartida($idPartida)
    {
        $this->conexion->begin_transaction();

        try {
            // Bloquear la partida antes de borrar su progreso.
            $consulta = $this->conexion->prepare(
                'SELECT idPartida FROM PARTIDAS WHERE idPartida = ? FOR UPDATE'
            );
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
            if ($consulta->get_result()->fetch_assoc() === null) {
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

    private function borrarEstado($idPartida)
    {
        foreach (array_keys($this->tablas) as $tabla) {
            $consulta = $this->conexion->prepare("DELETE FROM $tabla WHERE idPartida = ?");
            $consulta->bind_param("i", $idPartida);
            $consulta->execute();
        }
    }

    private function leerEstado($partida)
    {
        foreach (array_keys($this->tablas) as $tabla) {
            $consulta = $this->conexion->prepare("SELECT * FROM $tabla WHERE idPartida = ?");
            $consulta->bind_param("i", $partida['idPartida']);
            $consulta->execute();
            $partida[$tabla] = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        return $partida;
    }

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

        $sql = "INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema) VALUES (?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["PROBLEMAS_SORTEADOS"] as $fila) {
            $consulta->bind_param("ii", $idPartida, $fila["idProblema"]);
            $consulta->execute();
        }

        // Guardar las decisiones y sus resultados.
        $sql = "INSERT INTO DECISIONES (idPartida, idProblema, idSolucion) VALUES (?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        foreach ($estado["DECISIONES"] as $fila) {
            $consulta->bind_param("iii", $idPartida, $fila["idProblema"], $fila["idSolucion"]);
            $consulta->execute();
        }

        $sql = "INSERT INTO RESULTADO (idPartida, idRegion, idSolucion) VALUES (?, ?, ?)";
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
    public function crearPartida($idUsuario, $juego)
    {
        $this->conexion->begin_transaction();

        try {
            $consulta = $this->conexion->prepare(
                "SELECT idUsuario FROM USUARIOS
                WHERE idUsuario = ? FOR UPDATE"
            );

            $consulta->bind_param("i", $idUsuario);
            $consulta->execute();

            if ($consulta->get_result()->num_rows == 0) {
                throw new Exception("El usuario no existe.");
            }

            $consulta = $this->conexion->prepare(
                "SELECT ranura FROM PARTIDAS
                WHERE idUsuario = ? ORDER BY ranura"
            );

            $consulta->bind_param("i", $idUsuario);
            $consulta->execute();

            $resultado = $consulta->get_result();

            $ocupadas = [];

            while ($fila = $resultado->fetch_assoc()) {
                $ocupadas[] = (int) $fila["ranura"];
            }

            $ranura = 0;

            for ($i = 1; $i <= 4; $i++) {
                if (!in_array($i, $ocupadas)) {
                    $ranura = $i;
                    break;
                }
            }

            if ($ranura == 0) {
                $this->conexion->rollback();
                return false;
            }

            $estadoJuego = json_encode($juego, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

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
}
