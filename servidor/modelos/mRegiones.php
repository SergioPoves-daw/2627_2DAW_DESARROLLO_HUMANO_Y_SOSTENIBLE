<?php

// Cargar el archivo que contiene la clase Conexion
require_once __DIR__ . '/../conexionDB.php';

class mRegiones
{
    public function obtenerRegion($idRegion)
    {
        // Abrir la conexión con la base de datos.
        $conexion = (new Conexion())->conectar();

        // Buscar una región por su ID.
        $sql = "SELECT idRegion, nombre, bienestar_inicial, contexto, imagen
            FROM REGIONES
            WHERE idRegion = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('i', $idRegion);
        $consulta->execute();

        // Devuelve una fila o null si la región no existe.
        return $consulta->get_result()->fetch_assoc();
    }

    public function actualizarRegion($idRegion, $nombre, $bienestar, $contexto, $imagen)
    {
        $conexion = (new Conexion())->conectar();

        // Cambiar la ficha de la región y el bienestar inicial de referencia.
        $sql = "UPDATE REGIONES
                SET nombre = ?, bienestar_inicial = ?, contexto = ?, imagen = ?
                WHERE idRegion = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('sdssi', $nombre, $bienestar, $contexto, $imagen, $idRegion);
        $consulta->execute();

        // Una actualización sin cambios también es válida si la región existe.
        return $consulta->affected_rows > 0
            || $this->obtenerRegion($idRegion) !== null;
    }
}
