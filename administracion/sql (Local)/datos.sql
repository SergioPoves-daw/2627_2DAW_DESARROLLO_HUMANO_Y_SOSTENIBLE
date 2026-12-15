-- Los usuarios de prueba son demo_abraham y demo_sergio, ambos con la contraseña ImpactoLocal2026!
USE 2dawgrupo05;
SET NAMES utf8mb4;

START TRANSACTION;

-- 1. Las 19 regiones del mapamundi.
INSERT INTO REGIONES (idRegion, nombre, bienestar_inicial, contexto) VALUES
    (1, 'Europa Meridional', 70, 'El Mediterráneo europeo afronta olas de calor, sequías, incendios y presión sobre la vivienda y el agua. Las energías limpias y la cooperación pueden ayudar.'),
    (2, 'Norte de África', 58, 'El agua escasea y las ciudades crecen. La energía solar ofrece oportunidades para mejorar el abastecimiento.'),
    (3, 'América del Norte', 76, 'La región reúne grandes ciudades, bosques y zonas agrícolas expuestas al calor y a incendios.'),
    (4, 'Europa Septentrional', 80, 'Los ecosistemas del norte cambian con rapidez. Las ciudades necesitan calefacción fiable y limpia.'),
    (5, 'África Oriental', 57, 'Las lluvias son variables y las comunidades agrícolas necesitan proteger sus cosechas y suelos.'),
    (6, 'Sudeste Asiático', 64, 'Las costas tropicales y los deltas concentran población. Los manglares ayudan a protegerlos.'),
    (7, 'Europa Occidental', 77, 'Las redes de transporte están muy conectadas. El reto es mejorar la movilidad con menos emisiones.'),
    (8, 'Europa Oriental', 65, 'Parte de los edificios requiere mejoras térmicas y muchas familias dependen de calefacción cara.'),
    (9, 'Centroamérica y Caribe', 63, 'Las tormentas tropicales amenazan vías, cosechas y comunidades situadas cerca de la costa.'),
    (10, 'África Occidental', 54, 'Las ciudades costeras crecen deprisa y necesitan reducir la exposición a inundaciones y calor.'),
    (11, 'África Central', 59, 'Los bosques de la región sostienen una enorme biodiversidad y forman parte del sustento de muchas comunidades.'),
    (12, 'Oriente Medio', 56, 'El calor y la escasez de agua condicionan el desarrollo. La energía solar puede cubrir parte de la demanda.'),
    (13, 'África Austral', 61, 'El acceso al agua y a la energía varía por zonas. Las sequías afectan tanto a ciudades como al campo.'),
    (14, 'Asia Meridional', 58, 'Las olas de calor y las crecidas afectan a zonas densamente pobladas y a trabajadores al aire libre.'),
    (15, 'Oceanía', 72, 'Las islas del Pacífico y Australia afrontan problemas distintos, como incendios, erosión marina y sequías.'),
    (16, 'Asia Central', 60, 'La agricultura de regadío depende de ríos compartidos por varios países.'),
    (17, 'Norte de Asia', 67, 'El deshielo del suelo congelado afecta a edificios y carreteras en las zonas más frías.'),
    (18, 'Asia Oriental', 68, 'La densidad urbana y la actividad industrial plantean retos de calidad del aire y consumo energético.'),
    (19, 'América del Sur', 66, 'La región reúne bosques tropicales, montañas y grandes cuencas que sostienen agua y biodiversidad.');

-- Conexiones del juego, incluidas rutas marítimas.
INSERT INTO FRONTERAS (idRegion1, idRegion2) VALUES
    (3, 9), (9, 19), (3, 4), (3, 17), (10, 19),
    (4, 7), (4, 8), (1, 7), (7, 8), (1, 8),
    (1, 2), (1, 12), (8, 17), (8, 16), (2, 10),
    (2, 11), (2, 5), (2, 12), (10, 11), (5, 11),
    (11, 13), (5, 13), (5, 12), (12, 16), (12, 14),
    (16, 17), (16, 18), (14, 16), (17, 18), (14, 18),
    (6, 14), (6, 18), (6, 15);

