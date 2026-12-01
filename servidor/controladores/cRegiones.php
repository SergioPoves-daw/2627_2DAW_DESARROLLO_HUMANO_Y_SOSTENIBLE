<?php

// Cargar el archivo que contiene la clase mRegiones
require_once __DIR__ . '/../modelos/mRegiones.php';

class cRegiones
{
    public function listarRegiones()
    {
        // Crear un objeto del modelo de regiones
        $modelo = new mRegiones();

        // Pedir al modelo todas las regiones y guardar el array que devuelve
        $regiones = $modelo->obtenerRegiones();

        // Devolver el array a index.php para que lo convierta en JSON
        return $regiones;
    }
}