<?php
    require_once __DIR__ . "/../config/conexionDB.php";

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
                    WHERE P.idProblema = ?;";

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
                $sql = "INSERT INTO PROBLEMAS(idRegion, enunciado) VALUES (?, ?);";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('is', $idRegion, $enunciado);
                $stmt->execute();

                $idProblema = $this->conexion->insert_id;

                // Vincular la solución al problema (SOLUCIONES)
                foreach ($opciones as $letra => $solucion) {
                    $sql = "INSERT INTO SOLUCIONES(opcion, texto, idProblema) VALUES (?, ?, ?);";
                    $stmt = $this->conexion->prepare($sql);
                    $stmt->bind_param('ssi', $letra, $solucion, $idProblema);
                    $stmt->execute();

                    $idSolucion = $this->conexion->insert_id;

                    $sql = "INSERT INTO SOLUCIONES_CONSECUENCIAS(idRegion, idSolucion, puntos_min, puntos_max) VALUES (?, ?, ?, ?);";
                    $stmt = $this->conexion->prepare($sql);
                    $pMin = 0; // Puntos mínimos por defecto
                    $pMax = 0; // Puntos máximos por defecto
                    $stmt->bind_param('iiii', $idRegion, $idSolucion, $pMin, $pMax);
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

        function modificarProblema($idProblema, $idRegion, $enunciado, $opciones, $idSoluciones) {
            $this->conexion->begin_transaction();

            try {
                // Obtener región anterior, para posteriormente saber si necesito modificar SOLUCIONES_CONSECUENCIAS 
                // si no coinciden la región anterior y la nueva seleccionada
                $sql = "SELECT idRegion FROM PROBLEMAS WHERE idProblema = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('i', $idProblema);
                $stmt->execute();

                $resultado = $stmt->get_result(); // Obtener los datos
                $problemaAnterior = $resultado->fetch_assoc();
                $idRegionAnterior = $problemaAnterior["idRegion"]; // Obtener región del problema

                // Modificar problema
                $sql = "UPDATE PROBLEMAS SET idRegion = ?, enunciado = ? WHERE idProblema = ?;";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('isi', $idRegion, $enunciado, $idProblema);
                $stmt->execute();

                // Modificar las soluciones
                foreach ($opciones as $letra => $solucion) {
                    $idSolucion = $idSoluciones[$letra]; // Guarda el id de la solución según la letra que coincide

                    // Modificar la solución (texto)
                    $sql = "UPDATE SOLUCIONES SET texto = ? WHERE idSolucion = ? AND idProblema = ?;";
                    $stmt = $this->conexion->prepare($sql);
                    $stmt->bind_param('sii', $solucion, $idSolucion, $idProblema);
                    $stmt->execute();

                    if ($idRegionAnterior != $idRegion) {
                        // Modificar la región de la solución si ha sido cambiada. Los puntos se mantienen, se modifican en la gestión de soluciones
                        $sql = "UPDATE SOLUCIONES_CONSECUENCIAS SET idRegion = ? WHERE idRegion = ? AND idSolucion = ?";

                        $stmt = $this->conexion->prepare($sql);
                        $stmt->bind_param('iii', $idRegion, $idRegionAnterior, $idSolucion);
                        $stmt->execute();
                    }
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

        function eliminarProblema($idProblema) {
            $datosProblema = $this->obtenerProblema($idProblema);
            $idSoluciones = $datosProblema["soluciones"];
            
            try {
                // Eliminar las soluciones junto a sus puntos de consecuencia
                $sql = "DELETE FROM SOLUCIONES_CONSECUENCIAS WHERE idSolucion = ?";

                foreach ($idSoluciones as $idSolucion) {
                    $stmt = $this->conexion->prepare($sql);
                    $stmt->bind_param('i', $idSolucion);
                    $stmt->execute();
                }

                // Eliminar problemas
                $sql = "DELETE FROM PROBLEMAS WHERE idProblema = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('i', $idProblema);
                $stmt->execute();

                $sql = "DELETE FROM SOLUCIONES WHERE idProblema = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('i', $idProblema);
                $stmt->execute();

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