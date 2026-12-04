<?php

require_once __DIR__ . "/../modelos/mRegiones.php";

class cRegiones
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mRegiones();
    }

    public function listar()
    {
        $this->vista = "vRegiones.php";
        return $this->modelo->listar();
    }

    public function modificar()
    {
        $this->vista = "vModificarRegion.php";
        $idRegion = $_POST["idRegion"] ?? $_GET["idRegion"] ?? 0;

        if (isset($_POST["guardar"])) {
            $this->modelo->modificar($idRegion, $_POST);
            header("Location: index.php?controlador=cRegiones", true, 303);
            exit;
        }

        return $this->modelo->buscarPorId($idRegion);
    }

    // Lecturas en JSON que usa el cliente del juego.
    public function listarRegiones()
    {
        return $this->modelo->listar();
    }

    public function verRegion()
    {
        return $this->modelo->buscarPorId($_GET["idRegion"]);
    }
}
