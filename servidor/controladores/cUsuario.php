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

        public function alta()
        {
            $val = $this->modelo->alta($_POST['nombre'], $_POST['contrasena'], $_POST["rol"]);
            $this->vista = "vAviso.php";

            if ($val) {
                $this->mensaje = "Guardado correctamente";
            }

            else {
                $this->mensaje = "Error";
            }
        }

        function obtenerMod() {
            $id = $_GET["id"];
            $usuario = $this->modelo->obtenerUsuario($id);
            $this->vista = "vModUsuario.php";
            return $usuario;
        }

        public function modificar()
        {
            $val = $this->modelo->modificar($_GET['id'], $_POST['nombre'], $_POST['contrasena'], $_POST["rol"]);
            $this->vista = "vAviso.php";

            if ($val) $this->mensaje = "Modificado correctamente";
            else $this->mensaje = "Error";
        }

        function obtenerDel() {
            $id = $_GET["id"];
            $usuario = $this->modelo->obtenerUsuario($id);
            $this->vista = "vDelUsuario.php";
            return $usuario;
        }

        public function eliminar()
        {
            $this->vista = "vAviso.php";
            // La cuenta que está usando el panel se conserva.
            if ($_GET['id'] == $_SESSION['idAdmin']) {
                $this->mensaje = "No puedes eliminar la cuenta con la que has iniciado sesión.";
            }

            else {
                $val = $this->modelo->eliminar($_GET['id']);

                if ($val) $this->mensaje = "Eliminado correctamente";
                else $this->mensaje = "Error";
            }
        }
    }
?>