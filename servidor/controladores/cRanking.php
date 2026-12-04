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

    public function listar()
    {
        $this->vista = "vRanking.php";
        return $this->modelo->listar();
    }

    public function borrar()
    {
        $this->modelo->borrar($_POST['idPartida']);
        header("Location: index.php?controlador=cRanking", true, 303);
        exit;
    }
}
