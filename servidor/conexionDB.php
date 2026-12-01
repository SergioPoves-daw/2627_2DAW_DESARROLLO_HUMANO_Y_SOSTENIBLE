<?php

class Conexion
{
    public function conectar()
    {
        // Datos de la base de datos local.
        $servidor = 'localhost';
        $usuario = 'root';
        $contrasena = '';
        $baseDeDatos = 'impacto_global';

        // Abrir la conexión con MySQL.
        $conexion = new mysqli($servidor, $usuario, $contrasena, $baseDeDatos);

        // Configurar la conexión para que lea bien los acentos y la ñ.
        $conexion->set_charset('utf8mb4');

        // Devolver la conexión al modelo.
        return $conexion;
    }
}
