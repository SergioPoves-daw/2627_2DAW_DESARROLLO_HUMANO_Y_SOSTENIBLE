<?php
    require_once __DIR__ . '/../config/conexionDB.php';
    require_once __DIR__ . '/mPartidas.php';

    class mUsuario {
        private $conexion;

        public function __construct() {
            $conexion = new Conexion();
            $this->conexion = $conexion->conectar();
        }

        public function listar()
        {
            $sql = "SELECT idUsuario, nombre_usuario, es_admin FROM USUARIOS ORDER BY idUsuario";
            $consulta = $this->conexion->query($sql);
            $usuarios = $consulta->fetch_all(MYSQLI_ASSOC);
            return $usuarios;
        }

        function registro($nombre, $pw) {
            try {
                $sql = 'INSERT INTO USUARIOS(nombre_usuario, contrasena_hash) VALUES (?, ?)';
                $stmt = $this->conexion->prepare($sql);
                $hash = password_hash($pw, PASSWORD_DEFAULT);
                $stmt->bind_param('ss', $nombre, $hash);
                $stmt->execute();
                return true;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }

        function obtenerUsuario($id) {
            $sql = 'SELECT * FROM USUARIOS WHERE idUsuario =' . $id . ';';
            $res = $this->conexion->query($sql);
            $usuario = $res->fetch_assoc();
            return $usuario;
        }

        public function alta($nombre, $contrasena, $rol)
        {
            try {
                $sql = "INSERT INTO USUARIOS (nombre_usuario, contrasena_hash, es_admin) VALUES (?, ?, ?)";
                $consulta = $this->conexion->prepare($sql);

                // password_hash(contraseña a guardar, algoritmo de hash para codificar)
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                $consulta->bind_param("ssi", $nombre, $hash, $rol);
                $consulta->execute();

                $res = $this->conexion->query("SELECT * FROM USUARIOS ORDER BY idUsuario DESC");
                $usuario = $res->fetch_assoc();

                if ($usuario) return true;
                else return false;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }

        public function modificar($id, $nombre, $contrasena, $rol)
        {
            try {
                // Una contraseña vacía conserva la contraseña actual.
                if ($contrasena === '' || $contrasena == ' ') {
                    $sql = "UPDATE USUARIOS SET nombre_usuario = ?, es_admin = ? WHERE idUsuario = ?";
                    $consulta = $this->conexion->prepare($sql);
                    $consulta->bind_param("sii", $nombre, $rol, $id);
                    $consulta->execute();
                    return true;
                } 
                
                else {
                    $sql = "UPDATE USUARIOS SET nombre_usuario = ?, contrasena_hash = ?, es_admin = ? WHERE idUsuario = ?";
                    $consulta = $this->conexion->prepare($sql);
                    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                    $consulta->bind_param("ssii", $nombre, $hash, $rol, $id);
                    $consulta->execute();
                    return true;
                }

                return false;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }

        function eliminar($id) {
            try {
                $sql = 'DELETE FROM USUARIOS WHERE idUsuario=' . $id . ';';
                $res = $this->conexion->query($sql);
                return true;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }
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
?>
