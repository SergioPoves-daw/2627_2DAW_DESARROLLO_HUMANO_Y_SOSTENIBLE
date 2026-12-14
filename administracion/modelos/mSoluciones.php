<?php
    require_once __DIR__ . '/../config/conexionDB.php';

    class mSoluciones {
        private $conexion;

        function __construct() {
            $conectar = new Conexion();
            $this->conexion = $conectar->conectar();
        }

        function obtenerSoluciones() {
            $sql = "SELECT sc.idSolucion, r.nombre as nombreRegion, s.texto as enunciadoSolucion, puntos_min, puntos_max FROM SOLUCIONES_CONSECUENCIAS sc
                        INNER JOIN REGIONES r ON sc.idRegion = r.idRegion
                        INNER JOIN SOLUCIONES s ON sc.idSolucion = s.idSolucion";
            $res = $this->conexion->query($sql);
            $soluciones = [];

            while ($filas = $res->fetch_assoc()) {
                $soluciones[] = $filas;
            }

            return $soluciones;
        }

        function obtenerSolucion($idSolucion) {
            try {
                $sql = 'SELECT sc.idSolucion, sc.idRegion, r.nombre as nombreRegion, s.texto as enunciadoSolucion, puntos_min, puntos_max FROM SOLUCIONES_CONSECUENCIAS sc 
                        INNER JOIN REGIONES r ON sc.idRegion = r.idRegion
                        INNER JOIN SOLUCIONES s ON sc.idSolucion = s.idSolucion
                        WHERE sc.idSolucion = ' . $idSolucion . ';';
                $res = $this->conexion->query($sql);
                $datos = $res->fetch_assoc();
                return $datos;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return;
            }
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

        function obtenerSolucionesLetras() {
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

        function modificarSolucion($idRegion, $idSolucion, $solucion, $pMin, $pMax) {
            $this->conexion->begin_transaction();

            try {
                $sql = 'UPDATE SOLUCIONES_CONSECUENCIAS SET idRegion = ?, puntos_min = ?, puntos_max = ? WHERE idSolucion = ?;';
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('iiii', $idRegion, $pMin, $pMax, $idSolucion);
                $stmt->execute();

                $sql = 'UPDATE SOLUCIONES SET texto = ? WHERE idSolucion = ?;';
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('si', $solucion, $idSolucion);
                $stmt->execute();

                $this->conexion->commit();
                return true;
            }

            catch (Exception $e) {
                if ($this->conexion->errno == 4025) echo '<p>El número de resta de puntos no puede ser mayor que la suma</p>';
                else echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                $this->conexion->rollback();
                return false;
            }
        }
    }
?>