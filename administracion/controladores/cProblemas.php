<?php

require_once __DIR__ . '/../modelos/mProblemas.php';
require_once __DIR__ . '/../modelos/mRegiones.php';
require_once __DIR__ . '/../modelos/mSoluciones.php';

class cProblemas
{
    public $vista;
    public $mensaje;

    public function listar()
    {
        return $this->prepararFormulario(false);
    }

    public function mostrarAltaProblema()
    {
        return $this->prepararFormulario(true);
    }

    public function mostrarModificarProblema()
    {
        return $this->prepararFormulario(true, $_GET["id"]);
    }

    // El listado, el alta y la edición comparten la misma vista.
    private function prepararFormulario($editable, $id = null)
    {
        $this->vista = "vPreguntas.php";
        $modeloProblemas = new mProblemas();
        $modeloRegiones = new mRegiones();
        $problemas = $modeloProblemas->obtenerProblemas();
        $regiones = $modeloRegiones->listar();
        $problema = null;
        $soluciones = null;

        if ($editable) {
            $modeloSoluciones = new mSoluciones();
            $soluciones = $modeloSoluciones->obtenerSolucionesLetras();
            if ($id !== null) {
                $problema = $modeloProblemas->obtenerProblema($id);
            }
        } elseif (empty($problemas)) {
            $problemas = "No existe ninguna solución aún.";
            $regiones = null;
        }

        return [
            "problemas" => $problemas,
            "regiones" => $regiones,
            "soluciones" => $soluciones,
            "idProblema" => $problema,
            "editable" => $editable
        ];
    }

    // Mostramos la pregunta antes de confirmar el borrado.
    public function mostrarEliminarProblema()
    {
        $idProblema = $_GET["id"];
        if (!empty($idProblema)) {
            $modelo = new mProblemas();
            $datosProblema = $modelo->obtenerProblema($idProblema);
            $this->vista = "vDelPregunta.php";
            return $datosProblema;
        } else {
            $this->vista = "vAviso.php";
            $this->mensaje = "Error al obtener el problema";
        }
    }

    public function altaProblema()
    {
        $this->guardarPregunta(false);
    }

    public function modificarProblema()
    {
        $this->guardarPregunta(true);
    }

    // Los dos formularios envían los mismos campos. En edición también necesitamos los identificadores.
    private function guardarPregunta($modificar)
    {
        $this->vista = "vAviso.php";
        $idRegion = 0;
        $enunciado = "";
        $opciones = [];

        if (isset($_POST["idRegion"])) {
            $idRegion = $_POST["idRegion"];
        }
        if (isset($_POST["enunciado"])) {
            $enunciado = trim($_POST["enunciado"]);
        }
        if (isset($_POST["opciones"])) {
            foreach ($_POST["opciones"] as $letra => $solucion) {
                $opciones[$letra] = trim($solucion);
            }
        }

        if (!$this->validar($idRegion, $enunciado, $opciones) || ($modificar && empty($_POST["idProblema"]))) {
            $this->mensaje = "Error al validar los datos. Asegurate de rellenar todos los campos.";
            return;
        }

        $modelo = new mProblemas();
        if ($modificar) {
            $idProblema = $_POST["idProblema"];
            $idSoluciones = [];
            if (isset($_POST["idSoluciones"])) {
                $idSoluciones = $_POST["idSoluciones"];
            }
            $guardado = $modelo->modificarProblema($idProblema, $idRegion, $enunciado, $opciones, $idSoluciones);
            if ($guardado) {
                $this->mensaje = "Modificado correctamente";
            } else {
                $this->mensaje = "Error al modificar los datos";
            }
        } else {
            $guardado = $modelo->altaProblema($idRegion, $enunciado, $opciones);
            if ($guardado) {
                $this->mensaje = "Guardado correctamente";
            } else {
                $this->mensaje = "Error al introducir los datos";
            }
        }
    }

    // Borramos la pregunta y las respuestas asociadas.
    public function eliminarProblema()
    {
        $idProblema = $_GET["id"];

        $this->vista = "vAviso.php";

        if (!empty($idProblema)) {
            $modelo = new mProblemas();
            $eliminado = $modelo->eliminarProblema($idProblema);

            if ($eliminado) {
                $this->mensaje = "Pregunta eliminada correctamente junto a sus soluciones.";
            } else {
                $this->mensaje = "Error al eliminar la pregunta y sus soluciones.";
            }
        } else {
            $this->mensaje = "Error al obtener el problema.";
        }
    }

    // Necesitamos una región, un enunciado y las cuatro opciones.
    public function validar($idRegion, $enunciado, $opciones)
    {
        if ($idRegion <= 0 || empty($enunciado)) {
            return false;
        }

        foreach (["A", "B", "C", "D"] as $letra) {
            if (empty($opciones[$letra])) {
                return false;
            }
        }
        return true;
    }
}
