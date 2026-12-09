USE impacto_global;

-- Añadir la primera partida de cada usuario de prueba si aún no figura en el ranking.
INSERT INTO RANKING (idUsuario, idPartida, bienestar_global, duracion_seg)
SELECT demo.idUsuario, demo.idPartida, ROUND(AVG(rp.bienestar_actual), 2), demo.duracion_seg
FROM (
    SELECT u.idUsuario, MIN(p.idPartida) AS idPartida,
           CASE u.nombre_usuario WHEN 'demo_abraham' THEN 685 ELSE 742 END AS duracion_seg
    FROM USUARIOS u
    JOIN PARTIDAS p ON p.idUsuario = u.idUsuario
    WHERE u.nombre_usuario IN ('demo_abraham', 'demo_sergio')
    GROUP BY u.idUsuario, u.nombre_usuario
) AS demo
JOIN REGIONES_PARTIDA rp ON rp.idPartida = demo.idPartida
LEFT JOIN RANKING r ON r.idUsuario = demo.idUsuario
WHERE r.idUsuario IS NULL
GROUP BY demo.idUsuario, demo.idPartida, demo.duracion_seg;
