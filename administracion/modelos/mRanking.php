<?php

require_once __DIR__ . '/../config/conexionDB.php';

class mRanking
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // En caso de empate, ordenamos por duración y después por usuario.
    public function listar()
    {
        $sql = 'SELECT RANKING.*, USUARIOS.nombre_usuario
                FROM RANKING
                JOIN USUARIOS ON USUARIOS.idUsuario = RANKING.idUsuario
                ORDER BY RANKING.bienestar_global DESC,
                RANKING.duracion_seg IS NULL ASC,
                RANKING.duracion_seg ASC,
                RANKING.idUsuario ASC';

        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
    // Obtenemos los tres mejores jugadores para el menú principal.
    public function obtenerTopTres()
    {
        $sql = "SELECT USUARIOS.nombre_usuario,
                    RANKING.bienestar_global,
                    RANKING.fecha_actualizacion
                FROM RANKING
                INNER JOIN USUARIOS
                    ON RANKING.idUsuario = USUARIOS.idUsuario
                INNER JOIN PARTIDAS
                    ON RANKING.idPartida = PARTIDAS.idPartida
                    AND RANKING.idUsuario = PARTIDAS.idUsuario
                WHERE PARTIDAS.estado = 'finalizada'
                ORDER BY RANKING.bienestar_global DESC,
                RANKING.duracion_seg IS NULL ASC,
                RANKING.duracion_seg ASC,
                RANKING.idUsuario ASC
                LIMIT 3";

        $resultado = $this->conexion->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
    // Obtenemos la clasificación completa de los jugadores.
    public function obtenerRankingCompleto()
    {
        $sql = "SELECT USUARIOS.nombre_usuario,
                    RANKING.idUsuario,
                    RANKING.bienestar_global,
                    RANKING.duracion_seg,
                    RANKING.fecha_actualizacion
                FROM RANKING
                INNER JOIN USUARIOS
                    ON RANKING.idUsuario = USUARIOS.idUsuario
                INNER JOIN PARTIDAS
                    ON RANKING.idPartida = PARTIDAS.idPartida
                    AND RANKING.idUsuario = PARTIDAS.idUsuario
                WHERE PARTIDAS.estado = 'finalizada'
                ORDER BY RANKING.bienestar_global DESC,
                RANKING.duracion_seg IS NULL ASC,
                RANKING.duracion_seg ASC,
                RANKING.idUsuario ASC";

        $resultado = $this->conexion->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function borrar($idPartida)
    {
        // Quitar la entrada del ranking y conservar la partida.
        $consulta = $this->conexion->prepare('DELETE FROM RANKING WHERE idPartida = ?');
        $consulta->bind_param("i", $idPartida);
        $consulta->execute();
    }
}
