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

    // Recogemos los datos de la pregunta, sus soluciones y sus puntos.
    private function guardarPregunta($modificar)
    {
        $this->vista = "vAviso.php";

        $idRegion = 0;
        $enunciado = "";
        $opciones = [];
        $puntosMin = [];
        $puntosMax = [];

        if (isset($_POST["idRegion"])) {
            $idRegion = filter_var($_POST["idRegion"], FILTER_VALIDATE_INT);
        }

        if (isset($_POST["enunciado"]) && is_string($_POST["enunciado"])) {
            $enunciado = trim($_POST["enunciado"]);
        }

        // Recogemos las cuatro soluciones y sus puntos.
        foreach (["A", "B", "C", "D"] as $letra) {

            if (!isset($_POST["opciones"][$letra],
                    $_POST["puntosMin"][$letra],
                    $_POST["puntosMax"][$letra]) ||
                !is_string($_POST["opciones"][$letra])) {

                $this->mensaje = "Debes rellenar todas las soluciones y sus puntos.";
                return;
            }

            $opciones[$letra] = trim($_POST["opciones"][$letra]);

            $puntosMin[$letra] = filter_var(
                $_POST["puntosMin"][$letra],
                FILTER_VALIDATE_INT
            );

            $puntosMax[$letra] = filter_var(
                $_POST["puntosMax"][$letra],
                FILTER_VALIDATE_INT
            );

            // Comprobamos que los puntos sean números enteros.
            if ($puntosMin[$letra] === false || $puntosMax[$letra] === false) {
                $this->mensaje = "Los puntos de la solución " . $letra . " deben ser números enteros.";
                return;
            }

            // Comprobamos los límites permitidos.
            if ($puntosMin[$letra] < -99 || $puntosMin[$letra] > 99 ||
                $puntosMax[$letra] < -99 || $puntosMax[$letra] > 99) {

                $this->mensaje = "Los puntos deben estar entre -99 y 99.";
                return;
            }

            // El mínimo nunca puede superar al máximo.
            if ($puntosMin[$letra] > $puntosMax[$letra]) {
                $this->mensaje = "Los puntos mínimos de la solución " . $letra .
                    " no pueden superar a los máximos.";
                return;
            }
        }

        // Validamos los datos generales de la pregunta.
        if (!$this->validar($idRegion, $enunciado, $opciones)) {
            $this->mensaje = "Debes rellenar todos los campos.";
            return;
        }

        $modelo = new mProblemas();

        // Modificamos una pregunta existente.
        if ($modificar) {
            if (empty($_POST["idProblema"])) {
                $this->mensaje = "Identificador de pregunta no válido.";
                return;
            }

            $idProblema = filter_var($_POST["idProblema"], FILTER_VALIDATE_INT);

            if (!$idProblema || $idProblema < 1) {
                $this->mensaje = "Identificador de pregunta no válido.";
                return;
            }

            try {
                $guardado = $modelo->modificarProblema(
                    $idProblema,
                    $idRegion,
                    $enunciado,
                    $opciones,
                    $puntosMin,
                    $puntosMax
                );
            } catch (DomainException $error) {
                $this->mensaje = $error->getMessage();
                return;
            } catch (mysqli_sql_exception $error) {
                error_log($error->getMessage());
                $guardado = false;
            }

            if ($guardado) {
                $this->mensaje = "Pregunta modificada correctamente.";
            } else {
                $this->mensaje = "Error al modificar la pregunta.";
            }

        } else {

            // Creamos una pregunta nueva.
            $guardado = $modelo->altaProblema(
                $idRegion,
                $enunciado,
                $opciones,
                $puntosMin,
                $puntosMax
            );

            if ($guardado) {
                $this->mensaje = "Pregunta registrada correctamente.";
            } else {
                $this->mensaje = "Error al registrar la pregunta.";
            }
        }
    }

    // Si una partida usa la pregunta, la base de datos impide el borrado.
    public function eliminarProblema()
    {
        $this->vista = "vAviso.php";
        $idProblema = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$idProblema || $idProblema < 1) {
            $this->mensaje = "Identificador de pregunta no válido.";
            return;
        }

        try {
            $modelo = new mProblemas();
            if ($modelo->eliminarProblema($idProblema)) {
                $this->mensaje = "Pregunta eliminada correctamente junto a sus soluciones.";
            } else {
                $this->mensaje = "La pregunta ya no existe.";
            }
        } catch (DomainException $error) {
            $this->mensaje = $error->getMessage();
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1451) {
                $this->mensaje = "No se puede eliminar esta pregunta porque está en uso en una o varias partidas.";
                return;
            }

            error_log($error->getMessage());
            $this->mensaje = "No se pudo eliminar la pregunta y sus soluciones.";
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
