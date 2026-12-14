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

    public function listar()
    {
        return $this->conexion->query(
            'SELECT r.*, u.nombre_usuario FROM RANKING r JOIN USUARIOS u ON u.idUsuario = r.idUsuario
             ORDER BY r.bienestar_global DESC, r.duracion_seg, r.idUsuario'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function borrar($idPartida)
    {

        // Quitar la entrada del ranking y conservar la partida.
        $consulta = $this->conexion->prepare('DELETE FROM RANKING WHERE idPartida = ?');
        $consulta->bind_param("i", $idPartida);
        $consulta->execute();
    }
}
