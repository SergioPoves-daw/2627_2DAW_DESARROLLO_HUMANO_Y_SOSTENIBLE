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

            $datos = [
                "problemas" => $problemas,  // Lista de problemas para mostrar la lista
                "regiones" => $regiones,    // Lista de regiones para asignar una región a un problema
                "soluciones" => null,
                "idProblema" => null,       // No hay ningún problema a gestionar
                "editable" => false         // Si es editable en la vista será "", si no, disabled
            ];

            return $datos;
        }

        function altaProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();
            $modeloS = new mSoluciones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();
            $soluciones = $modeloS->obtenerSolucionesGeneral();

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

        function modificarProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();
            $modeloS = new mSoluciones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar(); // Obtener las regiones
            $soluciones = $modeloS->obtenerSolucionesGeneral();

            $idProblema = $modeloP->obtenerProblema($_GET["id"]); // Obtener el id del problema

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,      // Lista de problemas para mostrar la lista
                "regiones" => $regiones,        // Lista de regiones para asignar una región a un problema
                "soluciones" => $soluciones,
                "idProblema" => $idProblema,    // Localizar el problema que se va a gestionar
                "editable" => true              // Si es editable en la vista será "", si no, disabled
            ];

            return $datos;
        }
    }
?>