<?php
    require_once __DIR__ . '/../modelos/mUsuario.php';

    class cUsuario {
        private $modelo;
        public $vista;
        public $mensaje;

        public function __construct()
        {
            $this->modelo = new mUsuario();
        }

        public function listar()
        {
            $this->vista = "vUsuarios.php";
            return $this->modelo->listar();
        }

        function registro() {
            $this->vista = "vAviso.php";
            if (isset($_POST["nombre"])) $nombre = trim($_POST["nombre"]);

            if (!empty($nombre) && isset($_POST["pw"])) {
                $nombre = $_POST["nombre"];
                $val = $this->modelo->registro($nombre, $_POST["pw"]);

                if ($val) $this->mensaje = "Usuario registrado correctamente.";
                else $this->mensaje = "Error al registrar.";
            }

            else {
                $this->mensaje = "Los datos no son válidos.";
            }
        }

        public function alta() {
            $this->vista = "vAviso.php";

            if (isset($_POST["nombre"])) $nombre = trim($_POST["nombre"]);
            if (isset($_POST["rol"])) $rol = $_POST["rol"];

            if ($this->validar($nombre, $_POST["contrasena"], $rol)) {
                $val = $this->modelo->alta($nombre, $_POST['contrasena'], $rol);

                if ($val) {
                    $this->mensaje = "Guardado correctamente";
                }

                else {
                    $this->mensaje = "Error al añadir";
                }
            }

            else {
                $this->mensaje = "Los datos no son válidos.";
            }
        }

        function obtenerMod() {
            if (isset($_GET["id"])) $id = $_GET["id"];
            $usuario = $this->modelo->obtenerUsuario($id);
            $this->vista = "vModUsuario.php";
            return $usuario;
        }

        public function modificar() {
            $this->vista = "vAviso.php";

            if (isset($_POST["nombre"])) $nombre = trim($_POST["nombre"]);
            if (isset($_POST["rol"])) $rol = $_POST["rol"];

            if (isset($_GET["id"]) && $this->validar($nombre, trim($_POST["contrasena"]), $rol)) {
                $val = $this->modelo->modificar($_GET['id'], $nombre, trim($_POST["contrasena"]), $rol);

                if ($val) $this->mensaje = "Modificado correctamente";
                else $this->mensaje = "Error al modificar";
            }

            else {
                $this->mensaje = "Los datos no son válidos";
            }
        }

        function obtenerDel() {
            if (isset($_GET["id"])) $id = $_GET["id"];
            $usuario = $this->modelo->obtenerUsuario($id);
            $this->vista = "vDelUsuario.php";
            return $usuario;
        }

        public function eliminar() {
            $this->vista = "vAviso.php";

            if (isset($_GET["id"])) {
                // La cuenta que está usando el panel se conserva.
                if ($_GET['id'] == $_SESSION['idAdmin']) {
                    $this->mensaje = "No puedes eliminar la cuenta con la que has iniciado sesión.";
                }

                else {
                    $val = $this->modelo->eliminar($_GET['id']);

                    if ($val) $this->mensaje = "Eliminado correctamente";
                    else $this->mensaje = "Error al eliminar";
                }
            }

            else {
                $this->mensaje = "No se encuentra ningún ID";
            }
        }

        function validar($nombre, $pw, $rol) {
            if (!empty($nombre) && isset($pw) && ($rol == 0 || $rol == 1)) return true;
            return false;
        }
        public function iniciarSesion()
        {
            $this->vista = "vLoginJugador.php";

            if (isset($_POST["nombre"]) && isset($_POST["contrasena"]))
            {
                $nombre = trim($_POST["nombre"]);

                $contrasena = $_POST["contrasena"];

                $usuario = $this->modelo->validarInicio($nombre);

                if ($usuario != null)
                {
                    if (password_verify($contrasena, $usuario["contrasena_hash"]))
                    {
                        session_regenerate_id(true);

                        unset($_SESSION["juegoMapa"]);

                        unset($_SESSION["idAdmin"]);
                        unset($_SESSION["idUsuario"]);
                        unset($_SESSION["tokenAdmin"]);


                        // SESION DEL JUGADOR

                        $_SESSION["idJugador"] = $usuario["idUsuario"];

                        $_SESSION["nombreJugador"] = $usuario["nombre_usuario"];

                        $_SESSION["tokenJugador"] = bin2hex(random_bytes(32));


                        // COMPROBAR SI ES ADMINISTRADOR

                        if ($usuario["es_admin"] == 1)
                        {
                            $_SESSION["idAdmin"] = $usuario["idUsuario"];

                            $_SESSION["idUsuario"] = $usuario["idUsuario"];

                            $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
                        }


                        header("Location: ../juego/index.php");

                        exit;
                    }
                }

                return "Usuario o contraseña incorrectos.";
            }

            return null;
        }
        public function cerrarSesion()
        {
            unset($_SESSION["idJugador"]);
            unset($_SESSION["nombreJugador"]);
            unset($_SESSION["tokenJugador"]);
            unset($_SESSION["juegoMapa"]);

            unset($_SESSION["idAdmin"]);
            unset($_SESSION["idUsuario"]);
            unset($_SESSION["tokenAdmin"]);

            session_regenerate_id(true);

            header("Location: index.php?controlador=cUsuario&metodo=iniciarSesion");

            exit;
        }
    }
?>