-- 2. Dos preguntas por región.
INSERT INTO PROBLEMAS (idProblema, idRegion, enunciado) VALUES
    (1, 1, '¿Cómo gestionar la sequía de los embalses?'),
    (2, 1, '¿Cómo reducir el riesgo de incendios cerca de los pueblos?'),
    (3, 2, '¿Cómo asegurar agua potable durante una sequía?'),
    (4, 2, '¿Cómo proteger a los barrios durante una ola de calor?'),
    (5, 3, '¿Cómo reducir el calor extremo en las ciudades?'),
    (6, 3, '¿Cómo reducir el desperdicio de comida en una ciudad?'),
    (7, 4, '¿Cómo reducir las emisiones de la calefacción?'),
    (8, 4, '¿Cómo facilitar que más gente se desplace sin coche?'),
    (9, 5, '¿Qué medida ayuda a agricultores ante lluvias irregulares?'),
    (10, 5, '¿Cómo mejorar el acceso al agua en comunidades rurales?'),
    (11, 6, '¿Cómo proteger los pueblos costeros de las inundaciones?'),
    (12, 6, '¿Cómo reducir los residuos que llegan a los ríos?'),
    (13, 7, '¿Cómo reducir las emisiones del transporte urbano?'),
    (14, 7, '¿Cómo reducir el consumo de energía de las viviendas?'),
    (15, 8, '¿Qué inversión mejora el confort en invierno?'),
    (16, 8, '¿Cómo reducir los daños cuando un río se desborda?'),
    (17, 9, '¿Cómo prepararse mejor ante huracanes?'),
    (18, 9, '¿Cómo conservar suelo fértil en fincas de ladera?'),
    (19, 10, '¿Cómo mejorar el drenaje de los barrios?'),
    (20, 10, '¿Cómo mejorar la recogida de residuos en barrios en crecimiento?'),
    (21, 11, '¿Cómo reducir la pérdida de bosque?'),
    (22, 11, '¿Cómo proteger la fauna al planificar una carretera?'),
    (23, 12, '¿Cómo ahorrar agua y energía en las ciudades?'),
    (24, 12, '¿Cómo rebajar el calor en las calles más transitadas?'),
    (25, 13, '¿Cómo hacer más fiables los servicios rurales?'),
    (26, 13, '¿Cómo reducir el impacto de una sequía en las granjas?'),
    (27, 14, '¿Cómo proteger a la población durante una ola de calor?'),
    (28, 14, '¿Cómo reducir el riesgo de inundación en barrios de ribera?'),
    (29, 15, '¿Cómo ayudar a una isla con erosión costera?'),
    (30, 15, '¿Cómo reducir los residuos en una isla con poco espacio?'),
    (31, 16, '¿Cómo reducir la presión sobre los ríos?'),
    (32, 16, '¿Cómo ajustar los cultivos a una temporada con menos agua?'),
    (33, 17, '¿Cómo adaptar las infraestructuras al deshielo?'),
    (34, 17, '¿Cómo reducir el riesgo de incendios cerca de poblaciones remotas?'),
    (35, 18, '¿Qué medida mejora de manera duradera la calidad del aire?'),
    (36, 18, '¿Cómo ahorrar energía en los comercios de una gran ciudad?'),
    (37, 19, '¿Cómo proteger una cuenca con pérdida de vegetación?'),
    (38, 19, '¿Cómo mejorar la calidad del agua cerca de poblaciones aguas abajo?');

