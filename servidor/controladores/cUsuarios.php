<?php

require_once __DIR__ . '/../modelos/mUsuarios.php';

class cUsuarios
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mUsuarios();
    }

    public function listar()
    {
        $this->vista = "vUsuarios.php";
        return $this->modelo->listar();
    }

    public function alta()
    {
        $this->modelo->alta($_POST['nombre'], $_POST['contrasena']);
        header("Location: index.php?controlador=cUsuarios", true, 303);
        exit;
    }

    public function modificar()
    {
        $this->modelo->modificar($_POST['idUsuario'], $_POST['nombre'], $_POST['contrasena']);
        header("Location: index.php?controlador=cUsuarios", true, 303);
        exit;
    }

    public function borrar()
    {
        // La cuenta que está usando el panel se conserva.
        if ((int) $_POST['idUsuario'] === (int) $_SESSION['idAdmin']) {
            http_response_code(400);
            $this->vista = "vAviso.php";
            return "No puedes eliminar la cuenta con la que has iniciado sesión.";
        }
        $this->modelo->borrar($_POST['idUsuario']);
        header("Location: index.php?controlador=cUsuarios", true, 303);
        exit;
    }

}
