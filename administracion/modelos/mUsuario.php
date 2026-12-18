<?php

require_once __DIR__ . '/../config/conexionDB.php';

class mUsuario
{
    private $conexion;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->conexion = $conexion->conectar();
    }

    // El listado solo necesita el identificador, el nombre y el rol.
    public function listar()
    {
        $sql = "SELECT idUsuario, nombre_usuario, es_admin
                FROM USUARIOS
                ORDER BY idUsuario";
        $consulta = $this->conexion->query($sql);
        $usuarios = $consulta->fetch_all(MYSQLI_ASSOC);
        return $usuarios;
    }

    // Guardamos la contraseña del jugador en forma de hash.
    public function registro($nombre, $contrasena)
    {
        try {
            $sql = 'INSERT INTO USUARIOS (nombre_usuario, contrasena_hash)
                    VALUES (?, ?)';
            $consulta = $this->conexion->prepare($sql);
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $consulta->bind_param('ss', $nombre, $hash);
            $consulta->execute();
            return true;
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() !== 1062) {
                error_log($error->getMessage());
            }
            return false;
        }
    }

    // Buscamos la cuenta que se va a modificar o eliminar.
    public function obtenerUsuario($id)
    {
        $sql = 'SELECT * FROM USUARIOS WHERE idUsuario = ?';
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        return $resultado->fetch_assoc();
    }

    // El alta desde el panel también guarda el rol elegido.
    public function alta($nombre, $contrasena, $rol)
    {
        try {
            $sql = "INSERT INTO USUARIOS (nombre_usuario, contrasena_hash, es_admin)
                    VALUES (?, ?, ?)";
            $consulta = $this->conexion->prepare($sql);

            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $consulta->bind_param("ssi", $nombre, $hash, $rol);
            return $consulta->execute();
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            return false;
        }
    }

    // Solo generamos un nuevo hash si se ha indicado otra contraseña.
    public function modificar($id, $nombre, $contrasena, $rol)
    {
        try {
            if ($contrasena === '' || $contrasena == ' ') {
                $sql = "UPDATE USUARIOS
                        SET nombre_usuario = ?, es_admin = ?
                        WHERE idUsuario = ?";
                $consulta = $this->conexion->prepare($sql);
                $consulta->bind_param("sii", $nombre, $rol, $id);
            } else {
                $sql = "UPDATE USUARIOS
                        SET nombre_usuario = ?, contrasena_hash = ?, es_admin = ?
                        WHERE idUsuario = ?";
                $consulta = $this->conexion->prepare($sql);
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                $consulta->bind_param("ssii", $nombre, $hash, $rol, $id);
            }
            return $consulta->execute();
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            return false;
        }
    }

    // Eliminamos la cuenta seleccionada por el administrador.
    public function eliminar($id)
    {
        // Evitamos que una cadena mal formada se convierta en el ID de otra cuenta.
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return false;
        }

        try {
            $sql = 'DELETE FROM USUARIOS WHERE idUsuario = ?';
            $consulta = $this->conexion->prepare($sql);
            $consulta->bind_param("i", $id);
            return $consulta->execute();
        } catch (Exception $e) {
            echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
            return false;
        }
    }

    // Recuperamos el hash y los permisos para iniciar sesión.
    public function validarInicio($nombre)
    {
        $consulta = $this->conexion->prepare(
            "SELECT idUsuario, nombre_usuario, contrasena_hash, es_admin
                    FROM USUARIOS
                    WHERE nombre_usuario = ?"
        );
        $consulta->bind_param("s", $nombre);
        $consulta->execute();

        $resultado = $consulta->get_result();

        return $resultado->fetch_assoc();
    }
}
