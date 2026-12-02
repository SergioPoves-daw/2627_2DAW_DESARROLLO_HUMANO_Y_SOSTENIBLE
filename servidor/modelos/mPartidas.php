<?php

require_once __DIR__ . '/../conexionDB.php';

class mPartidas
{
    public function obtenerPartida($idPartida, $idUsuario)
    {
        // Abrir la conexión con la base de datos.
        $conexion = (new Conexion())->conectar();

        // Buscar la partida solo entre las del usuario de la sesión.
        $sql = "SELECT idPartida, fecha, modo_inicio
            FROM PARTIDAS
            WHERE idPartida = ? AND idUsuario = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('ii', $idPartida, $idUsuario);
        $consulta->execute();

        $partida = $consulta->get_result()->fetch_assoc();

        if ($partida === null) {
            return null;
        }

        // Leer el bienestar y el estado guardados en esta partida.
        $sqlRegiones = "SELECT r.idRegion, r.nombre, rp.bienestar_inicial,
                           rp.bienestar_actual, rp.estado
                    FROM REGIONES_PARTIDA rp
                    INNER JOIN REGIONES r ON r.idRegion = rp.idRegion
                    WHERE rp.idPartida = ?
                    ORDER BY r.idRegion";

        $consultaRegiones = $conexion->prepare($sqlRegiones);
        $consultaRegiones->bind_param('i', $idPartida);
        $consultaRegiones->execute();

        // Si la partida aún no tiene regiones guardadas, devuelve regiones: [].
        $partida['regiones'] = $consultaRegiones->get_result()->fetch_all(MYSQLI_ASSOC);

        return $partida;
    }

    public function actualizarPartida($idPartida, $idUsuario, $modoInicio)
    {
        $conexion = (new Conexion())->conectar();

        // El usuario solo puede modificar una partida suya.
        $sql = "UPDATE PARTIDAS
            SET modo_inicio = ?
            WHERE idPartida = ? AND idUsuario = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('sii', $modoInicio, $idPartida, $idUsuario);
        $consulta->execute();

        // Si el modo ya era el mismo, comprobar que la partida existe.
        return $consulta->affected_rows > 0
            || $this->obtenerPartida($idPartida, $idUsuario) !== null;
    }

    public function eliminarPartida($idPartida, $idUsuario)
    {
        $conexion = (new Conexion())->conectar();

        // Borrar la partida y sus datos asociados en una sola transacción.
        $conexion->begin_transaction();

        try {
            // Comprobar el propietario y bloquear la partida durante el borrado.
            $consulta = $conexion->prepare(
                'SELECT idPartida FROM PARTIDAS
             WHERE idPartida = ? AND idUsuario = ?
             FOR UPDATE'
            );
            $consulta->bind_param('ii', $idPartida, $idUsuario);
            $consulta->execute();

            if ($consulta->get_result()->fetch_assoc() === null) {
                $conexion->rollback();
                return false;
            }

            // Estas tablas tienen claves foráneas que apuntan a PARTIDAS.
            $tablas = [
                'RANKING',
                'RESULTADO',
                'DECISIONES',
                'PROBLEMAS_SORTEADOS',
                'REGIONES_PARTIDA',
            ];

            foreach ($tablas as $tabla) {
                $borrado = $conexion->prepare("DELETE FROM $tabla WHERE idPartida = ?");
                $borrado->bind_param('i', $idPartida);
                $borrado->execute();
            }

            // Borrar la fila principal después de sus datos asociados.
            $borrado = $conexion->prepare(
                'DELETE FROM PARTIDAS WHERE idPartida = ? AND idUsuario = ?'
            );
            $borrado->bind_param('ii', $idPartida, $idUsuario);
            $borrado->execute();

            $conexion->commit();
            return true;
        } catch (mysqli_sql_exception $error) {
            // Deshacer todos los borrados si falla alguna consulta.
            $conexion->rollback();
            throw $error;
        }
    }
}
