<?php

require_once __DIR__ . "/../config/conexionDB.php";

class mAdmin
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // Buscamos la cuenta para comprobar la contraseña y el rol en el controlador.
    public function validarInicio($nombre)
    {
        $sql = "SELECT idUsuario, es_admin, contrasena_hash
                FROM USUARIOS
                WHERE nombre_usuario = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("s", $nombre);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $usuario = $resultado->fetch_assoc();
        return $usuario;
    }
}
