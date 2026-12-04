<?php

require_once __DIR__ . '/../conexionDB.php';
require_once __DIR__ . '/mPartidas.php';

class mUsuarios
{
    private $conexion;

    public function __construct()
    {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->conectar();
    }

    public function buscarPorNombre($nombre)
    {
        $consulta = $this->conexion->prepare('SELECT * FROM USUARIOS WHERE nombre_usuario = ?');
        $consulta->bind_param("s", $nombre);
        $consulta->execute();
        return $consulta->get_result()->fetch_assoc();
    }

    public function listar()
    {
        return $this->conexion->query('SELECT idUsuario, nombre_usuario, es_admin FROM USUARIOS ORDER BY idUsuario')
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function alta($nombre, $contrasena)
    {
        $consulta = $this->conexion->prepare('INSERT INTO USUARIOS (nombre_usuario, contrasena_hash) VALUES (?, ?)');
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $consulta->bind_param("ss", $nombre, $hash);
        $consulta->execute();
    }

    public function modificar($id, $nombre, $contrasena)
    {

        // Una contraseña vacía conserva la contraseña actual.
        if ($contrasena === '') {
            $consulta = $this->conexion->prepare('UPDATE USUARIOS SET nombre_usuario = ? WHERE idUsuario = ?');
            $consulta->bind_param("si", $nombre, $id);
            $consulta->execute();
        } else {
            $consulta = $this->conexion->prepare('UPDATE USUARIOS SET nombre_usuario = ?, contrasena_hash = ? WHERE idUsuario = ?');
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $consulta->bind_param("ssi", $nombre, $hash, $id);
            $consulta->execute();
        }
    }

    public function borrar($id)
    {
        $this->conexion->begin_transaction();
        try {
            // Borrar el progreso del usuario antes de eliminar su cuenta.
            $consulta = $this->conexion->prepare('SELECT idUsuario FROM USUARIOS WHERE idUsuario = ? FOR UPDATE');
            $consulta->bind_param("i", $id);
            $consulta->execute();
            foreach (array_keys(mPartidas::TABLAS) as $tabla) {
                $consulta = $this->conexion->prepare("DELETE datos FROM $tabla datos
                    JOIN PARTIDAS p ON p.idPartida = datos.idPartida WHERE p.idUsuario = ?");
                $consulta->bind_param("i", $id);
                $consulta->execute();
            }
            $consulta = $this->conexion->prepare('DELETE FROM PARTIDAS WHERE idUsuario = ?');
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $consulta = $this->conexion->prepare('DELETE FROM USUARIOS WHERE idUsuario = ?');
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $this->conexion->commit();
        } catch (Throwable $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }
}
