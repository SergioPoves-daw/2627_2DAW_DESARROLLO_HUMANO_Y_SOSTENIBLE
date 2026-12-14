<?php

class Conexion
{
    public function conectar()
    {
        $config = require __DIR__ . '/configDB.php';
        $hosting = $config['bd'];

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            return $this->abrirConexion($hosting);
        } catch (mysqli_sql_exception $errorHosting) {
            error_log('Fallo de conexión con el hosting. Código MySQL: '
                . $errorHosting->getCode());
        }

        $local = [
            'host' => '127.0.0.1',
            'usuario' => 'root',
            'contrasena' => '',
            'nombre' => 'impacto_global',
            'puerto' => 3306,
            'charset' => $hosting['charset'],
        ];

        try {
            return $this->abrirConexion($local);
        } catch (mysqli_sql_exception $errorLocal) {
            error_log('Fallo de conexión con MySQL local. Código MySQL: '
                . $errorLocal->getCode());

            throw new RuntimeException(
                'No se pudo conectar con la base de datos del hosting ni con la local.'
            );
        }
    }

    private function abrirConexion(array $datos): mysqli
    {
        $conexion = new mysqli();
        $conexion->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);

        $conexion->real_connect(
            $datos['host'],
            $datos['usuario'],
            $datos['contrasena'],
            $datos['nombre'],
            (int) $datos['puerto']
        );

        $conexion->set_charset($datos['charset']);

        return $conexion;
    }
}