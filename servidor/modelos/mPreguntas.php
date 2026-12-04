<?php

require_once __DIR__ . '/../conexionDB.php';

class mPreguntas
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    public function listar()
    {
        $preguntas = $this->conexion->query('SELECT * FROM PROBLEMAS ORDER BY idRegion, idProblema')
            ->fetch_all(MYSQLI_ASSOC);
        $consulta = $this->conexion->prepare('SELECT opcion, texto FROM SOLUCIONES WHERE idProblema = ? ORDER BY opcion');

        foreach ($preguntas as &$pregunta) {
            $consulta->bind_param("i", $pregunta['idProblema']);
            $consulta->execute();
            $pregunta['respuestas'] = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        return $preguntas;
    }

    public function alta($datos)
    {
        $this->conexion->begin_transaction();
        try {
            // Crear la pregunta y guardar sus cuatro respuestas juntas.
            $consulta = $this->conexion->prepare('INSERT INTO PROBLEMAS (idRegion, enunciado) VALUES (?, ?)');
            $consulta->bind_param("is", $datos['idRegion'], $datos['enunciado']);
            $consulta->execute();
            $this->guardarRespuestas($this->conexion->insert_id, $datos['respuesta']);
            $this->conexion->commit();
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    public function modificar($datos)
    {
        $this->conexion->begin_transaction();
        try {
            $consulta = $this->conexion->prepare('UPDATE PROBLEMAS SET enunciado = ? WHERE idProblema = ?');
            $consulta->bind_param("si", $datos['enunciado'], $datos['idProblema']);
            $consulta->execute();
            $this->guardarRespuestas($datos['idProblema'], $datos['respuesta']);
            $this->conexion->commit();
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    public function borrar($id)
    {
        $this->conexion->begin_transaction();
        try {
            // Eliminar primero las referencias de las partidas y los efectos de las respuestas.
            $sql = [
                'DELETE FROM DECISIONES WHERE idProblema = ?',
                'DELETE FROM PROBLEMAS_SORTEADOS WHERE idProblema = ?',
                'DELETE r FROM RESULTADO r JOIN SOLUCIONES s ON s.idSolucion = r.idSolucion WHERE s.idProblema = ?',
                'DELETE c FROM SOLUCIONES_CONSECUENCIAS c JOIN SOLUCIONES s ON s.idSolucion = c.idSolucion WHERE s.idProblema = ?',
                'DELETE FROM SOLUCIONES WHERE idProblema = ?',
                'DELETE FROM PROBLEMAS WHERE idProblema = ?',
            ];
            foreach ($sql as $sentencia) {
                $consulta = $this->conexion->prepare($sentencia);
                $consulta->bind_param("i", $id);
                $consulta->execute();
            }
            $this->conexion->commit();
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    private function guardarRespuestas($id, $respuestas)
    {
        // Conservar los ID de las respuestas que ya aparecen en partidas.
        $consulta = $this->conexion->prepare(
            'INSERT INTO SOLUCIONES (idProblema, opcion, texto) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE texto = VALUES(texto)'
        );
        foreach (['A', 'B', 'C', 'D'] as $opcion) {
            $consulta->bind_param("iss", $id, $opcion, $respuestas[$opcion]);
            $consulta->execute();
        }
    }
}
