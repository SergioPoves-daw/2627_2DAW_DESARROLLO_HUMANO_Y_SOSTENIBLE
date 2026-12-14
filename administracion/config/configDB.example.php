<?php

return [
    'bd' => [
        'host' => '127.0.0.1',
        'usuario' => 'root',
        'contrasena' => '',
        'nombre' => 'impacto_global',
        'puerto' => 3306,
        'charset' => 'utf8mb4',
    ],

    'carpetas' => [
        'controladores' => dirname(__DIR__) . '/controladores/',
    ],

    'api' => [
        'controladorPorDefecto' => 'cAdmin',
        'metodoPorDefecto' => 'listar',

        // Métodos a los que se puede acceder a través de index.php.
        'rutas' => [
            'cAdmin' => ['listar'],
            'cRegiones' => ['listar', 'modificar', 'listarRegiones', 'verRegion'],
            'cPartidas' => ['listar', 'modificar', 'listarPartidas', 'verPartida', 'jugar'],
            'cRanking' => ['listar'],
            'cUsuario' => ['listar', 'obtenerMod', 'obtenerDel', 'eliminar'],
            'cProblemas' => ['listar', 'mostrarAltaProblema', 'mostrarModificarProblema', 'mostrarEliminarProblema', 'eliminarProblema'],
            'cSoluciones' => ['listar', 'obtenerModSolucion']
        ],

        // Los formularios envían estas acciones por POST.
        'rutasPost' => [
            'cAdmin' => ['entrar', 'salir'],
            'cRegiones' => ['modificar'],
            'cPartidas' => ['modificar', 'borrarPartida'],
            'cRanking' => ['borrar'],
            'cUsuario' => ['registro', 'alta', 'modificar'],
            'cProblemas' => ['altaProblema', 'modificarProblema'],
            'cSoluciones' => ['altaSolucion', 'modificarSolucion']
        ],
    ],
];