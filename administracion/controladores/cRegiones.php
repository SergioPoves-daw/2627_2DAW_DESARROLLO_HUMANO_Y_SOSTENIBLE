<?php

require_once __DIR__ . "/../modelos/mRegiones.php";

class cRegiones
{
    private $modelo;
    public $vista;


    public function __construct()
    {
        $this->modelo = new mRegiones();
    }


    public function listar()
    {
        $this->vista = "vRegiones.php";

        return $this->modelo->listar();
    }


    public function modificar()
    {
        $this->vista = "vModificarRegion.php";

        $idRegion = 0;

        if (isset($_POST["idRegion"])) {

            $idRegion = $_POST["idRegion"];

        } else if (isset($_GET["idRegion"])) {

            $idRegion = $_GET["idRegion"];

        }


        $idRegion = filter_var($idRegion, FILTER_VALIDATE_INT);

        if ($idRegion === false || $idRegion <= 0) {

            return null;

        }


        $region = $this->modelo->buscarPorId($idRegion);

        if ($region == null) {

            return null;

        }


        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $archivosSubidos = [];

            try {

                // RECOGER DATOS

                $nombre = "";
                $bienestar = "";
                $contexto = "";


                if (isset($_POST["nombre"]) && is_string($_POST["nombre"])) {

                    $nombre = trim($_POST["nombre"]);

                }


                if (isset($_POST["bienestar_inicial"])) {

                    $bienestar = $_POST["bienestar_inicial"];

                }


                if (isset($_POST["contexto"]) && is_string($_POST["contexto"])) {

                    $contexto = trim($_POST["contexto"]);

                }


                // VALIDAR NOMBRE

                if ($nombre == "" || mb_strlen($nombre) > 100) {

                    throw new Exception(
                        "El nombre debe tener entre 1 y 100 caracteres."
                    );

                }


                // VALIDAR BIENESTAR

                if (!is_numeric($bienestar)
                    || $bienestar < 0
                    || $bienestar > 100) {

                    throw new Exception(
                        "El bienestar debe estar entre 0 y 100."
                    );

                }


                // VALIDAR CONTEXTO

                if ($contexto == "") {

                    throw new Exception(
                        "El contexto no puede estar vacío."
                    );

                }


                // CONSERVAR DATOS ANTERIORES

                $datos = $region;

                $datos["nombre"] = $nombre;

                $datos["bienestar_inicial"] = $bienestar;

                $datos["contexto"] = $contexto;


                // COMPROBAR LAS BANDERAS

                for ($i = 1; $i <= 3; $i++) {

                    $campo = "bandera" . $i;

                    if (isset($_FILES[$campo])) {

                        if ($_FILES[$campo]["error"] != UPLOAD_ERR_NO_FILE) {

                            $ruta = $this->subirBandera($_FILES[$campo]);

                            $datos[$campo] = $ruta;

                            $archivosSubidos[] = $ruta;

                        }

                    }

                }


                // MODIFICAR REGION

                $resultado = $this->modelo->modificar($idRegion, $datos);

                if ($resultado == false) {

                    throw new Exception(
                        "No se pudo modificar la región."
                    );

                }


                header("Location: index.php?controlador=cRegiones&metodo=listar");

                exit;


            } catch (Throwable $error) {

                // ELIMINAR IMAGENES NUEVAS SI FALLA LA OPERACION

                foreach ($archivosSubidos as $archivo) {

                    $ruta = __DIR__ . "/../../juego/" . $archivo;

                    if (is_file($ruta)) {

                        unlink($ruta);

                    }

                }


                // GUARDAR ERROR EN EL REGISTRO DE PHP

                error_log($error->getMessage());


                // MOSTRAR MENSAJE DE ERROR

                if ($error instanceof mysqli_sql_exception) {

                    $region["error"] = "Error al modificar la base de datos.";

                } else if ($error instanceof Exception) {

                    $region["error"] = $error->getMessage();

                } else {

                    $region["error"] = "No se pudo guardar la región.";

                }

            }

        }

        return $region;

    }



    // SUBIR BANDERA

    private function subirBandera($archivo)
    {
        $tamMaximo = 15 * 1024 * 1024;


        // COMPROBAR ERROR DE SUBIDA

        if ($archivo["error"] != UPLOAD_ERR_OK) {

            throw new Exception(
                "Error al subir la bandera."
            );

        }


        // COMPROBAR TAMAÑO

        if ($archivo["size"] <= 0 || $archivo["size"] > $tamMaximo) {

            throw new Exception(
                "La imagen no puede superar los 15 MB."
            );

        }


        // COMPROBAR EXTENSION

        $extension = pathinfo($archivo["name"], PATHINFO_EXTENSION);

        $extension = strtolower($extension);

        if ($extension != "png") {

            throw new Exception(
                "Solo se permiten imágenes PNG."
            );

        }


        // COMPROBAR TIPO MIME

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $tipo = $finfo->file($archivo["tmp_name"]);

        if ($tipo != "image/png") {

            throw new Exception(
                "El archivo no es un PNG válido."
            );

        }


        // COMPROBAR IMAGEN

        $imagen = getimagesize($archivo["tmp_name"]);

        if ($imagen == false || $imagen[2] != IMAGETYPE_PNG) {

            throw new Exception(
                "La imagen no es válida."
            );

        }


        // GENERAR NOMBRE UNICO

        $nombreArchivo = bin2hex(random_bytes(16)) . ".png";


        // CARPETA DE BANDERAS

        $carpeta = __DIR__ . "/../../juego/img/banderas/";

        if (!is_dir($carpeta) || !is_writable($carpeta)) {

            throw new Exception(
                "No se puede escribir en la carpeta de banderas."
            );

        }


        $destino = $carpeta . $nombreArchivo;


        // GUARDAR IMAGEN

        $resultado = move_uploaded_file(
            $archivo["tmp_name"],
            $destino
        );

        if ($resultado == false) {

            throw new Exception(
                "No se pudo guardar la bandera."
            );

        }


        return "img/banderas/" . $nombreArchivo;

    }



    // METODOS PARA LA API

    public function listarRegiones()
    {
        return $this->modelo->listar();
    }


    public function verRegion()
    {
        $idRegion = 0;

        if (isset($_GET["idRegion"])) {

            $idRegion = $_GET["idRegion"];

        }

        $idRegion = filter_var($idRegion, FILTER_VALIDATE_INT);

        if ($idRegion === false || $idRegion <= 0) {

            return null;

        }

        return $this->modelo->buscarPorId($idRegion);
    }

}