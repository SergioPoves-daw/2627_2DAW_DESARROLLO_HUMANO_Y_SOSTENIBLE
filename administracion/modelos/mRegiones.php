<?php

require_once __DIR__ . "/../config/conexionDB.php";

class mRegiones
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // Devolvemos las regiones en el orden de sus identificadores.
    public function listar()
    {
        $consulta = $this->conexion->query("SELECT * FROM REGIONES ORDER BY idRegion");

        return $consulta->fetch_all(MYSQLI_ASSOC);
    }

    // Buscamos la región seleccionada en el panel o en la guía.
    public function buscarPorId($idRegion)
    {
        $consulta = $this->conexion->prepare(
            "SELECT * FROM REGIONES WHERE idRegion = ?"
        );
        $consulta->bind_param("i", $idRegion);
        $consulta->execute();

        $resultado = $consulta->get_result();
        return $resultado->fetch_assoc();
    }

    // Actualizamos los datos editables sin cambiar las banderas.
    public function modificar($idRegion, $nombre, $bienestar, $contexto)
    {
        $consulta = $this->conexion->prepare(
            "UPDATE REGIONES SET
                    nombre = ?,
                    bienestar_inicial = ?,
                    contexto = ?
            WHERE idRegion = ?"
        );
        $consulta->bind_param(
            "sdsi",
            $nombre,
            $bienestar,
            $contexto,
            $idRegion
        );

        return $consulta->execute();
    }
}
