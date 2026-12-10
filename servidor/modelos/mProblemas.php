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
                $problema["idProblema"] = $fila["idProblema"]; // Obtener el problema
                $problema["idRegion"] = $fila["idRegion"];     // Obtener región perteneciente
                $problema["enunciado"] = $fila["enunciado"];   // Obtener enunciado del problema

                if ($fila["idSolucion"] != null) {
                    // Si existe una solución, obtener el id de esta y asignarlo a su letra perteneciente
                    $problema["soluciones"][$fila["opcion"]] = $fila["idSolucion"];
                }
            }

            return $problema;
        }

        function altaProblema($idRegion, $enunciado, $opciones) {
            $this->conexion->begin_transaction();

            try {
                // Guardar el problema (PROBLEMAS)
                $sql = "INSERT INTO PROBLEMAS(idRegion, enunciado) VALUES (?, ?)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('is', $idRegion, $enunciado);
                $stmt->execute();

                $idProblema = $this->conexion->insert_id;

                // Vincular la solución al problema (SOLUCIONES)
                foreach ($opciones as $letra => $solucion) {
                    $sql = "INSERT INTO SOLUCIONES(opcion, texto, idProblema) VALUES (?, ?, ?)";
                    $stmt = $this->conexion->prepare($sql);
                    $stmt->bind_param('ssi', $letra, $solucion, $idProblema);
                    $stmt->execute();
                }
                $this->conexion->commit();
                return true;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                $this->conexion->rollback();
                return false;
            }
        }
    }
?>