<?php

require_once __DIR__ . "/../modelos/mPartidas.php";

class cPartidas
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new mPartidas();
    }
    
    // Obtenemos las partidas y calculamos su progreso.
    public function listar()
    {
        $this->vista = "vPartidas.php";

        $partidas = $this->modelo->listar();

        foreach ($partidas as $indice => $partida) {
            $juego = null;

            if (isset($partida["estado_juego"])) {
                $juego = json_decode($partida["estado_juego"], true);
            }

            $partidas[$indice]["tieneProgreso"] = false;

            if (empty($juego["regiones"]) || !is_array($juego["regiones"])) {
                continue;
            }

            $sumaBienestar = 0;
            $completadas = 0;
            $respondidas = 0;
            $totalPreguntas = 0;
            $totalRegiones = count($juego["regiones"]);

            // Calculamos las estadísticas de la partida.
            foreach ($juego["regiones"] as $region) {
                $sumaBienestar += $region["bienestar_actual"];
                $respondidas += $region["respondidos"];

                if ($region["estado"] == "completada") {
                    $completadas++;
                }
            }

            // Contamos las preguntas sorteadas.
            if (isset($juego["preguntas"]) && is_array($juego["preguntas"])) {
                foreach ($juego["preguntas"] as $preguntas) {
                    if (is_array($preguntas)) {
                        $totalPreguntas += count($preguntas);
                    }
                }
            }

            $bienestarGlobal = round($sumaBienestar / $totalRegiones, 2);

            $progreso = 0;

            if ($totalPreguntas > 0) {
                $progreso = round(($respondidas / $totalPreguntas) * 100, 2);
            }

            // Obtenemos el nombre de la región activa.
            $regionActiva = "Ninguna";

            if (isset($juego["regionActiva"])) {
                $idRegion = $juego["regionActiva"];

                if (isset($juego["regiones"][$idRegion])) {
                    $regionActiva = $juego["regiones"][$idRegion]["nombre"];
                }
            }

            // Añadimos los datos que necesitamos en la vista.
            $partidas[$indice]["tieneProgreso"] = true;
            $partidas[$indice]["bienestarGlobal"] = $bienestarGlobal;
            $partidas[$indice]["completadas"] = $completadas;
            $partidas[$indice]["totalRegiones"] = $totalRegiones;
            $partidas[$indice]["respondidas"] = $respondidas;
            $partidas[$indice]["totalPreguntas"] = $totalPreguntas;
            $partidas[$indice]["regionActiva"] = $regionActiva;
            $partidas[$indice]["progreso"] = $progreso;
        }

        return $partidas;
    }

    // Mostramos la última partida con sus datos asociados.
    public function jugar()
    {
        $this->vista = "vJugar.php";
        $partidas = $this->modelo->listar();
        if (empty($partidas)) {
            return null;
        }

        return $this->modelo->buscarPorId($partidas[0]["idPartida"]);
    }

    // Mostramos los datos de la partida o guardamos los cambios.
    public function modificar()
    {
        $this->vista = "vModificarPartida.php";

        $idPartida = 0;

        if (isset($_POST["idPartida"])) {
            $idPartida = $_POST["idPartida"];
        } elseif (isset($_GET["idPartida"])) {
            $idPartida = $_GET["idPartida"];
        }

        $idPartida = filter_var($idPartida, FILTER_VALIDATE_INT);

        if (!$idPartida || $idPartida < 1) {
            return null;
        }

        // Comprobamos los datos enviados desde el formulario.
        if (isset($_POST["guardar"])) {
            if (!isset($_POST["fecha"], $_POST["ranura"],
                $_POST["regiones"], $_POST["revision"])) {

                $this->vista = "vAviso.php";
                return "Faltan datos de la partida.";
            }

            // Validamos la fecha.
            $fecha = $_POST["fecha"];

            if (!is_string($fecha)) {
                $this->vista = "vAviso.php";
                return "La fecha no es válida.";
            }

            $fechaValida = DateTime::createFromFormat("Y-m-d H:i:s", $fecha);

            if (!$fechaValida || $fechaValida->format("Y-m-d H:i:s") !== $fecha) {
                $this->vista = "vAviso.php";
                return "La fecha no es válida.";
            }

            // Recogemos los datos de las regiones.
            $regiones = $_POST["regiones"];

            if (!is_array($regiones) || empty($regiones)) {
                $this->vista = "vAviso.php";
                return "Los datos de las regiones no son válidos.";
            }

            foreach ($regiones as $region) {
                if (!is_array($region) ||
                    !isset($region["bienestar_inicial"], $region["bienestar_actual"])) {
                    $this->vista = "vAviso.php";
                    return "Faltan datos de bienestar.";
                }
            }

            // Guardamos los cambios mediante el modelo.
            try {
                $this->modelo->modificar($idPartida, $_POST, $regiones);
            } catch (mysqli_sql_exception $error) {
                $this->vista = "vAviso.php";
                return "No se pudo actualizar la partida.";
            } catch (RuntimeException $error) {
                $this->vista = "vAviso.php";
                return $error->getMessage();
            }

            header("Location: index.php?controlador=cPartidas");
            exit;
        }

        // Obtenemos la partida para mostrarla en el formulario.
        $partida = $this->modelo->buscarPorId($idPartida);

        if ($partida === null) {
            return null;
        }

        // Convertimos el JSON para consultar el progreso del jugador.
        $partida["juego"] = json_decode($partida["estado_juego"] ?? "", true);

        if (!is_array($partida["juego"])) {
            $this->vista = "vAviso.php";
            return "Esta partida no tiene progreso recuperable.";
        }

        return $partida;
    }

    public function obtenerTablas()
    {
        return $this->modelo->obtenerTablas();
    }

    // Volvemos al listado solo si se ha podido borrar la partida.
    public function borrarPartida()
    {
        if (!$this->modelo->eliminarPartida($_POST["idPartida"])) {
            http_response_code(404);
            $this->vista = "vAviso.php";
            return "Partida no encontrada.";
        }

        header("Location: index.php?controlador=cPartidas");
        exit;
    }

    // Devolvemos al juego las partidas del usuario conectado.
    public function listarPartidas()
    {
        if (!isset($_SESSION["idJugador"])) {
            http_response_code(401);

            return ["error" => "Debes iniciar sesión."];
        }

        $idUsuario = $_SESSION["idJugador"];

        return $this->modelo->listarPartidasJugador($idUsuario);
    }

    // Comprobamos el identificador y buscamos la partida de ese jugador.
    public function verPartida()
    {
        if (!isset($_SESSION["idJugador"])) {
            http_response_code(401);

            return ["error" => "Debes iniciar sesión."];
        }

        if (!isset($_GET["idPartida"])) {
            http_response_code(400);

            return ["error" => "No se ha seleccionado una partida."];
        }

        $idPartida = filter_var($_GET["idPartida"], FILTER_VALIDATE_INT);

        if ($idPartida === false || $idPartida <= 0) {
            http_response_code(400);

            return ["error" => "Identificador incorrecto."];
        }

        $idUsuario = $_SESSION["idJugador"];

        $partida = $this->modelo->buscarPorId($idPartida, $idUsuario);

        if ($partida == null) {
            http_response_code(404);

            return ["error" => "Partida no encontrada."];
        }

        // El JSON completo queda en el servidor para reanudar la partida.
        return [
            "idPartida" => $partida["idPartida"],
            "ranura" => $partida["ranura"],
            "ultimo_guardado" => $partida["ultimo_guardado"],
            "estado" => $partida["estado"],
            "regiones" => $partida["REGIONES_PARTIDA"]
        ];
    }
}
