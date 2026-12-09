<?php

return [
    'bd' => [
        'host' => 'localhost',
        'usuario' => 'root',
        'contrasena' => '',
        'nombre' => 'impacto_global',
        'puerto' => 3306,
        'charset' => 'utf8mb4',
    ],

    'carpetas' => [
        'controladores' => __DIR__ . '/controladores/',
    ],

    'api' => [
        'controladorPorDefecto' => 'cRegiones',
        'metodoPorDefecto' => 'listarRegiones',

        // Métodos a los que se puede acceder a través de index.php.
        // Métodos a los que se puede acceder a través de index.php.
        'rutas' => [
            'cRegiones' => ['listarRegiones', 'verRegion', 'modificarRegion'],
            'cPartidas' => ['listarPartidas', 'verPartida', 'modificarPartida', 'borrarPartida'],
        ],
    ],
];
