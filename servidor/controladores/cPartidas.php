<?php

require_once __DIR__ . '/../modelos/mPartidas.php';

class cPartidas
{
    public function verPartida()
    {
        // Usar el usuario de la sesión, igual que en listarPartidas().
        if (!isset($_SESSION['idUsuario'])) {
            http_response_code(401);
            return ['error' => 'Tienes que iniciar sesión'];
        }

        // Leer el ID de la partida solicitada y validar el dato.
        $idPartida = filter_input(
            INPUT_GET,
            'idPartida',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($idPartida === null || $idPartida === false) {
            http_response_code(400);
            return ['error' => 'Indica un idPartida válido'];
        }

        $modelo = new mPartidas();
        $partida = $modelo->obtenerPartida($idPartida, $_SESSION['idUsuario']);

        // La consulta solo encuentra partidas del usuario de la sesión.
        if ($partida === null) {
            http_response_code(404);
            return ['error' => 'Partida no encontrada'];
        }

        // Devolver la partida con sus regiones guardadas.
        return $partida;
    }

    public function modificarPartida()
    {
        // Aceptar cambios solo por POST y con un usuario en sesión.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return ['error' => 'Usa POST para modificar una partida'];
        }

        if (!isset($_SESSION['idUsuario'])) {
            http_response_code(401);
            return ['error' => 'Tienes que iniciar sesión'];
        }

        $idPartida = filter_input(
            INPUT_POST,
            'idPartida',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $modoInicio = trim(filter_input(INPUT_POST, 'modo_inicio') ?? '');

        // La columna admite hasta 30 caracteres.
        if (!$idPartida || $modoInicio === '' || mb_strlen($modoInicio) > 30) {
            http_response_code(400);
            return ['error' => 'Indica un idPartida y un modo de inicio válidos'];
        }

        $modelo = new mPartidas();

        // El dueño de la partida se obtiene de la sesión.
        if (!$modelo->actualizarPartida($idPartida, $_SESSION['idUsuario'], $modoInicio)) {
            http_response_code(404);
            return ['error' => 'Partida no encontrada'];
        }

        return ['mensaje' => 'Partida actualizada'];
    }

    public function borrarPartida()
    {
        // Evitar que abrir un enlace pueda borrar una partida.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return ['error' => 'Usa POST para borrar una partida'];
        }

        if (!isset($_SESSION['idUsuario'])) {
            http_response_code(401);
            return ['error' => 'Tienes que iniciar sesión'];
        }

        $idPartida = filter_input(
            INPUT_POST,
            'idPartida',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$idPartida) {
            http_response_code(400);
            return ['error' => 'Indica un idPartida válido'];
        }

        $modelo = new mPartidas();

        try {
            if (!$modelo->eliminarPartida($idPartida, $_SESSION['idUsuario'])) {
                http_response_code(404);
                return ['error' => 'Partida no encontrada'];
            }
        } catch (mysqli_sql_exception $error) {
            error_log($error->getMessage());
            http_response_code(500);
            return ['error' => 'No se pudo borrar la partida'];
        }

        return ['mensaje' => 'Partida borrada'];
    }
}
