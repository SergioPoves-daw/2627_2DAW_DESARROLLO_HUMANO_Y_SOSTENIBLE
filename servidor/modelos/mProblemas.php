<?php
    require_once "conexionDB.php";

    class mProblemas {
        private $conexion;

        function __construct() {
            $conectar = new Conexion();
            $this->conexion = $conectar->conectar();
        }

        function obtenerProblemas() {
            try {
                $sql = "SELECT * FROM problemas";
                $res = $this->conexion->query($sql);
                $problemas = [];
                
                while ($fila = $res->fetch_assoc()) {
                    $problemas[] = $fila;
                }

                return $problemas;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            }
        }

        function obtenerProblema($id) {
            $sql = "SELECT * FROM problemas WHERE idProblema = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        }
    }
?>