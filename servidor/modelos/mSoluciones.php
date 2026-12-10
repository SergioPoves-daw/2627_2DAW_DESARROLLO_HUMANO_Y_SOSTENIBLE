<?php
    require_once __DIR__ . '/../conexionDB.php';

    class mSoluciones {
        private $conexion;

        function __construct() {
            $conectar = new Conexion();
            $this->conexion = $conectar->conectar();
        }

        function obtenerSolucionesA() {
            try {
                $sql = "SELECT * FROM SOLUCIONES WHERE opcion = 'A'";
                $res = $this->conexion->query($sql);
                $solA = [];

                while ($filas = $res->fetch_assoc()) {
                    $solA[] = $filas;
                }

                return $solA;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
        }

        function obtenerSolucionesB() {
            try {
                $sql = "SELECT * FROM SOLUCIONES WHERE opcion = 'B'";
                $res = $this->conexion->query($sql);
                $solB = [];

                while ($filas = $res->fetch_assoc()) {
                    $solB[] = $filas;
                }

                return $solB;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
        }

        function obtenerSolucionesC() {
            try {
                $sql = "SELECT * FROM SOLUCIONES WHERE opcion = 'C'";
                $res = $this->conexion->query($sql);
                $solC = [];

                while ($filas = $res->fetch_assoc()) {
                    $solC[] = $filas;
                }

                return $solC;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
        }

        function obtenerSolucionesD() {
            try {
                $sql = "SELECT * FROM SOLUCIONES WHERE opcion = 'D'";
                $res = $this->conexion->query($sql);
                $solD = [];

                while ($filas = $res->fetch_assoc()) {
                    $solD[] = $filas;
                }

                return $solD;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
        }

        function obtenerSolucionesGeneral() {
            try {
                $soluciones = [
                    "A" => $this->obtenerSolucionesA(),
                    "B" => $this->obtenerSolucionesB(),
                    "C" => $this->obtenerSolucionesC(),
                    "D" => $this->obtenerSolucionesD()
                ];

                return $soluciones;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
        }
    }
?>