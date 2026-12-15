<?php

// Preparamos la escena y destacamos la mayor mejora y el mayor coste de las decisiones.
function crearInformeRegion($juego, $idRegion)
{
    $region = $juego['regiones'][$idRegion];
    $antes = (float) $region['bienestar_al_empezar'];
    $despues = (float) $region['bienestar_actual'];

    if ($despues > 70) {
        $color = 'verde';
        $resultado = 'Región solucionada bien';
    } elseif ($despues >= 40) {
        $color = 'naranja';
        $resultado = 'Región solucionada con un resultado regular';
    } else {
        $color = 'rojo';
        $resultado = 'Región solucionada con un resultado insatisfactorio';
    }

    // Si no se puede leer el catálogo, mostramos el balance sin relato ni imagen.
    $archivo = __DIR__ . '/informes/relatos.json';
    $contenido = [];

    // Obtiene todos los datos del JSON y lo guarda en $contenido
    if (is_file($archivo)) {
        $json = @file_get_contents($archivo);
        if ($json !== false) {
            $catalogo = json_decode($json, true);
            if (isset($catalogo[$idRegion])) {
                $contenido = $catalogo[$idRegion];
            }
        }
    }

    // Obtiene el resultado final según el color obtenido
    $escena = [];
    if (isset($contenido['escenas'][$color])) {
        $escena = $contenido['escenas'][$color];
    }

    $decisiones = [];
    if (isset($juego['decisiones'][$idRegion])) {
        $decisiones = $juego['decisiones'][$idRegion];
    }
    $mejora = null;
    $coste = null;

    foreach ($juego['preguntas'][$idRegion] as $pregunta) {
        $idProblema = $pregunta['idProblema'];
        if (!isset($decisiones[$idProblema])) {
            continue;
        }
        $decision = $decisiones[$idProblema];

        $opciones = array_column($pregunta['opciones'], 'texto', 'idSolucion');
        $opcion = $opciones[$decision['idSolucion']];

        foreach ($decision['cambios'] as $cambio) {
            $puntos = (float) $cambio['puntos'];
            if ($puntos === 0.0) {
                continue;
            }

            $signo = 'negativo';
            if ($puntos > 0) {
                $signo = 'positivo';
            }
            $frase = null;

            // Una frase sobre esta región no se atribuye a una vecina.
            if ($cambio['nombre'] === $region['nombre'] && isset($contenido['frases'][$opcion][$signo])) {
                $frase = $contenido['frases'][$opcion][$signo];
            }

            $efecto = [
                'region' => $cambio['nombre'],
                'puntos' => $puntos,
                'opcion' => $opcion,
                'frase' => $frase,
            ];

            if ($puntos > 0 && ($mejora === null || $puntos > $mejora['puntos'])) {
                $mejora = $efecto;
            }

            if ($puntos < 0 && ($coste === null || $puntos < $coste['puntos'])) {
                $coste = $efecto;
            }
        }
    }

    $efectos = [];
    if ($mejora !== null) {
        $efectos[] = $mejora;
    }
    if ($coste !== null) {
        $efectos[] = $coste;
    }

    $informe = [
        'region' => $region['nombre'],
        'antes' => $antes,
        'despues' => $despues,
        'color' => $color,
        'resultado' => $resultado,
        'relato' => '',
        'imagen' => null,
        'alt' => '',
        'efectos' => $efectos,
    ];

    foreach (['relato', 'imagen', 'alt'] as $campo) {
        if (isset($escena[$campo])) {
            $informe[$campo] = $escena[$campo];
        }
    }

    return $informe;
}
