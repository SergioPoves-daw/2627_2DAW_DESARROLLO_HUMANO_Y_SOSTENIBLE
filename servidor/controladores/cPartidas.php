<?php

require_once __DIR__ . '/../modelos/mPartidas.php';

class cPartidas
{
    public function listarPartidas()
    {
        // Comprobar que hay un usuario conectado
        if (!isset($_SESSION['idUsuario'])) {
            http_response_code(401);
            return ['error' => 'Tienes que iniciar sesión'];
        }

        // Pedir al modelo las partidas de ese usuario.
        $idUsuario = $_SESSION['idUsuario'];
        $modelo = new mPartidas();
        $partidas = $modelo->obtenerPartidas($idUsuario);

        // index.php convertirá el array en JSON
        return $partidas;
    }
}