-- 3. Cuatro respuestas por pregunta.
INSERT INTO SOLUCIONES (idSolucion, opcion, texto, idProblema) VALUES
    (1, 'A', 'Ampliar los embalses sin reducir el consumo', 1),
    (2, 'B', 'Extraer más agua de los acuíferos', 1),
    (3, 'C', 'Reparar fugas y reutilizar agua depurada', 1),
    (4, 'D', 'Aplicar restricciones temporales al riego', 1),
    (5, 'A', 'Reforzar la vigilancia en los días de mayor riesgo', 2),
    (6, 'B', 'Comprar equipos sin planificar su uso', 2),
    (7, 'C', 'Ampliar la urbanización junto a zonas de alto riesgo', 2),
    (8, 'D', 'Gestionar la vegetación y preparar planes de evacuación', 2),
    (9, 'A', 'Redistribuir agua sin controlar las extracciones', 3),
    (10, 'B', 'Reducir fugas y combinar reutilización con energía solar', 3),
    (11, 'C', 'Instalar desalación en los puntos más críticos', 3),
    (12, 'D', 'Traer agua por carretera todos los meses', 3),
    (13, 'A', 'Publicar avisos generales sin recursos adicionales', 4),
    (14, 'B', 'Eliminar el arbolado para abrir más aparcamientos', 4),
    (15, 'C', 'Dar sombra a las calles y abrir refugios frescos en los barrios', 4),
    (16, 'D', 'Ampliar el horario de los centros públicos climatizados', 4),
    (17, 'A', 'Plantar árboles adecuados y aislar viviendas vulnerables', 5),
    (18, 'B', 'Instalar refugios climáticos en barrios expuestos', 5),
    (19, 'C', 'Pintar algunos edificios públicos de blanco', 5),
    (20, 'D', 'Confiar solo en más aire acondicionado', 5),
    (21, 'A', 'Enviar los excedentes directamente al vertedero', 6),
    (22, 'B', 'Prevenir excedentes y organizar su donación segura', 6),
    (23, 'C', 'Ampliar la recogida separada de residuos orgánicos', 6),
    (24, 'D', 'Hacer una campaña puntual sin medir resultados', 6),
    (25, 'A', 'Mejorar la eficiencia de las calderas actuales', 7),
    (26, 'B', 'Repartir ayudas sin renovar los edificios', 7),
    (27, 'C', 'Depender de combustibles más contaminantes', 7),
    (28, 'D', 'Rehabilitar edificios y electrificar la calefacción', 7),
    (29, 'A', 'Coordinar tren, autobús y rutas seguras para bicicletas', 8),
    (30, 'B', 'Aumentar la frecuencia de los autobuses principales', 8),
    (31, 'C', 'Promocionar rutas ciclistas sin mejorar los cruces', 8),
    (32, 'D', 'Reducir los servicios de transporte público', 8),
    (33, 'A', 'Apostar por un solo cultivo de alto rendimiento', 9),
    (34, 'B', 'Eliminar vegetación para ganar superficie', 9),
    (35, 'C', 'Combinar cultivos resistentes y captación de lluvia', 9),
    (36, 'D', 'Ampliar los sistemas de alerta meteorológica', 9),
    (37, 'A', 'Instalar depósitos en los centros de mayor uso', 10),
    (38, 'B', 'Llevar agua una vez al año a los pueblos más grandes', 10),
    (39, 'C', 'Concentrar las inversiones en zonas ya bien abastecidas', 10),
    (40, 'D', 'Reparar sistemas de agua y apoyar su mantenimiento comunitario', 10),
    (41, 'A', 'Eliminar manglares para ganar terreno', 11),
    (42, 'B', 'Restaurar manglares y mejorar alertas y refugios', 11),
    (43, 'C', 'Elevar los edificios públicos más expuestos', 11),
    (44, 'D', 'Construir muros en unos pocos tramos de costa', 11),
    (45, 'A', 'Organizar limpiezas puntuales sin ampliar la recogida', 12),
    (46, 'B', 'Desplazar los vertidos a zonas menos visibles', 12),
    (47, 'C', 'Mejorar la recogida en origen y evitar vertidos en toda la cuenca', 12),
    (48, 'D', 'Instalar sistemas de recogida en los puntos más afectados', 12),
    (49, 'A', 'Mejorar el transporte público y las rutas seguras a pie y en bici', 13),
    (50, 'B', 'Renovar la flota de autobuses más antigua', 13),
    (51, 'C', 'Crear más aparcamientos en el centro', 13),
    (52, 'D', 'Ampliar las vías rápidas dentro de la ciudad', 13),
    (53, 'A', 'Eliminar los requisitos de eficiencia en las reformas', 14),
    (54, 'B', 'Priorizar el aislamiento de las viviendas peor acondicionadas', 14),
    (55, 'C', 'Renovar los equipos menos eficientes', 14),
    (56, 'D', 'Difundir consejos sin facilitar mejoras en los edificios', 14),
    (57, 'A', 'Cambiar ventanas en edificios públicos', 15),
    (58, 'B', 'Aumentar la potencia de los equipos actuales', 15),
    (59, 'C', 'Rebajar los requisitos de aislamiento', 15),
    (60, 'D', 'Aislar viviendas y modernizar redes de calefacción', 15),
    (61, 'A', 'Recuperar zonas inundables y mejorar los avisos y la evacuación', 16),
    (62, 'B', 'Reforzar la protección de los servicios esenciales', 16),
    (63, 'C', 'Reparar las vías únicamente después de cada crecida', 16),
    (64, 'D', 'Construir nuevas viviendas en las zonas más expuestas', 16),
    (65, 'A', 'Comprar equipos solo para las zonas turísticas', 17),
    (66, 'B', 'Construir más en las áreas inundables', 17),
    (67, 'C', 'Crear alertas y refugios y proteger la vegetación costera', 17),
    (68, 'D', 'Actualizar los planes de evacuación', 17),
    (69, 'A', 'Proteger primero las parcelas con más erosión', 18),
    (70, 'B', 'Reponer tierra tras cada tormenta sin cambiar el cultivo', 18),
    (71, 'C', 'Quitar la vegetación que protege las pendientes', 18),
    (72, 'D', 'Mantener el suelo cubierto y plantar siguiendo las curvas de nivel', 18),
    (73, 'A', 'Sellar el suelo con más hormigón', 19),
    (74, 'B', 'Limpiar drenajes y recuperar zonas que absorban agua', 19),
    (75, 'C', 'Reparar las alcantarillas más deterioradas', 19),
    (76, 'D', 'Canalizar solo el agua del centro urbano', 19),
    (77, 'A', 'Hacer una limpieza puntual al final de la estación', 20),
    (78, 'B', 'Dejar los residuos junto a los canales de drenaje', 20),
    (79, 'C', 'Ampliar la recogida regular y habilitar puntos de entrega accesibles', 20),
    (80, 'D', 'Aumentar la frecuencia en las zonas con más acumulación', 20),
    (81, 'A', 'Apoyar la gestión comunitaria y vigilar la tala ilegal', 21),
    (82, 'B', 'Proteger corredores forestales prioritarios', 21),
    (83, 'C', 'Plantar una sola especie en parcelas degradadas', 21),
    (84, 'D', 'Abrir vías de acceso sin planificación', 21),
    (85, 'A', 'Elegir el trazado más corto aunque divida una zona protegida', 22),
    (86, 'B', 'Evitar áreas sensibles y mantener pasos para conectar los hábitats', 22),
    (87, 'C', 'Vigilar los tramos con más atropellos y adaptar la señalización', 22),
    (88, 'D', 'Colocar carteles sin revisar el trazado', 22),
    (89, 'A', 'Instalar paneles solares en centros públicos', 23),
    (90, 'B', 'Construir más depósitos sin reparar fugas', 23),
    (91, 'C', 'Fomentar cultivos de alto consumo de agua', 23),
    (92, 'D', 'Modernizar redes de agua y mejorar la eficiencia de edificios', 23),
    (93, 'A', 'Diseñar rutas peatonales con sombra y materiales adecuados', 24),
    (94, 'B', 'Instalar sombra en las paradas de transporte más usadas', 24),
    (95, 'C', 'Pintar de claro solo la fachada de un edificio', 24),
    (96, 'D', 'Sustituir zonas de sombra por más superficie asfaltada', 24),
    (97, 'A', 'Depender de generadores temporales', 25),
    (98, 'B', 'Aplazar el mantenimiento hasta que fallen', 25),
    (99, 'C', 'Combinar minirredes solares y captación de agua', 25),
    (100, 'D', 'Reforzar los pozos y bombas existentes', 25),
    (101, 'A', 'Reparar las fugas y priorizar el agua para los cultivos más sensibles', 26),
    (102, 'B', 'Perforar un pozo de emergencia sin un plan de ahorro', 26),
    (103, 'C', 'Mantener el riego a pleno rendimiento durante toda la sequía', 26),
    (104, 'D', 'Diversificar cultivos y ajustar el riego a la disponibilidad de agua', 26),
    (105, 'A', 'Mantener actividades exteriores en las horas de más calor', 27),
    (106, 'B', 'Activar alertas, adaptar horarios y abrir refugios frescos', 27),
    (107, 'C', 'Ampliar el horario de fuentes y centros públicos', 27),
    (108, 'D', 'Publicar avisos sin medidas adicionales', 27),
    (109, 'A', 'Reparar calles después de cada inundación', 28),
    (110, 'B', 'Construir más viviendas en los terrenos que se inundan primero', 28),
    (111, 'C', 'Mejorar el drenaje, recuperar espacios inundables y reforzar las alertas', 28),
    (112, 'D', 'Elevar equipos de emergencia y mejorar las rutas de evacuación', 28),
    (113, 'A', 'Restaurar barreras naturales y planificar con la comunidad', 29),
    (114, 'B', 'Proteger primero las infraestructuras esenciales', 29),
    (115, 'C', 'Extraer arena de playas vecinas', 29),
    (116, 'D', 'Construir más cerca de la línea de costa', 29),
    (117, 'A', 'Acumular los residuos cerca de la costa', 30),
    (118, 'B', 'Reducir envases y crear sistemas de reutilización y recogida', 30),
    (119, 'C', 'Separar los materiales que ya se pueden recuperar', 30),
    (120, 'D', 'Ampliar el vertedero sin reducir los residuos', 30),
    (121, 'A', 'Reparar los canales que pierden más agua', 31),
    (122, 'B', 'Trasladar la extracción a otro tramo del río', 31),
    (123, 'C', 'Aumentar la superficie de regadío sin límites', 31),
    (124, 'D', 'Mejorar el riego y acordar límites de extracción', 31),
    (125, 'A', 'Cambiar a cultivos adecuados y ajustar el riego a sus necesidades', 32),
    (126, 'B', 'Regar en las horas con menor evaporación', 32),
    (127, 'C', 'Aplazar los cambios hasta el final de la temporada', 32),
    (128, 'D', 'Aumentar el riego de los cultivos que más agua consumen', 32),
    (129, 'A', 'Reparar daños solo cuando sean visibles', 33),
    (130, 'B', 'Construir sin estudiar el terreno', 33),
    (131, 'C', 'Medir el suelo y adaptar cimentaciones y trazados', 33),
    (132, 'D', 'Inspeccionar con más frecuencia las rutas críticas', 33),
    (133, 'A', 'Mejorar la vigilancia durante las semanas de mayor riesgo', 34),
    (134, 'B', 'Reponer los equipos únicamente después de un incendio', 34),
    (135, 'C', 'Dejar las rutas de salida sin mantenimiento', 34),
    (136, 'D', 'Preparar alertas y planes de evacuación y gestionar la vegetación cercana', 34),
    (137, 'A', 'Trasladar las emisiones a las afueras', 35),
    (138, 'B', 'Limitar emisiones y electrificar el transporte público', 35),
    (139, 'C', 'Inspeccionar las instalaciones más contaminantes', 35),
    (140, 'D', 'Restringir el tráfico solo en episodios extremos', 35),
    (141, 'A', 'Hacer una campaña breve sin revisar el consumo', 36),
    (142, 'B', 'Mantener iluminación y climatización encendidas con el local vacío', 36),
    (143, 'C', 'Medir consumos y mejorar el aislamiento y los equipos menos eficientes', 36),
    (144, 'D', 'Cambiar luminarias antiguas por otras más eficientes', 36),
    (145, 'A', 'Restaurar riberas y apoyar la agricultura sostenible', 37),
    (146, 'B', 'Ampliar las zonas protegidas cerca de los ríos', 37),
    (147, 'C', 'Compensar la tala con plantaciones aisladas', 37),
    (148, 'D', 'Drenar humedales para ampliar cultivos', 37),
    (149, 'A', 'Desplazar los vertidos a un tramo inferior', 38),
    (150, 'B', 'Tratar vertidos y restaurar la vegetación de las riberas', 38),
    (151, 'C', 'Inspeccionar primero los vertidos de mayor impacto', 38),
    (152, 'D', 'Hacer una limpieza puntual del cauce', 38);

