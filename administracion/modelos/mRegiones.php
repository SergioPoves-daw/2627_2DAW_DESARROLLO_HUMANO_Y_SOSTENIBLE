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


    public function listar()
    {
        $consulta = $this->conexion->query("SELECT * FROM REGIONES ORDER BY idRegion");

        return $consulta->fetch_all(MYSQLI_ASSOC);
    }


    public function buscarPorId($idRegion)
    {
        $consulta = $this->conexion->prepare(
            "SELECT * FROM REGIONES WHERE idRegion = ?"
        );

        $consulta->bind_param("i", $idRegion);

        $consulta->execute();

        return $consulta->get_result()->fetch_assoc();
    }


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