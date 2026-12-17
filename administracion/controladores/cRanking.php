<?php

require_once __DIR__ . '/../modelos/mRanking.php';

class cRanking
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mRanking();
    }

    // Mostramos las partidas en orden de clasificación.
    public function listar()
    {
        $this->vista = "vRanking.php";
        return $this->modelo->listar();
    }
    // Obtenemos los tres primeros puestos del ranking.
    public function obtenerTopTres()
    {
        return $this->modelo->obtenerTopTres();
    }

    // Quitamos la puntuación y volvemos al ranking.
    public function borrar()
    {
        $this->modelo->borrar($_POST['idPartida']);
        header("Location: index.php?controlador=cRanking");
        exit;
    }
}
