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

    // Modificamos la pregunta, sus soluciones y sus puntos.
    public function modificarProblema($idProblema, $idRegion, $enunciado, $opciones, $puntosMin, $puntosMax)
    {
        $this->conexion->begin_transaction();

        try {
            // Obtenemos la región anterior de la pregunta.
            $sql = "SELECT idRegion FROM PROBLEMAS
                    WHERE idProblema = ? FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("i", $idProblema);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $problemaAnterior = $resultado->fetch_assoc();

            if ($problemaAnterior === null) {
                $this->conexion->rollback();
                return false;
            }

            $idRegionAnterior = $problemaAnterior["idRegion"];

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
            return false;
        }
    }

    // Quitamos las consecuencias asociadas antes de eliminar el problema.
    public function eliminarProblema($idProblema)
    {
        $datosProblema = $this->obtenerProblema($idProblema);
        $idSoluciones = $datosProblema["soluciones"];

        try {
            $sql = "DELETE FROM SOLUCIONES_CONSECUENCIAS WHERE idSolucion = ?";

            foreach ($idSoluciones as $idSolucion) {
                $consulta = $this->conexion->prepare($sql);
                $consulta->bind_param('i', $idSolucion);
                $consulta->execute();
            }

            $sql = "DELETE FROM PROBLEMAS WHERE idProblema = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param('i', $idProblema);
            $consulta->execute();

            $sql = "DELETE FROM SOLUCIONES WHERE idProblema = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param('i', $idProblema);
            $consulta->execute();

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            $this->conexion->rollback();
            return false;
        }
    }
}