-- 4. Una consecuencia por cada respuesta de prueba.
-- La fórmula recupera el orden de los efectos de estas respuestas.
INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
SELECT opciones.idRegion, opciones.idSolucion,
       CASE opciones.nivel
           WHEN 0 THEN 8
           WHEN 1 THEN 3
           WHEN 2 THEN -2
           ELSE -12
       END,
       CASE opciones.nivel
           WHEN 0 THEN 12
           WHEN 1 THEN 7
           WHEN 2 THEN 2
           ELSE -5
       END
FROM (
    SELECT PROBLEMAS.idRegion, SOLUCIONES.idSolucion,
           MOD(
               ASCII(SOLUCIONES.opcion) - 65 + PROBLEMAS.idRegion + MOD(PROBLEMAS.idProblema, 2),
               4
           ) AS nivel
    FROM SOLUCIONES
    INNER JOIN PROBLEMAS ON PROBLEMAS.idProblema = SOLUCIONES.idProblema
    WHERE SOLUCIONES.idSolucion BETWEEN 1 AND 152
) AS opciones;

-- 5. Usuarios de prueba. Contraseña de ambos: ImpactoLocal2026!
INSERT INTO USUARIOS (nombre_usuario, contrasena_hash) VALUES
    ('demo_abraham', '$2y$10$/zgoE5ub.XC.6tHn9TRvZ.KOG.AmNyRViSCaqUO0p3WU6v8Me4lim');

