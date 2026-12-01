<?php

require_once __DIR__ . '/../conexionDB.php';

class mPartidas
{
    public function obtenerPartidas($idUsuario)
    {
        // Abrir la conexión con la base de datos.
        $objetoConexion = new Conexion();
        $conexion = $objetoConexion->conectar();

        // Unir cada partida con el usuario al que pertenece.
        $sql = "SELECT p.idPartida, p.fecha, p.modo_inicio, u.nombre_usuario
                FROM PARTIDAS p
                INNER JOIN USUARIOS u ON p.idUsuario = u.idUsuario
                WHERE p.idUsuario = ?
                ORDER BY p.fecha DESC, p.idPartida DESC";

        // Colocar el ID del usuario en lugar del signo ?.
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('i', $idUsuario);
        $consulta->execute();

        // Guardar cada fila en el array de partidas.
        $resultado = $consulta->get_result();
        $partidas = [];

        while ($fila = $resultado->fetch_assoc()) {
            $partidas[] = $fila;
        }

        return $partidas;
    }
}
