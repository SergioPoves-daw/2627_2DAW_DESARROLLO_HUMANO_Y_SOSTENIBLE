<?php
    require_once __DIR__ . '/../modelos/mProblemas.php';
    require_once __DIR__ . '/../modelos/mRegiones.php';
    
    class cProblemas {
        public $vista;
        public $mensaje;

        function listar() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,
                "regiones" => $regiones,
                "idProblema" => null,
                "editable" => false
            ];

            return $datos;
        }

        function altaProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,
                "regiones" => $regiones,
                "idProblema" => null,
                "editable" => true
            ];

            return $datos;
        }

        function modificarProblema() {
            $modeloP = new mProblemas();
            $modeloR = new mRegiones();

            $problemas = $modeloP->obtenerProblemas();
            $regiones = $modeloR->listar();

            $idProblema = $modeloP->obtenerProblema($_GET["id"]);

            $this->vista = "vPreguntas.php";

            $datos = [
                "problemas" => $problemas,
                "regiones" => $regiones,
                "idProblema" => $idProblema,
                "editable" => true
            ];

            return $datos;
        }
    }
?>