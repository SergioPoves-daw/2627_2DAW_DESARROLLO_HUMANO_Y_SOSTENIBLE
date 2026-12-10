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

            if (isset($_POST["nombre"]) && isset($_POST["pw"])) {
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

            if (isset($_POST["nombre"], $_POST["contrasena"], $_POST["rol"])) {
                $val = $this->modelo->alta($_POST['nombre'], $_POST['contrasena'], $_POST["rol"]);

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

            if (isset($_GET["id"]) && isset($_POST["nombre"]) && isset($_POST["contrasena"]) && isset($_POST["rol"])) {
                $val = $this->modelo->modificar($_GET['id'], $_POST['nombre'], $_POST['contrasena'], $_POST["rol"]);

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
    }
?>