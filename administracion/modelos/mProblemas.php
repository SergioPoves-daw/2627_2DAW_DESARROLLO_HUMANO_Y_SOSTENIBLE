<?php

require_once __DIR__ . "/../config/conexionDB.php";

class mProblemas
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // Cargamos el listado de preguntas del panel.
    public function obtenerProblemas()
    {
        try {
            $sql = "SELECT * FROM PROBLEMAS";
            $resultado = $this->conexion->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
        }
    }

    // Agrupamos los identificadores de las respuestas por letra.
    public function obtenerProblema($id)
    {
        $sql = "SELECT PROBLEMAS.idProblema, PROBLEMAS.idRegion, PROBLEMAS.enunciado,
                       SOLUCIONES.opcion, SOLUCIONES.idSolucion
                FROM PROBLEMAS
                INNER JOIN SOLUCIONES ON PROBLEMAS.idProblema = SOLUCIONES.idProblema
                WHERE PROBLEMAS.idProblema = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("i", $id);
        $consulta->execute();

        $resultado = $consulta->get_result();

        $problema = [
            "soluciones" => []
        ];

        while ($fila = $resultado->fetch_assoc()) {
            $problema["idProblema"] = $fila["idProblema"];
            $problema["idRegion"] = $fila["idRegion"];
            $problema["enunciado"] = $fila["enunciado"];

            if ($fila["idSolucion"] != null) {
                $problema["soluciones"][$fila["opcion"]] = $fila["idSolucion"];
            }
        }

        return $problema;
    }

    // Guardamos la pregunta, sus opciones y sus consecuencias iniciales.
    public function altaProblema($idRegion, $enunciado, $opciones, $puntosMin, $puntosMax)
    {
        $this->conexion->begin_transaction();

        try {
            $sql = "INSERT INTO PROBLEMAS (idRegion, enunciado)
                    VALUES (?, ?);";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param('is', $idRegion, $enunciado);
            $consulta->execute();

            $idProblema = $this->conexion->insert_id;

            foreach ($opciones as $letra => $solucion) {
                $sql = "INSERT INTO SOLUCIONES (opcion, texto, idProblema)
                        VALUES (?, ?, ?);";
                $consulta = $this->conexion->prepare($sql);
                $consulta->bind_param('ssi', $letra, $solucion, $idProblema);
                $consulta->execute();

                $idSolucion = $this->conexion->insert_id;

                $sql = "INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
                        VALUES (?, ?, ?, ?);";
                $consulta = $this->conexion->prepare($sql);
                $pMin = $puntosMin[$letra];
                $pMax = $puntosMax[$letra];
                $consulta->bind_param('iiii', $idRegion, $idSolucion, $pMin, $pMax);
                $consulta->execute();
            }

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            $this->conexion->rollback();
            return false;
        }
    }

    // Al mover o borrar, reservamos las otras cuatro preguntas con respuestas
    // hasta el final de la transacción para que dos cambios no dejen la región incompleta.
    private function comprobarRegion($idProblema, $destino = null)
    {
        $consulta = $this->conexion->prepare("SELECT idRegion FROM PROBLEMAS WHERE idProblema = ? FOR UPDATE");
        $consulta->bind_param("i", $idProblema);
        $consulta->execute();
        $problema = $consulta->get_result()->fetch_assoc();
        if (!$problema) {
            return null;
        }

        $origen = (int) $problema["idRegion"];
        if ($origen !== $destino) {
            $sql = "SELECT p.idProblema FROM PROBLEMAS p
                    WHERE p.idRegion = ? AND p.idProblema <> ?
                    AND EXISTS (SELECT 1 FROM SOLUCIONES s WHERE s.idProblema = p.idProblema)
                    LIMIT 4 FOR UPDATE";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("ii", $origen, $idProblema);
            $consulta->execute();
            if ($consulta->get_result()->num_rows < 4) {
                throw new DomainException("La región debe conservar al menos cuatro preguntas con respuestas.");
            }
        }
        return $origen;
    }

    // Modificamos la pregunta, sus soluciones y sus puntos.
    public function modificarProblema($idProblema, $idRegion, $enunciado, $opciones, $puntosMin, $puntosMax)
    {
        $this->conexion->begin_transaction();

        try {
            $idRegionAnterior = $this->comprobarRegion($idProblema, $idRegion);
            if ($idRegionAnterior === null) {
                $this->conexion->rollback();
                return false;
            }

            // Actualizamos la pregunta.
            $sql = "UPDATE PROBLEMAS
                    SET idRegion = ?, enunciado = ?
                    WHERE idProblema = ?";

            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("isi", $idRegion, $enunciado, $idProblema);
            $consulta->execute();

            // Obtenemos los identificadores de las soluciones.
            $sql = "SELECT idSolucion, opcion
                    FROM SOLUCIONES
                    WHERE idProblema = ? FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("i", $idProblema);
            $consulta->execute();

            $resultado = $consulta->get_result();

            $idSoluciones = [];

            while ($fila = $resultado->fetch_assoc()) {
                $letra = $fila["opcion"];
                $idSoluciones[$letra] = $fila["idSolucion"];
            }

            // Recorremos las cuatro soluciones.
            foreach ($opciones as $letra => $solucion) {

                if (!isset($idSoluciones[$letra])) {
                    $this->conexion->rollback();
                    return false;
                }

                $idSolucion = $idSoluciones[$letra];
                $pMin = $puntosMin[$letra];
                $pMax = $puntosMax[$letra];

                // Actualizamos el texto de la solución.
                $sql = "UPDATE SOLUCIONES
                        SET texto = ?
                        WHERE idSolucion = ? AND idProblema = ?";

                $consulta = $this->conexion->prepare($sql);
                $consulta->bind_param("sii", $solucion, $idSolucion, $idProblema);
                $consulta->execute();

                // Comprobamos si existe la consecuencia de la región original.
                $sql = "SELECT idSolucion
                        FROM SOLUCIONES_CONSECUENCIAS
                        WHERE idSolucion = ? AND idRegion = ?
                        FOR UPDATE";

                $consulta = $this->conexion->prepare($sql);
                $consulta->bind_param("ii", $idSolucion, $idRegionAnterior);
                $consulta->execute();

                $resultado = $consulta->get_result();

                if ($resultado->num_rows > 0) {

                    // Actualizamos la región y los puntos.
                    $sql = "UPDATE SOLUCIONES_CONSECUENCIAS
                            SET idRegion = ?, puntos_min = ?, puntos_max = ?
                            WHERE idSolucion = ? AND idRegion = ?";

                    $consulta = $this->conexion->prepare($sql);

                    $consulta->bind_param(
                        "iiiii",
                        $idRegion,
                        $pMin,
                        $pMax,
                        $idSolucion,
                        $idRegionAnterior
                    );

                    $consulta->execute();

                } else {

                    // Creamos la consecuencia si todavía no existe.
                    $sql = "INSERT INTO SOLUCIONES_CONSECUENCIAS
                            (idRegion, idSolucion, puntos_min, puntos_max)
                            VALUES (?, ?, ?, ?)";

                    $consulta = $this->conexion->prepare($sql);

                    $consulta->bind_param(
                        "iiii",
                        $idRegion,
                        $idSolucion,
                        $pMin,
                        $pMax
                    );

                    $consulta->execute();
                }
            }

            $this->conexion->commit();
            return true;

        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    // Las claves foráneas eliminan en cascada las soluciones y sus consecuencias.
    public function eliminarProblema($idProblema)
    {
        $this->conexion->begin_transaction();

        try {
            if ($this->comprobarRegion($idProblema) === null) {
                $this->conexion->rollback();
                return false;
            }
            $consulta = $this->conexion->prepare("DELETE FROM PROBLEMAS WHERE idProblema = ?");
            $consulta->bind_param('i', $idProblema);
            $consulta->execute();

            $this->conexion->commit();
            return true;
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }
}
