<?php
    require_once __DIR__ . '/../modelos/mAdmin.php';

    class cAdmin
    {
        public $vista;

        public function listar()
        {
            $this->vista = isset($_SESSION["idAdmin"]) ? "vAdmin.php" : "vLogin.php";
            return null;
        }

        public function entrar()
        {
            $nombre = $_POST["nombre"];
            $modelo = new mAdmin();
            $usuario = $modelo->validarInicio($nombre);

            if (!$usuario || !$usuario["es_admin"] || !password_verify($_POST["contrasena"], $usuario["contrasena_hash"])) {
                $this->vista = "vLogin.php";
                return "Credenciales de administrador incorrectas.";
            }

            // Guardar el usuario tras comprobar su contraseña.
            session_regenerate_id(true);
            $_SESSION["idUsuario"] = $usuario["idUsuario"];
            $_SESSION["idAdmin"] = $usuario["idUsuario"];

            // Convertir el valor binario aleatorio en un valor hexadecimal de 32 caracteres para crear un token propio
            $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
            header("Location: index.php?controlador=cAdmin&metodo=listar");
            exit;
        }

        public function salir()
        {
            unset($_SESSION["idUsuario"], $_SESSION["idAdmin"], $_SESSION["tokenAdmin"]);
            session_regenerate_id(true);
            $this->vista = "vLogin.php";
        }
    }
?>