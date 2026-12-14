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

<<<<<<< HEAD
            if (isset($_GET["id"]) && $this->validar($nombre, trim($_POST["contrasena"]), $rol)) {
                $val = $this->modelo->modificar($_GET['id'], $nombre, trim($_POST["contrasena"]), $rol);
=======
            if (isset($_GET["id"]) && $this->validar($nombre, $_POST["contrasena"], $rol)) {
                $val = $this->modelo->modificar($_GET['id'], $nombre, $_POST["contrasena"], $rol);
>>>>>>> devSergio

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
<<<<<<< HEAD
            if (!empty($nombre) && isset($pw) && ($rol == 0 || $rol == 1)) return true;
=======
            if (!empty($nombre) && !empty($pw) && ($rol == 0 || $rol == 1)) return true;
>>>>>>> devSergio
            return false;
        }
    }
?>