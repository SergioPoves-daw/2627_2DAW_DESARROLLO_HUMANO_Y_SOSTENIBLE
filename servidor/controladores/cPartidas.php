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

    public function listar()
    {
        $this->vista = "vPartidas.php";
        return $this->modelo->listarCompletas();
    }

    public function modificar()
    {
        $this->vista = "vModificarPartida.php";
        $idPartida = $_POST["idPartida"] ?? $_GET["idPartida"] ?? 0;

        if (isset($_POST["guardar"])) {
            // Convertir cada cuadro JSON en las filas de su tabla.
            $estado = [];
            foreach (mPartidas::TABLAS as $tabla => $campos) {
                $estado[$tabla] = array_values(json_decode($_POST[$tabla], true, 512, JSON_THROW_ON_ERROR));
            }

            $this->modelo->modificar($idPartida, $_POST, $estado);
            header("Location: index.php?controlador=cPartidas", true, 303);
            exit;
        }

        return $this->modelo->buscarPorId($idPartida);
    }

    public function borrarPartida()
    {
        if (!$this->modelo->eliminarPartida($_POST["idPartida"])) {
            http_response_code(404);
            $this->vista = "vAviso.php";
            return "Partida no encontrada.";
        }

        header("Location: index.php?controlador=cPartidas", true, 303);
        exit;
    }

    public function listarPartidas()
    {
        return $this->modelo->listar($_SESSION["idUsuario"]);
    }

    public function verPartida()
    {
        $partida = $this->modelo->buscarPorId($_GET["idPartida"], $_SESSION["idUsuario"]);
        if ($partida !== null) {
            $partida["regiones"] = $partida["REGIONES_PARTIDA"];
        }

        return $partida;
    }
}
