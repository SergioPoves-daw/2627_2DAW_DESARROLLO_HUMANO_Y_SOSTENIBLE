<?php

require_once __DIR__ . '/../modelos/mAdmin.php';

class cAdmin
{
    public $vista;

    // Elegimos el panel o el formulario según la sesión.
    public function listar()
    {
        if (isset($_SESSION["idAdmin"])) {
            $this->vista = "vAdmin.php";
        } else {
            $this->vista = "vLogin.php";
        }
        return null;
    }

    // Comprobamos la contraseña y el permiso de administración.
    public function entrar()
    {
        $nombre = $_POST["nombre"];
        $modelo = new mAdmin();
        $usuario = $modelo->validarInicio($nombre);

        if (!$usuario || !$usuario["es_admin"] || !password_verify($_POST["contrasena"], $usuario["contrasena_hash"])) {
            $this->vista = "vLogin.php";
            return "Credenciales de administrador incorrectas.";
        }

        session_regenerate_id(true);
        $_SESSION["idUsuario"] = $usuario["idUsuario"];
        $_SESSION["idAdmin"] = $usuario["idUsuario"];
        $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
        header("Location: index.php?controlador=cAdmin&metodo=listar");
        exit;
    }

    // Cerramos el panel sin perder la sesión de jugador.
    public function salir()
    {
        unset($_SESSION["idUsuario"], $_SESSION["idAdmin"], $_SESSION["tokenAdmin"]);
        session_regenerate_id(true);
        $this->vista = "vLogin.php";
    }
}
