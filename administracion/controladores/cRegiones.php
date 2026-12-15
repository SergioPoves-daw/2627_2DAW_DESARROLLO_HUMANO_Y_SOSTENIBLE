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

    // Mostramos las regiones disponibles en el panel.
    public function listar()
    {
        $this->vista = "vRegiones.php";

        return $this->modelo->listar();
    }

    // Validamos los cambios y devolvemos la región si hay que corregir algún campo.
    public function modificar()
    {
        $this->vista = "vModificarRegion.php";

        $idRegion = 0;

        if (isset($_POST["idRegion"])) {
            $idRegion = $_POST["idRegion"];
        } elseif (isset($_GET["idRegion"])) {
            $idRegion = $_GET["idRegion"];
        }

        $idRegion = filter_var($idRegion, FILTER_VALIDATE_INT);

        if ($idRegion === false || $idRegion <= 0) {
            return null;
        }

        $region = $this->modelo->buscarPorId($idRegion);

        if ($region == null) {
            return null;
        }

        if (isset($_POST["guardar"])) {
            try {
                $nombre = trim($_POST["nombre"]);
                $bienestar = $_POST["bienestar_inicial"];
                $contexto = trim($_POST["contexto"]);

                if ($nombre == "" || mb_strlen($nombre) > 100) {
                    throw new Exception("Nombre incorrecto.");
                }

                if (!is_numeric($bienestar) || $bienestar < 0 || $bienestar > 100) {
                    throw new Exception("El bienestar debe estar entre 0 y 100.");
                }

                if ($contexto == "") {
                    throw new Exception("El contexto no puede estar vacío.");
                }

                $resultado = $this->modelo->modificar($idRegion, $nombre, $bienestar, $contexto);

                if ($resultado == false) {
                    throw new Exception("No se pudo modificar la región.");
                }

                header("Location: index.php?controlador=cRegiones&metodo=listar");
                exit;
            } catch (mysqli_sql_exception $error) {
                error_log($error->getMessage());

                $region["error"] = "Error en la base de datos.";
            } catch (Exception $error) {
                $region["error"] = $error->getMessage();
            }
        }

        return $region;
    }

    // La API devuelve los datos sin cargar la vista del panel.
    public function listarRegiones()
    {
        return $this->modelo->listar();
    }

    // Solo buscamos regiones con un identificador entero positivo.
    public function verRegion()
    {
        if (isset($_GET["idRegion"])) {
            $idRegion = filter_var($_GET["idRegion"], FILTER_VALIDATE_INT);

            if ($idRegion !== false && $idRegion > 0) {
                return $this->modelo->buscarPorId($idRegion);
            }
        }

        return null;
    }
}