SET @demo_usuario_1 = LAST_INSERT_ID();

INSERT INTO USUARIOS (nombre_usuario, contrasena_hash) VALUES
    ('demo_sergio', '$2y$10$m6vnB5PPAY7fGDSPusrA/OlXpd/FCMImRKqTHmg/6dmMRSi8U6zZW');

SET @demo_usuario_2 = LAST_INSERT_ID();

INSERT INTO USUARIOS (nombre_usuario, contrasena_hash, es_admin) VALUES ('admin', '$2y$10$r2QWb0vly4w/Imz4rJTIYOaDaJ.p/2iLngXRqnZOoRnaqXxfqi9c.', TRUE);

-- 6. Primera partida, con Europa Meridional y Norte de África resueltas.
INSERT INTO PARTIDAS (nombre, fecha, modo_inicio, idUsuario) VALUES
    ('Partida de demostración', DATE_SUB(NOW(), INTERVAL 2 DAY), 'defecto', @demo_usuario_1);

SET @demo_partida_1 = LAST_INSERT_ID();

INSERT INTO REGIONES_PARTIDA (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
SELECT @demo_partida_1, idRegion, bienestar_inicial, bienestar_inicial,
       CASE
           WHEN idRegion IN (1, 2) THEN 'resuelta'
           WHEN idRegion IN (7, 8) THEN 'desbloqueada'
           ELSE 'bloqueada'
       END
FROM REGIONES
WHERE idRegion BETWEEN 1 AND 19;

INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema)
SELECT @demo_partida_1, idProblema
FROM PROBLEMAS
WHERE idProblema BETWEEN 1 AND 38 AND MOD(idProblema, 2) = 1;

