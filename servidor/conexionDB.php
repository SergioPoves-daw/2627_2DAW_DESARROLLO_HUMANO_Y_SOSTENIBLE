<?php

class Conexion
{
    public function conectar()
    {
        $config = require __DIR__ . '/configDB.php';
        $bd = $config['bd'];

        // Lanzar una excepción si falla una operación de MySQL.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conexion = new mysqli(
            $bd['host'],
            $bd['usuario'],
            $bd['contrasena'],
            $bd['baseDeDatos'],
            $bd['puerto']
        );

        $conexion->set_charset($bd['utf8mb4']);

        return $conexion;
    }
}
