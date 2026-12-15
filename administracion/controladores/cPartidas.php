<?php

require_once __DIR__ . "/../modelos/mPartidas.php";

class cPartidas
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mPartidas();
    }

    public function listarPartidas()
    {
        if (!isset($_SESSION["idJugador"]))
        {
            http_response_code(401);

            return ["error" => "Debes iniciar sesión."];
        }

        $idUsuario = $_SESSION["idJugador"];

        return $this->modelo->listar($idUsuario);
    }

    public function jugar()
    {
        $this->vista = "vJugar.php";
        $partidas = $this->modelo->listar();
        if (empty($partidas)) {
            return null;
        }

        return $this->modelo->buscarPorId($partidas[0]["idPartida"]);
    }

    public function modificar()
    {
        $this->vista = "vModificarPartida.php";
        $idPartida = $_POST["idPartida"] ?? $_GET["idPartida"] ?? 0;

        if (isset($_POST["guardar"])) {
            // Convertir cada cuadro JSON en las filas de su tabla.
            $estado = [];
            foreach (array_keys($this->modelo->obtenerTablas()) as $tabla) {
                $filas = json_decode($_POST[$tabla] ?? "", true);

                if (!is_array($filas)) {
                    $this->vista = "vAviso.php";
                    http_response_code(400);

                    return "Revisa las filas de " . $tabla . ": deben estar en formato JSON.";
                }

                $estado[$tabla] = $filas;
            }

            $this->modelo->modificar($idPartida, $_POST, $estado);

            header("Location: index.php?controlador=cPartidas");
            exit;
        }

        return $this->modelo->buscarPorId($idPartida);
    }

    public function obtenerTablas()
    {
        return $this->modelo->obtenerTablas();
    }

    public function borrarPartida()
    {
        if (!$this->modelo->eliminarPartida($_POST["idPartida"])) {
            http_response_code(404);
            $this->vista = "vAviso.php";
            return "Partida no encontrada.";
        }

        header("Location: index.php?controlador=cPartidas");
        exit;
    }

    public function listarPartidas()
    {
        return $this->modelo->listar($_SESSION["idUsuario"]);
    }

    public function verPartida()
    {
        if (!isset($_SESSION["idJugador"]))
        {
            http_response_code(401);

            return ["error" => "Debes iniciar sesión."];
        }

        if (!isset($_GET["idPartida"]))
        {
            http_response_code(400);

            return ["error" => "No se ha seleccionado una partida."];
        }

        $idPartida = filter_var($_GET["idPartida"], FILTER_VALIDATE_INT);

        if ($idPartida === false || $idPartida <= 0)
        {
            http_response_code(400);

            return ["error" => "Identificador incorrecto."];
        }

        $idUsuario = $_SESSION["idJugador"];

        $partida = $this->modelo->buscarPorId($idPartida, $idUsuario);

        if ($partida == null)
        {
            http_response_code(404);

            return ["error" => "Partida no encontrada."];
        }

        $partida["regiones"] = $partida["REGIONES_PARTIDA"];

        return $partida;
    }
}
