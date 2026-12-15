<?php

require_once __DIR__ . "/config/conexionDB.php";

// Comprobamos los permisos antes de ejecutar la acción solicitada.
function comprobarAcceso($controlador, $metodo, $esPost, $esApi)
{
    // La guía puede consultar regiones. Las partidas pertenecen al jugador conectado.
    if ($esApi) {
        if ($controlador == "cPartidas" && !isset($_SESSION["idJugador"])) {
            http_response_code(401);
            header("Content-Type: application/json");
            echo json_encode(["error" => "Debes iniciar sesión."]);
            exit;
        }
        return;
    }

    // Para registrarse o entrar todavía no hace falta una sesión de jugador.
    if ($controlador == "cUsuario" && ($metodo == "registro" || $metodo == "iniciarSesion")) {
        return;
    }

    if ($controlador == "cUsuario" && $metodo == "cerrarSesion") {
        if (!$esPost || !isset($_SESSION["idJugador"])) {
            http_response_code(403);

            exit("Acceso no permitido.");
        }

        if (!isset($_POST["tokenJugador"]) || !isset($_SESSION["tokenJugador"])) {
            http_response_code(403);

            exit("Formulario no válido.");
        }

        if (!is_string($_POST["tokenJugador"]) || !hash_equals($_SESSION["tokenJugador"], $_POST["tokenJugador"])) {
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
        $objetoConexion = new Conexion();
        $conexion = $objetoConexion->conectar();
        $consulta = $conexion->prepare("SELECT es_admin FROM USUARIOS WHERE idUsuario = ?");
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $usuario = $resultado->fetch_assoc();

        if (!$usuario || !$usuario["es_admin"]) {
            unset($_SESSION["idAdmin"], $_SESSION["idUsuario"], $_SESSION["tokenAdmin"]);
        }
    }

    if ($controlador != "cAdmin" && !isset($_SESSION["idAdmin"])) {
        header("Location: index.php");
        exit;
    }

    if ($esPost) {
        $token = null;
        if (isset($_POST["tokenAdmin"])) {
            $token = $_POST["tokenAdmin"];
        }

        if (!isset($_SESSION["tokenAdmin"]) || !is_string($token) || !hash_equals($_SESSION["tokenAdmin"], $token)) {
            http_response_code(403);
            exit("Formulario de administrador no válido.");
        }
    }
}
