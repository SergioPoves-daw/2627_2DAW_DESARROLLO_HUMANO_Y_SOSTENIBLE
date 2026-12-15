<?php

require_once __DIR__ . "/config/conexionDB.php";

function comprobarAcceso($controlador, $metodo, $esPost, $esApi)
{
    if ($esApi)
    {
        if ($controlador == "cPartidas")
        {
            if (!isset($_SESSION["idJugador"]))
            {
                http_response_code(401);
                header("Content-Type: application/json");
                echo json_encode(["error" => "Debes iniciar sesión."]);

                exit;
            }
        }
        return;
    }

    // Registro de usuario
    if ($controlador == "cUsuario" && $metodo == "registro") {
        return;
    }
    // INICIO DE SESION DEL JUGADOR

    if ($controlador == "cUsuario" && $metodo == "iniciarSesion")
    {
        return;
    }


    // CIERRE DE SESION DEL JUGADOR

    if ($controlador == "cUsuario" && $metodo == "cerrarSesion")
    {
        if (!$esPost || !isset($_SESSION["idJugador"]))
        {
            http_response_code(403);

            exit("Acceso no permitido.");
        }


        if (!isset($_POST["tokenJugador"])|| !isset($_SESSION["tokenJugador"]))
        {
            http_response_code(403);

            exit("Formulario no válido.");
        }


        if (!is_string($_POST["tokenJugador"])|| !hash_equals($_SESSION["tokenJugador"], $_POST["tokenJugador"]))
        {
            http_response_code(403);

            exit("Token incorrecto.");
        }


        return;
    }

    // Login de administrador
    if ($controlador == "cAdmin" && $metodo == "entrar") {
        return;
    }

    // Una cuenta borrada o sin permisos deja de poder entrar en el panel.
    if (isset($_SESSION["idAdmin"])) {
        $id = $_SESSION["idAdmin"];
        $conexion = (new Conexion())->conectar();
        $consulta = $conexion->prepare("SELECT es_admin FROM USUARIOS WHERE idUsuario = ?");
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $usuario = $consulta->get_result()->fetch_assoc();

        if (!$usuario || !$usuario["es_admin"]) {
            unset($_SESSION["idAdmin"], $_SESSION["idUsuario"], $_SESSION["tokenAdmin"]);
        }
    }

    if ($controlador != "cAdmin" && !isset($_SESSION["idAdmin"])) {
        header("Location: index.php");
        exit;
    }

    if ($esPost) {
        $token = $_POST["tokenAdmin"] ?? null;
        if (!isset($_SESSION["tokenAdmin"]) || !is_string($token) || !hash_equals($_SESSION["tokenAdmin"], $token)) {
            http_response_code(403);
            exit("Formulario de administrador no válido.");
        }
    }
}
