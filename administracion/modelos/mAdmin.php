<?php
    require_once __DIR__ . "/../config/conexionDB.php";

    class mAdmin {
        private $conexion;

        function __construct() {
            $this->conexion = (new Conexion())->conectar();
        }

        function validarInicio($nombre) {
            $sql = "SELECT idUsuario, es_admin, contrasena_hash FROM USUARIOS WHERE nombre_usuario = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("s", $nombre);
            $consulta->execute();
            $usuario = $consulta->get_result()->fetch_assoc();
            return $usuario;
        }
    }
?>