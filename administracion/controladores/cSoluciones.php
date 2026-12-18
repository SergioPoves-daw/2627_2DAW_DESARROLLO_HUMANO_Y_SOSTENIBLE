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
        $idSolucion = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
        $idRegion = filter_var($_GET["idRegion"] ?? null, FILTER_VALIDATE_INT);
        $modeloSoluciones = new mSoluciones();
        $modeloRegiones = new mRegiones();

        $datos = [
            "solucion" => $modeloSoluciones->obtenerSolucion($idSolucion, $idRegion),
            "regiones" => $modeloRegiones->listar(),
        ];

        if ($datos["solucion"] !== null) {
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
        $idSolucion = filter_var($_POST["idSolucion"] ?? null, FILTER_VALIDATE_INT);
        $regionOriginal = filter_var($_POST["regionOriginal"] ?? null, FILTER_VALIDATE_INT);
        $idRegion = filter_var($_POST["region"] ?? null, FILTER_VALIDATE_INT);
        $pMin = filter_var($_POST["puntosNegativos"] ?? null, FILTER_VALIDATE_INT);
        $pMax = filter_var($_POST["puntosPositivos"] ?? null, FILTER_VALIDATE_INT);
        $solucion = is_string($_POST["solucion"] ?? null) ? trim($_POST["solucion"]) : "";

        $this->vista = "vAviso.php";

        if ($regionOriginal > 0 && $this->validar($idSolucion, $solucion, $idRegion, $pMax, $pMin)) {
            $modelo = new mSoluciones();
            try {
                $guardado = $modelo->modificarSolucion($idRegion, $idSolucion, $solucion, $pMin, $pMax, $regionOriginal);
            } catch (DomainException $error) {
                $this->mensaje = $error->getMessage();
                return;
            }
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
        return $idSolucion > 0 && $idRegion > 0 && $solucion !== ""
            && $pMin !== false && $pMax !== false
            && $pMin >= -99 && $pMax <= 99 && $pMin <= $pMax;
    }
}
