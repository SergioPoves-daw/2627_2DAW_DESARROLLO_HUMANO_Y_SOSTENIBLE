<?php

require_once __DIR__ . "/../conexionDB.php";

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
        $conexion = (new Conexion())->conectar();
        $consulta = $conexion->prepare(
            "SELECT idUsuario, es_admin, contrasena_hash FROM USUARIOS WHERE nombre_usuario = ?"
        );
        $consulta->bind_param("s", $nombre);
        $consulta->execute();
        $usuario = $consulta->get_result()->fetch_assoc();

        if (!$usuario || !$usuario["es_admin"] || !password_verify($_POST["contrasena"], $usuario["contrasena_hash"])) {
            http_response_code(401);
            $this->vista = "vLogin.php";
            return "Credenciales de administrador incorrectas.";
        }

        // Guardar el usuario tras comprobar su contraseña.
        session_regenerate_id(true);
        $_SESSION["idUsuario"] = $usuario["idUsuario"];
        $_SESSION["idAdmin"] = $usuario["idUsuario"];
        $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
        header("Location: index.php");
        exit;
    }

    public function salir()
    {
        session_start();
        unset($_SESSION["idUsuario"], $_SESSION["idAdmin"], $_SESSION["tokenAdmin"]);
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    }
}
