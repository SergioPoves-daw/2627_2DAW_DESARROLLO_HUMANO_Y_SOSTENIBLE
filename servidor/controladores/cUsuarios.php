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
        header("Location: index.php?controlador=cUsuarios");
        exit;
    }

    public function modificar()
    {
        $this->modelo->modificar($_POST['idUsuario'], $_POST['nombre'], $_POST['contrasena']);
        header("Location: index.php?controlador=cUsuarios");
        exit;
    }

    public function borrar()
    {
        $idUsuario = filter_input(INPUT_POST, "idUsuario", FILTER_VALIDATE_INT);

        // La cuenta que está usando el panel se conserva.
        if (!$idUsuario || $idUsuario == $_SESSION["idAdmin"]) {
            http_response_code(400);
            $this->vista = "vAviso.php";

            return "Selecciona un usuario distinto de tu cuenta de administrador.";
        }

        $this->modelo->borrar($idUsuario);

        header("Location: index.php?controlador=cUsuarios");
        exit;
    }
}
