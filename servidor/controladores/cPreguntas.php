<?php

require_once __DIR__ . '/../modelos/mPreguntas.php';
require_once __DIR__ . '/../modelos/mRegiones.php';

class cPreguntas
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mPreguntas();
    }

    public function listar()
    {
        $this->vista = "vPreguntas.php";
        $modeloRegiones = new mRegiones();
        return ["preguntas" => $this->modelo->listar(), "regiones" => $modeloRegiones->listar()];
    }

    public function alta()
    {
        $this->modelo->alta($_POST);
        header("Location: index.php?controlador=cPreguntas", true, 303);
        exit;
    }

    public function modificar()
    {
        $this->modelo->modificar($_POST);
        header("Location: index.php?controlador=cPreguntas", true, 303);
        exit;
    }

    public function borrar()
    {
        $this->modelo->borrar($_POST['idProblema']);
        header("Location: index.php?controlador=cPreguntas", true, 303);
        exit;
    }

}
