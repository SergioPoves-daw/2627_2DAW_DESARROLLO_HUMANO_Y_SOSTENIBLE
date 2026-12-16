<?php

require_once __DIR__ . '/../config/conexionDB.php';

class mSoluciones
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    // Mostramos cada consecuencia junto al nombre de su región y al texto de la respuesta.
    public function obtenerSoluciones()
    {
        $sql = "SELECT SOLUCIONES_CONSECUENCIAS.idSolucion, REGIONES.nombre AS nombreRegion,
                SOLUCIONES.texto AS enunciadoSolucion, puntos_min, puntos_max
                FROM SOLUCIONES_CONSECUENCIAS
                INNER JOIN REGIONES ON SOLUCIONES_CONSECUENCIAS.idRegion = REGIONES.idRegion
                INNER JOIN SOLUCIONES ON SOLUCIONES_CONSECUENCIAS.idSolucion = SOLUCIONES.idSolucion";

        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Buscamos los datos que necesita el formulario de edición.
    public function obtenerSolucion($idSolucion)
    {
        try {
            $sql = "SELECT SOLUCIONES_CONSECUENCIAS.idSolucion, SOLUCIONES_CONSECUENCIAS.idRegion,
                    REGIONES.nombre AS nombreRegion, SOLUCIONES.texto AS enunciadoSolucion,
                    puntos_min, puntos_max
                    FROM SOLUCIONES_CONSECUENCIAS
                    INNER JOIN REGIONES ON SOLUCIONES_CONSECUENCIAS.idRegion = REGIONES.idRegion
                    INNER JOIN SOLUCIONES ON SOLUCIONES_CONSECUENCIAS.idSolucion = SOLUCIONES.idSolucion
                    WHERE SOLUCIONES_CONSECUENCIAS.idSolucion = ?";

            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("i", $idSolucion);
            $consulta->execute();
            $resultado = $consulta->get_result();
            return $resultado->fetch_assoc();
        } catch (Exception $error) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            return null;
        }
    }

    // Obtenemos las soluciones con sus puntos y las agrupamos por letra.
    public function obtenerSolucionesLetras()
    {
        $soluciones = [];

        $sql = "SELECT SOLUCIONES.idSolucion,
                    SOLUCIONES.idProblema,
                    SOLUCIONES.opcion,
                    SOLUCIONES.texto,
                    SOLUCIONES_CONSECUENCIAS.puntos_min,
                    SOLUCIONES_CONSECUENCIAS.puntos_max
                FROM SOLUCIONES
                INNER JOIN PROBLEMAS
                    ON SOLUCIONES.idProblema = PROBLEMAS.idProblema
                LEFT JOIN SOLUCIONES_CONSECUENCIAS
                    ON SOLUCIONES.idSolucion = SOLUCIONES_CONSECUENCIAS.idSolucion
                    AND PROBLEMAS.idRegion = SOLUCIONES_CONSECUENCIAS.idRegion";

        $resultado = $this->conexion->query($sql);

        while ($fila = $resultado->fetch_assoc()) {
            $letra = $fila["opcion"];
            $soluciones[$letra][] = $fila;
        }

        return $soluciones;
    }

    // Actualizamos la consecuencia y el texto en la misma transacción.
    public function modificarSolucion($idRegion, $idSolucion, $solucion, $pMin, $pMax)
    {
        $this->conexion->begin_transaction();

        try {
            $sql = 'UPDATE SOLUCIONES_CONSECUENCIAS
                    SET idRegion = ?, puntos_min = ?, puntos_max = ?
                    WHERE idSolucion = ?;';
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param('iiii', $idRegion, $pMin, $pMax, $idSolucion);
            $consulta->execute();

            $sql = 'UPDATE SOLUCIONES
                    SET texto = ?
                    WHERE idSolucion = ?;';
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param('si', $solucion, $idSolucion);
            $consulta->execute();

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            if ($this->conexion->errno == 4025) {
                echo '<p>El número de resta de puntos no puede ser mayor que la suma</p>';
            } else {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            }
            $this->conexion->rollback();
            return false;
        }
    }
}
