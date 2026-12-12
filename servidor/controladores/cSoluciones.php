<?php
    require_once __DIR__ . "/../modelos/mSoluciones.php";
    require_once __DIR__ . "/../modelos/mRegiones.php";

    class cSoluciones {
        public $vista;
        public $mensaje;

        function listar() {
            $modelo = new mSoluciones();
            $soluciones = $modelo->obtenerSoluciones();

            $this->vista = "vSoluciones.php";

            if (count($soluciones) > 0) return $soluciones;
            else $soluciones = "No hay ninguna solución aún.";
        }

        function obtenerModSolucion() {
            if (isset($_GET["id"])) $idSolucion = $_GET["id"];
            $modeloS = new mSoluciones();
            $modeloR = new mRegiones();
            
            $datos = [
                "solucion" => $modeloS->obtenerSolucion($idSolucion);,
                "regiones" => $modeloR->obtenerRegiones();
            ];
            
            
            if (count($soluciones) > 0) {
                $this->vista = "vModSolucion.php";
                return $soluciones;
            }

            else {
                $this->vista = "vAviso.php";
                $this->mensaje = "No existe ninguna solución";
            }
        }

        function obtenerSolucionesOpciones() {
            $modelo = new mSoluciones();
            $soluciones = $modelo->obtenerSolucionesGeneral();

            if (count($soluciones) <= 0) {
                $this->vista = "vAviso.php";
                $this->mensaje = "No existe ninguna solución";
            }

            else return $soluciones;
        }
    }
?>