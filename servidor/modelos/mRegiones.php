<?php

// Cargar el archivo que contiene la clase Conexion
require_once __DIR__ . '/../conexionDB.php';

class mRegiones
{
    public function obtenerRegiones()
    {
        // Conectar con la BDD (por ahora, la local)
        $objetoConexion = new Conexion();
        $conexion = $objetoConexion->conectar();

        // SQL para seleccionar todas las regiones
        $sql = "SELECT idRegion, nombre, bienestar_inicial, contexto, imagen
                FROM REGIONES
                ORDER BY idRegion";

        // Ejecutar el SQL y preparar el array donde se guardarán las regiones
        $resultado = $conexion->query($sql);
        $regiones = [];

        // Mientras queden filas en el resultado, guardar cada fila
        // como un array asociativo dentro del array $regiones.
        // Ejemplo de una fila:
        // [
        //     'idRegion' => '1',
        //     'nombre' => 'Europa Meridional',
        //     'bienestar_inicial' => '70',
        //     'contexto' => 'La región afronta sequías y olas de calor.',
        //     'imagen' => 'img/europa-meridional.png'
        // ]

        while ($fila = $resultado->fetch_assoc()) {
            $regiones[] = $fila;
        }

        // Devolver el array de regiones al controlador de PHP
        return $regiones;
    }
}