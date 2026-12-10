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
                $sql = "SELECT * FROM PROBLEMAS";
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
            $sql = "SELECT 
                        P.idProblema, -- idProblema de la tabla PROBLEMAS
                        P.idRegion,   -- idRegion de la tabla PROBLEMAS (Región perteneciente al problema)
                        P.enunciado,  -- Enunciado del problema de PROBLEMAS
                        S.opcion,     -- Letra de la opción de una solución de SOLUCIONES
                        S.idSolucion, -- idSolucion de la solución que coincide de SOLUCIONES
                        S.texto       -- Enunciado de la solución de SOLUCIONES
                    FROM PROBLEMAS P
                    INNER JOIN SOLUCIONES S ON P.idProblema = S.idProblema
                    WHERE P.idProblema = ?";

            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $res = $stmt->get_result();

            $problema = [
                "soluciones" => []
            ];

            while ($fila = $res->fetch_assoc()) {
                $problema["idProblema"] = $fila["idProblema"];
                $problema["idRegion"] = $fila["idRegion"];
                $problema["enunciado"] = $fila["enunciado"];

                if ($fila["idSolucion"] != null) {
                    $problema["soluciones"][$fila["opcion"]] = $fila["idSolucion"];
                }
            }

            return $problema;
        }

        function altaProblema($idRegion, $enunciado, $idOpcA, $idOpcB, $idOpcC, $idOpcD) {
            $this->conexion->begin_transaction();

            try {
                // Guardar el problema (PROBLEMAS)
                $sql = "INSERT INTO PROBLEMAS VALUES (?, ?)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('is', $idRegion, $enunciado);
                $stmt->execute();

                // Vincular la solución al problema (SOLUCIONES)
                $sql = "INSERT INTO SOLUCIONES VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($sql);
                
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }
    }
?>