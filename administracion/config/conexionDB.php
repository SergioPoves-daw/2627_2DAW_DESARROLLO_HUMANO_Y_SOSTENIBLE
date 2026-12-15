<?php

class Conexion
{
    public function conectar()
    {
        $config = require __DIR__ . '/configDB.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        return $this->abrirConexion($config['bd']);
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