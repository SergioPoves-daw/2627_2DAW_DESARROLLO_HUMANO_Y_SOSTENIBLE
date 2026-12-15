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
                ORDER BY RANKING.bienestar_global DESC, RANKING.duracion_seg, RANKING.idUsuario';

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
