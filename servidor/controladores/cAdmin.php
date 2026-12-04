<?php

require_once __DIR__ . "/../modelos/mUsuarios.php";

class cAdmin
{
    public $vista = "vAdmin.php";

    public function listar()
    {
        return null;
    }

    public function entrar()
    {
        $modelo = new mUsuarios();
        $usuario = $modelo->buscarPorNombre($_POST["nombre"]);

        if (!$usuario || !$usuario["es_admin"] || !password_verify($_POST["contrasena"], $usuario["contrasena_hash"])) {
            http_response_code(401);
            return "Credenciales de administrador incorrectas.";
        }

        // Guardar el usuario tras comprobar su contraseña.
        session_regenerate_id(true);
        $_SESSION["idUsuario"] = $usuario["idUsuario"];
        $_SESSION["idAdmin"] = $usuario["idUsuario"];
        $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
        header("Location: index.php", true, 303);
        exit;
    }

    public function salir()
    {
        unset($_SESSION["idUsuario"], $_SESSION["idAdmin"], $_SESSION["tokenAdmin"]);
        session_regenerate_id(true);
        header("Location: index.php", true, 303);
        exit;
    }
}
