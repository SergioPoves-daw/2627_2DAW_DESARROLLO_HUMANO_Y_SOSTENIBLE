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
                        P.idProblema,
                        P.idRegion,
                        P.enunciado,
                        S.opcion,
                        S.idSolucion,
                        S.texto
                    FROM PROBLEMAS P
                    LEFT JOIN SOLUCIONES S ON P.idProblema = S.idProblema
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
    }
?>