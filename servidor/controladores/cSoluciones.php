<?php
    require_once __DIR__ . "/../modelos/mSoluciones.php";
    require_once __DIR__ . "/../modelos/mRegiones.php";

    class cSoluciones {
        public $vista;
        public $mensaje;

        function listar() {
            $modelo = new mSoluciones();
            $soluciones = [
                "soluciones" => $modelo->obtenerSoluciones(),
                "valido" => true
            ];
            $this->vista = "vSoluciones.php";

            if (count($soluciones["soluciones"]) > 0) return $soluciones;

            else return $soluciones = ["soluciones" => "No existe ninguna solución.",
                                        "valido" => false
                                        ];
        }

        function obtenerModSolucion() {
            if (isset($_GET["id"])) $idSolucion = $_GET["id"];
            $modeloS = new mSoluciones();
            $modeloR = new mRegiones();
            
            $datos = [
                "solucion" => $modeloS->obtenerSolucion($idSolucion),
                "regiones" => $modeloR->listar(),
            ];
            
            
            if (count($datos["solucion"]) > 0) {
                $this->vista = "vModSolucion.php";
                return $datos;
            }

            else {
                $this->vista = "vAviso.php";
                $this->mensaje = "No existe esa solución";
            }
        }

        function modificarSolucion() {
            if (isset($_POST["idSolucion"])) $idSolucion = $_POST["idSolucion"];
            if (isset($_POST["solucion"])) $solucion = trim($_POST["solucion"]);
            if (isset($_POST["region"])) $idRegion = $_POST["region"];
            if (isset($_POST["puntosPositivos"])) $pMax = $_POST["puntosPositivos"];
            if (isset($_POST["puntosNegativos"])) $pMin = $_POST["puntosNegativos"];

            $this->vista = "vAviso.php";

            if ($this->validar($idSolucion, $solucion, $idRegion, $pMax, $pMin)) {
                $modelo = new mSoluciones();
                $val = $modelo->modificarSolucion($idRegion, $idSolucion, $solucion, $pMin, $pMax);
                if ($val) $this->mensaje = "Solución modificada correctamente";
                else $this->mensaje = "Error al modificar";
            }

            else {
                $this->mensaje = "Error al validar. Comprueba que todos los campos tengan datos válidos";
            }
        }

        function obtenerSolucionesOpciones() {
            $modelo = new mSoluciones();
            $soluciones = $modelo->obtenerSolucionesLetras();

            if (count($soluciones) <= 0) {
                $this->vista = "vAviso.php";
                $this->mensaje = "No existe ninguna solución";
            }

            else return $soluciones;
        }

        function validar($idSolucion, $solucion, $idRegion, $pMax, $pMin) {
            if ($idSolucion > 0 && $idRegion > 0 && ($pMin > -100 && $pMax < 100) && !empty($solucion)) {
                return true;
            }
            return false;
        }
    }
?>