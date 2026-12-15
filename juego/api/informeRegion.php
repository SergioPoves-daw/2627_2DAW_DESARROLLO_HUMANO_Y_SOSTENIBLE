<?php

function crearInformeRegion(array $juego, int $idRegion): array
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

    // INFORME REGIONAL. Los 57 relatos se guardan en un catálogo local, ajeno a MySQL.
    $archivo = __DIR__ . '/informes/relatos.json';
    $contenido = [];

    // Obtiene todos los datos del JSON y lo guarda en $contenido
    if (is_file($archivo)) {
        $json = @file_get_contents($archivo);
        if ($json !== false) {
            $catalogo = json_decode($json, true);
            $contenido = $catalogo[$idRegion] ?? [];
        }
    }

    // Obtiene el resultado final según el color obtenido
    $escena = $contenido['escenas'][$color] ?? [];
    $decisiones = $juego['decisiones'][$idRegion] ?? [];
    $mejora = null;
    $coste = null;

    foreach ($juego['preguntas'][$idRegion] as $pregunta) {
        $decision = $decisiones[$pregunta['idProblema']] ?? null;
        if ($decision === null) {
            continue;
        }

        $opciones = array_column($pregunta['opciones'], 'texto', 'idSolucion');
        $opcion = $opciones[$decision['idSolucion']];

        foreach ($decision['cambios'] as $cambio) {
            $puntos = (float) $cambio['puntos'];
            if ($puntos === 0.0) {
                continue;
            }

            $signo = $puntos > 0 ? 'positivo' : 'negativo';
            $frase = null;

            // Una frase sobre esta región no se atribuye a una vecina.
            if ($cambio['nombre'] === $region['nombre']) {
                $frase = $contenido['frases'][$opcion][$signo] ?? null;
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

    return [
        'region' => $region['nombre'],
        'antes' => $antes,
        'despues' => $despues,
        'color' => $color,
        'resultado' => $resultado,
        'relato' => $escena['relato'] ?? '',
        'imagen' => $escena['imagen'] ?? null,
        'alt' => $escena['alt'] ?? '',
        'efectos' => array_values(array_filter([$mejora, $coste])),
    ];
}