INSERT INTO DECISIONES (idPartida, idProblema, idSolucion) VALUES
    (@demo_partida_1, 1, 3),
    (@demo_partida_1, 3, 12);

-- 7. Segunda partida, con Sudeste Asiático y Asia Meridional resueltas.
INSERT INTO PARTIDAS (nombre, fecha, modo_inicio, idUsuario) VALUES
    ('Partida de demostración', DATE_SUB(NOW(), INTERVAL 1 DAY), 'defecto', @demo_usuario_2);

SET @demo_partida_2 = LAST_INSERT_ID();

INSERT INTO REGIONES_PARTIDA (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
SELECT @demo_partida_2, idRegion, bienestar_inicial, bienestar_inicial,
       CASE
           WHEN idRegion IN (6, 14) THEN 'resuelta'
           WHEN idRegion IN (15, 16) THEN 'desbloqueada'
           ELSE 'bloqueada'
       END
FROM REGIONES
WHERE idRegion BETWEEN 1 AND 19;

INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema)
SELECT @demo_partida_2, idProblema
FROM PROBLEMAS
WHERE idProblema BETWEEN 1 AND 38 AND MOD(idProblema, 2) = 0;

INSERT INTO DECISIONES (idPartida, idProblema, idSolucion) VALUES
    (@demo_partida_2, 12, 48),
    (@demo_partida_2, 28, 110);

