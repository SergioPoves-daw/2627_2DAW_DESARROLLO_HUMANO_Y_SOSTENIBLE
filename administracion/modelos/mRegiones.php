<?php

require_once __DIR__ . '/../config/conexionDB.php';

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

        // Leer todas las columnas para el listado de regiones.
        return $this->conexion->query('SELECT * FROM REGIONES ORDER BY idRegion')
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId($idRegion)
    {
        $consulta = $this->conexion->prepare('SELECT * FROM REGIONES WHERE idRegion = ?');
        $consulta->bind_param("i", $idRegion);
        $consulta->execute();
        return $consulta->get_result()->fetch_assoc();
    }

    public function modificar($idRegion, $datos)
    {

        // Modificar la ficha de REGIONES usando su ID.
        $consulta = $this->conexion->prepare(
            'UPDATE REGIONES SET nombre = ?, bienestar_inicial = ?, contexto = ?, imagen = ?
             WHERE idRegion = ?'
        );
        $imagen = $datos["imagen"];
        if ($imagen === "") {
            $imagen = null;
        }

        $consulta->bind_param("sdssi", $datos["nombre"], $datos["bienestar_inicial"],
            $datos["contexto"], $imagen, $idRegion);
        $consulta->execute();
    }
}
