<?php
    require_once __DIR__ . '/../modelos/mProblemas.php';
    require_once __DIR__ . '/../modelos/mRegiones.php';
    require_once __DIR__ . '/../modelos/mSoluciones.php';
    
    class cProblemas {
        public $vista;
        public $mensaje;

        function listar() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();
            $modeloS = new mSoluciones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();

            $this->vista = "vPreguntas.php";

            // Si existen problemas, los añade al array junto a su región
            if (count($problemas) > 0) {
                $datos = [
                    "problemas" => $problemas,  // Lista de problemas para mostrar la lista
                    "regiones" => $regiones,    // Lista de regiones para asignar una región a un problema
                    "soluciones" => null,
                    "idProblema" => null,       // No hay ningún problema a gestionar
                    "editable" => false         // Si es editable en la vista será "", si no, disabled
                ];
            }

            // Si no existen problemas, el valor de problemas será el mensaje a mostrar.
            else {
                $datos = [
                    "problemas" => "No existe ninguna solución aún.",
                    "regiones" => null,
                    "soluciones" => null,
                    "idProblema" => null,
                    "editable" => false
                ];
            }

            return $datos;
        }

        function mostrarAltaProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();
            $modeloS = new mSoluciones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();
            $soluciones = $modeloS->obtenerSolucionesLetras();

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,  // Lista de problemas para mostrar la lista
                "regiones" => $regiones,    // Lista de regiones para asignar una región a un problema
                "soluciones" => $soluciones,
                "idProblema" => null,       // No hay ningún problema a gestionar
                "editable" => true          // Si es editable en la vista será "", si no, disabled
            ];

            return $datos;
        }

        function mostrarModificarProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();
            $modeloS = new mSoluciones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar(); // Obtener las regiones
            $soluciones = $modeloS->obtenerSolucionesLetras();

            $idProblema = $modeloP->obtenerProblema($_GET["id"]); // Obtener el id del problema

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,      // Lista de problemas para mostrar la lista
                "regiones" => $regiones,        // Lista de regiones para asignar una región a un problema
                "soluciones" => $soluciones,    // Soluciones A, B, C y D, con sus ID y enunciados
                "idProblema" => $idProblema,    // Localizar el problema que se va a gestionar
                "editable" => true              // Si es editable en la vista será "", si no, disabled
            ];

            return $datos;
        }

        function mostrarEliminarProblema() {
            $idProblema = $_GET["id"];
            if (isset($idProblema) && !empty($idProblema)) {
                $modelo = new mProblemas();
                $datosProblema = $modelo->obtenerProblema($idProblema);
                $this->vista = "vDelPregunta.php";
                return $datosProblema;    
            }
            
            else {
                $this->vista = "vAviso.php";
                $this->mensaje = "Error al obtener el problema";
            }
        }

        function altaProblema() {
            if (isset($_POST["idRegion"])) $idRegion = $_POST["idRegion"];
            if (isset($_POST["enunciado"])) $enunciado = trim($_POST["enunciado"]);
            $opciones = $_POST["opciones"] ?? [];

            // Quitar espacios sobrantes a todas las soluciones
            foreach ($opciones as $letra => $solucion) {
                $opciones[$letra] = trim($solucion);
            }

            $this->vista = "vAviso.php";

            if ($this->validar($idRegion, $enunciado, $opciones)) {
                $modelo = new mProblemas();
                $val = $modelo->altaProblema($idRegion, $enunciado, $opciones);

                if ($val) $this->mensaje = "Guardado correctamente";
                else $this->mensaje = "Error al introducir los datos";
                
            }

            else {
                $this->mensaje = "Error al validar los datos. Asegurate de rellenar todos los campos.";
            }
        }

        function modificarProblema() {
            if (isset($_POST["idProblema"])) $idProblema = $_POST["idProblema"];
            if (isset($_POST["idRegion"])) $idRegion = $_POST["idRegion"];
            $idSoluciones = $_POST["idSoluciones"] ?? []; 
            if (isset($_POST["enunciado"])) $enunciado = trim($_POST["enunciado"]);
            $opciones = $_POST["opciones"] ?? [];

            // Quitar espacios sobrantes a todas las soluciones
            foreach ($opciones as $letra => $solucion) {
                $opciones[$letra] = trim($solucion);
            }

            $this->vista = "vAviso.php";

            if ($this->validar($idRegion, $enunciado, $opciones) && !empty($idProblema)) {
                $modelo = new mProblemas();
                $val = $modelo->modificarProblema($idProblema, $idRegion, $enunciado, $opciones, $idSoluciones);

                if ($val) $this->mensaje = "Modificado correctamente";
                else $this->mensaje = "Error al modificar los datos";
            }

            else {
                $this->mensaje = "Error al validar los datos. Asegurate de rellenar todos los campos.";
            }
        }

        function eliminarProblema() {
            $idProblema = $_GET["id"];

            $this->vista = "vAviso.php";

            if (isset($idProblema) && !empty($idProblema)) {
                $modelo = new mProblemas();
                $val = $modelo->eliminarProblema($idProblema);

                if ($val) $this->mensaje = "Pregunta eliminada correctamente junto a sus soluciones.";
                else $this->mensaje = "Error al eliminar la pregunta y sus soluciones.";
            }

            else {
                $this->mensaje = "Error al obtener el problema.";
            }
        }

        function validar($idRegion, $enunciado, $opciones) {
            if ($idRegion > 0 && !empty($enunciado)) {
                // Cuenta las opciones que hay, y la compara con la cuenta de valores únicos en el array
                if (!empty($opciones["A"]) && !empty($opciones["B"]) && !empty($opciones["C"]) && !empty($opciones["D"])) {
                    return true;
                }
                
                else {
                    return false;
                }
            }

            return false;
        }
    }
?>