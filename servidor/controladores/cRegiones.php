<?php

// Cargar el archivo que contiene la clase mRegiones
require_once __DIR__ . '/../modelos/mRegiones.php';

class cRegiones
{
    public function verRegion()
    {
        // Leer el ID de la URL y comprobar que sea un entero positivo.
        $idRegion = filter_input(
            INPUT_GET,
            'idRegion',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($idRegion === null || $idRegion === false) {
            http_response_code(400);
            return ['error' => 'Indica un idRegion válido'];
        }

        // Pedir al modelo la región que se quiere abrir.
        $modelo = new mRegiones();
        $region = $modelo->obtenerRegion($idRegion);

        if ($region === null) {
            http_response_code(404);
            return ['error' => 'La región no existe'];
        }

        // index.php convertirá la región en JSON.
        return $region;
    }

    public function modificarRegion()
    {
        // Las modificaciones llegan por POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return ['error' => 'Usa POST para modificar una región'];
        }

        // Leer los campos enviados por el formulario.
        $idRegion = filter_input(
            INPUT_POST,
            'idRegion',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $bienestar = filter_input(INPUT_POST, 'bienestar_inicial', FILTER_VALIDATE_FLOAT);

        $nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
        $contexto = trim(filter_input(INPUT_POST, 'contexto') ?? '');
        $imagen = trim(filter_input(INPUT_POST, 'imagen') ?? '');

        // Validar el ID y los tamaños que admite la base de datos.
        if (
            !$idRegion || $nombre === '' || mb_strlen($nombre) > 100
            || $contexto === '' || strlen($contexto) > 65535
            || mb_strlen($imagen) > 255
        ) {
            http_response_code(400);
            return ['error' => 'Revisa el ID, el nombre, el contexto y la imagen'];
        }

        // El cero es válido. Comprobamos false y null por separado.
        if ($bienestar === false || $bienestar === null || $bienestar < 0 || $bienestar > 100) {
            http_response_code(400);
            return ['error' => 'El bienestar inicial debe estar entre 0 y 100'];
        }

        // La imagen es opcional y la columna admite NULL.
        if ($imagen === '') {
            $imagen = null;
        }

        $modelo = new mRegiones();

        if (!$modelo->actualizarRegion($idRegion, $nombre, $bienestar, $contexto, $imagen)) {
            http_response_code(404);
            return ['error' => 'La región no existe'];
        }

        return ['mensaje' => 'Región actualizada'];
    }
}
