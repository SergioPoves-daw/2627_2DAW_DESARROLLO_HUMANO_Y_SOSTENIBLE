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
        $idRegion = $_POST["idRegion"] ?? $_GET["idRegion"] ?? 0;
        $region = $this->modelo->buscarPorId($idRegion);
        if ($region === null)
        {
            return null;
        }

        if(isset($_POST['guardar']))
            {
                $archivosNuevos=[];

                try
                {
                    $nombre = trim($_POST["nombre"] ?? "");
                    $bienestar = $_POST["bienestar_inicial"] ?? "";
                    $contexto = trim($_POST["contexto"] ?? "");
                    //Validar datos
                    if ($nombre == "" || $contexto == "")
                    {
                        throw new Exception("Debes rellenar todos los campos.");
                    }
                    if (mb_strlen($nombre) > 100)
                    {
                        throw new Exception("El nombre no puede superar los 100 caracteres.");
                    }
                    if (!is_numeric($bienestar) ||$bienestar < 0 || $bienestar > 100)
                    {
                        throw new Exception("El bienestar debe estar entre 0 y 100.");
                    }
                    //Prepara los datos
                    $datos = $region;
                    $datos["nombre"] = $nombre;
                    $datos["bienestar_inicial"] = $bienestar;
                    $datos["contexto"] = $contexto;
                    //Procesar las banderas
                    for ($i = 1; $i <= 3; $i++)
                    {
                        $campo = "bandera" . $i;
                        if (isset($_FILES[$campo]) &&
                            $_FILES[$campo]["error"] != UPLOAD_ERR_NO_FILE)
                        {
                            $ruta = $this->subirBandera($_FILES[$campo]);
                            $datos[$campo] = $ruta;
                            $archivosNuevos[] = $ruta;

                        }

                    }
                    //Actualiza base de datos
                    $this->modelo->modificar($idRegion, $datos);
                    header("Location: index.php?controlador=cRegiones&metodo=listar");
                    exit;

                }
                catch(Exception $error)
                {
                    //Eliminar archivos nuevos si falla la operacion
                     foreach ($archivosNuevos as $archivo)
                    {

                        $ruta = __DIR__ . "/../" . $archivo;
                        if (is_file($ruta))
                        {
                            unlink($ruta);
                        }

                    }
                    $region["error"] = $error instanceof mysqli_sql_exception
                        ? "No se pudo actualizar la región."
                        : $error->getMessage();
                    return $region;
                }

            }
            return $region;
    }

    private function subirBandera($archivo)
    {
        // Comprueba errores de subida
        if ($archivo["error"] != UPLOAD_ERR_OK)
        {
            throw new Exception("Se ha producido un error al subir la bandera.");
        }
        // Comprueba tamaño maximo
        $tamanoMaximo = 15*1024*1024;
        if ($archivo["size"] > $tamanoMaximo)
        {
            throw new Exception("La bandera no puede superar los 15 MB.");
        }
        // Comprueba extension
        $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
        if ($extension != "png")
        {
            throw new Exception("Solo se permiten archivos PNG.");
        }
        // Comprueba el tipo real de un archivo

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo["tmp_name"]);
        if ($tipo != "image/png")
        {
            throw new Exception("El archivo seleccionado no es una imagen PNG válida.");
        }
        // Comprueba que es PNG
        $informacion = getimagesize($archivo["tmp_name"]);
        if ($informacion === false ||$informacion[2] != IMAGETYPE_PNG)
        {
            throw new Exception("La imagen PNG no es válida.");
        }
        // Genera un nombre unico
        $nombreArchivo = bin2hex(random_bytes(16)) . ".png";
        
        $destino = __DIR__ . "/../banderas/" . $nombreArchivo;
        // Guarda el archivo
        if (!move_uploaded_file($archivo["tmp_name"], $destino))
        {
            throw new Exception("No se ha podido guardar la bandera.");
        }


        // Devuelve la ruta para la base de datos

        return "banderas/" . $nombreArchivo;
    }



    // Lecturas en JSON que usa el cliente del juego.
    public function listarRegiones()
    {
        return $this->modelo->listar();
    }

    public function verRegion()
    {
        return $this->modelo->buscarPorId($_GET["idRegion"]);
    }
}
?>