<?php
    require_once __DIR__ . "/../modelos/mSoluciones.php";

    class cSoluciones {
        public $vista;
        public $mensaje;

        function obtenerSolucionesOpciones() {
            $modelo = new mSoluciones();

            $soluciones = $modelo->obtenerSolucionesGeneral();

            return $soluciones;
        }
    }
?>