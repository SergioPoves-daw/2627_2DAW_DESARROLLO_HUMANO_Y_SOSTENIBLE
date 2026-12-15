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

    // Agrupamos las opciones por letra para rellenar el formulario de preguntas.
    public function obtenerSolucionesLetras()
    {
        $soluciones = [];
        foreach (["A", "B", "C", "D"] as $letra) {
            try {
                $consulta = $this->conexion->prepare("SELECT * FROM SOLUCIONES WHERE opcion = ?");
                $consulta->bind_param("s", $letra);
                $consulta->execute();
                $resultado = $consulta->get_result();
                $soluciones[$letra] = $resultado->fetch_all(MYSQLI_ASSOC);
            } catch (Exception $error) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                $soluciones[$letra] = null;
            }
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
