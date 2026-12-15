USE 2dawgrupo05;

-- Añadir la primera partida de cada usuario de prueba si aún no figura en el ranking.
INSERT INTO RANKING (idUsuario, idPartida, bienestar_global, duracion_seg)
SELECT demo.idUsuario, demo.idPartida, ROUND(AVG(REGIONES_PARTIDA.bienestar_actual)), demo.duracion_seg
FROM (
    SELECT USUARIOS.idUsuario, MIN(PARTIDAS.idPartida) AS idPartida,
           CASE USUARIOS.nombre_usuario
               WHEN 'demo_abraham' THEN 685
               ELSE 742
           END AS duracion_seg
    FROM USUARIOS
    JOIN PARTIDAS ON PARTIDAS.idUsuario = USUARIOS.idUsuario
    WHERE USUARIOS.nombre_usuario IN ('demo_abraham', 'demo_sergio')
    GROUP BY USUARIOS.idUsuario, USUARIOS.nombre_usuario
) AS demo
JOIN REGIONES_PARTIDA ON REGIONES_PARTIDA.idPartida = demo.idPartida
LEFT JOIN RANKING ON RANKING.idUsuario = demo.idUsuario
WHERE RANKING.idUsuario IS NULL
GROUP BY demo.idUsuario, demo.idPartida, demo.duracion_seg;
