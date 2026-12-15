<?php

require_once __DIR__ . "/../modelos/mSoluciones.php";
require_once __DIR__ . "/../modelos/mRegiones.php";

class cSoluciones
{
    public $vista;
    public $mensaje;

    // Preparamos las filas de la tabla o el mensaje de lista vacía.
    public function listar()
    {
        $modelo = new mSoluciones();
        $this->vista = "vSoluciones.php";
        $soluciones = $modelo->obtenerSoluciones();
        if (empty($soluciones)) {
            return ["soluciones" => "No existe ninguna solución.", "valido" => false];
        }

        return ["soluciones" => $soluciones, "valido" => true];
    }

    // Cargamos la respuesta y las regiones para el desplegable.
    public function obtenerModSolucion()
    {
        $idSolucion = null;
        if (isset($_GET["id"])) {
            $idSolucion = $_GET["id"];
        }
        $modeloSoluciones = new mSoluciones();
        $modeloRegiones = new mRegiones();

        $datos = [
            "solucion" => $modeloSoluciones->obtenerSolucion($idSolucion),
            "regiones" => $modeloRegiones->listar(),
        ];

        if (count($datos["solucion"]) > 0) {
            $this->vista = "vModSolucion.php";
            return $datos;
        } else {
            $this->vista = "vAviso.php";
            $this->mensaje = "No existe esa solución";
        }
    }

    // Validamos el texto y los puntos antes de guardarlos.
    public function modificarSolucion()
    {
        $idSolucion = null;
        $solucion = "";
        $idRegion = null;
        $pMin = null;
        $pMax = null;

        if (isset($_POST["idSolucion"])) {
            $idSolucion = $_POST["idSolucion"];
        }
        if (isset($_POST["solucion"])) {
            $solucion = trim($_POST["solucion"]);
        }
        if (isset($_POST["region"])) {
            $idRegion = $_POST["region"];
        }
        if (isset($_POST["puntosPositivos"])) {
            $pMax = $_POST["puntosPositivos"];
        }
        if (isset($_POST["puntosNegativos"])) {
            $pMin = $_POST["puntosNegativos"];
        }

        $this->vista = "vAviso.php";

        if ($this->validar($idSolucion, $solucion, $idRegion, $pMax, $pMin)) {
            $modelo = new mSoluciones();
            $guardado = $modelo->modificarSolucion($idRegion, $idSolucion, $solucion, $pMin, $pMax);
            if ($guardado) {
                $this->mensaje = "Solución modificada correctamente";
            } else {
                $this->mensaje = "Error al modificar";
            }
        } else {
            $this->mensaje = "Error al validar. Comprueba que todos los campos tengan datos válidos";
        }
    }

    // Comprobamos los identificadores y los límites de puntos.
    public function validar($idSolucion, $solucion, $idRegion, $pMax, $pMin)
    {
        if ($idSolucion > 0 && $idRegion > 0 && ($pMin > -100 && $pMax < 100) && !empty($solucion)) {
            return true;
        }
        return false;
    }
}