-- 8. Tercera partida, recién iniciada en América del Norte.
INSERT INTO PARTIDAS (nombre, fecha, modo_inicio, idUsuario) VALUES
    ('Partida de demostración', DATE_SUB(NOW(), INTERVAL 20 MINUTE), 'defecto', @demo_usuario_1);

SET @demo_partida_3 = LAST_INSERT_ID();

INSERT INTO REGIONES_PARTIDA (idPartida, idRegion, bienestar_inicial, bienestar_actual, estado)
SELECT @demo_partida_3, idRegion, bienestar_inicial, bienestar_inicial,
       CASE
           WHEN idRegion = 3 THEN 'desbloqueada'
           ELSE 'bloqueada'
       END
FROM REGIONES
WHERE idRegion BETWEEN 1 AND 19;

INSERT INTO PROBLEMAS_SORTEADOS (idPartida, idProblema)
SELECT @demo_partida_3, idProblema
FROM PROBLEMAS
WHERE idProblema BETWEEN 1 AND 38 AND MOD(idProblema, 2) = 1;

-- 9. Registrar las consecuencias de las decisiones ya jugadas.
INSERT INTO RESULTADO (idPartida, idRegion, idSolucion)
SELECT DECISIONES.idPartida, SOLUCIONES_CONSECUENCIAS.idRegion, DECISIONES.idSolucion
FROM DECISIONES
INNER JOIN SOLUCIONES_CONSECUENCIAS
    ON SOLUCIONES_CONSECUENCIAS.idSolucion = DECISIONES.idSolucion
WHERE DECISIONES.idPartida IN (@demo_partida_1, @demo_partida_2, @demo_partida_3);

-- Usar el punto medio del intervalo para que la demo sea reproducible.
UPDATE REGIONES_PARTIDA
INNER JOIN RESULTADO
    ON RESULTADO.idPartida = REGIONES_PARTIDA.idPartida
    AND RESULTADO.idRegion = REGIONES_PARTIDA.idRegion
INNER JOIN SOLUCIONES_CONSECUENCIAS
    ON SOLUCIONES_CONSECUENCIAS.idRegion = RESULTADO.idRegion
    AND SOLUCIONES_CONSECUENCIAS.idSolucion = RESULTADO.idSolucion
SET REGIONES_PARTIDA.bienestar_actual = LEAST(
    100,
    GREATEST(
        0,
        REGIONES_PARTIDA.bienestar_inicial
            + (SOLUCIONES_CONSECUENCIAS.puntos_min + SOLUCIONES_CONSECUENCIAS.puntos_max) / 2
    )
)
WHERE REGIONES_PARTIDA.idPartida IN (@demo_partida_1, @demo_partida_2, @demo_partida_3);

-- Las tres partidas siguen abiertas, así que el ranking queda vacío.
COMMIT;
