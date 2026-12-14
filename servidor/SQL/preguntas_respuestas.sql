-- IMPACTO GLOBAL | Banco de problemas y soluciones
-- 19 regiones x 7 problemas x 4 alternativas = 133 problemas y 532 soluciones.
-- 640 consecuencias. Los valores son parámetros de juego, no predicciones reales.
-- Requiere el esquema facilitado y las 19 regiones previamente registradas.
-- No se insertan ni borran usuarios, partidas, regiones ni rankings.
-- Si falta una región, hay nombres duplicados o el banco ya existe, se cancela la carga.
-- Fuentes de contexto: IPCC AR6 y Banco Mundial (ver el banco de lectura).

<<<<<<< HEAD
USE impacto_global;
=======
USE `2dawgrupo05`;
>>>>>>> devSergio
SET NAMES utf8mb4;

DROP PROCEDURE IF EXISTS cargar_banco_impacto_global_133;
DELIMITER $$
CREATE PROCEDURE cargar_banco_impacto_global_133()
BEGIN
    DECLARE v_total INT DEFAULT 0;
    DECLARE v_problema INT UNSIGNED;
    DECLARE v_solucion INT UNSIGNED;
    DECLARE v_r1 INT UNSIGNED;
    DECLARE v_r2 INT UNSIGNED;
    DECLARE v_r3 INT UNSIGNED;
    DECLARE v_r4 INT UNSIGNED;
    DECLARE v_r5 INT UNSIGNED;
    DECLARE v_r6 INT UNSIGNED;
    DECLARE v_r7 INT UNSIGNED;
    DECLARE v_r8 INT UNSIGNED;
    DECLARE v_r9 INT UNSIGNED;
    DECLARE v_r10 INT UNSIGNED;
    DECLARE v_r11 INT UNSIGNED;
    DECLARE v_r12 INT UNSIGNED;
    DECLARE v_r13 INT UNSIGNED;
    DECLARE v_r14 INT UNSIGNED;
    DECLARE v_r15 INT UNSIGNED;
    DECLARE v_r16 INT UNSIGNED;
    DECLARE v_r17 INT UNSIGNED;
    DECLARE v_r18 INT UNSIGNED;
    DECLARE v_r19 INT UNSIGNED;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- Localizar regiones por nombre, sin asumir IDs consecutivos.
    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r1
    FROM REGIONES WHERE nombre = 'América del Norte';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: América del Norte';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r2
<<<<<<< HEAD
    FROM REGIONES WHERE nombre = 'América Central';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: América Central';
=======
    FROM REGIONES WHERE nombre = 'Centroamérica y Caribe';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Centroamérica y Caribe';
>>>>>>> devSergio
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r3
    FROM REGIONES WHERE nombre = 'América del Sur';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: América del Sur';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r4
    FROM REGIONES WHERE nombre = 'Europa Septentrional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Europa Septentrional';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r5
    FROM REGIONES WHERE nombre = 'Europa Occidental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Europa Occidental';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r6
    FROM REGIONES WHERE nombre = 'Europa Meridional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Europa Meridional';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r7
    FROM REGIONES WHERE nombre = 'Europa Oriental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Europa Oriental';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r8
<<<<<<< HEAD
    FROM REGIONES WHERE nombre = 'África Septentrional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Septentrional';
=======
    FROM REGIONES WHERE nombre = 'Norte de África';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Norte de África';
>>>>>>> devSergio
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r9
    FROM REGIONES WHERE nombre = 'África Occidental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Occidental';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r10
    FROM REGIONES WHERE nombre = 'África Central';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Central';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r11
    FROM REGIONES WHERE nombre = 'África Oriental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Oriental';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r12
<<<<<<< HEAD
    FROM REGIONES WHERE nombre = 'África Meridional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Meridional';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r13
    FROM REGIONES WHERE nombre = 'Asia Septentrional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Asia Septentrional';
=======
    FROM REGIONES WHERE nombre = 'África Austral';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: África Austral';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r13
    FROM REGIONES WHERE nombre = 'Norte de Asia';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Norte de Asia';
>>>>>>> devSergio
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r14
    FROM REGIONES WHERE nombre = 'Asia Central';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Asia Central';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r15
<<<<<<< HEAD
    FROM REGIONES WHERE nombre = 'Asia Occidental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Asia Occidental';
=======
    FROM REGIONES WHERE nombre = 'Oriente Medio';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Oriente Medio';
>>>>>>> devSergio
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r16
    FROM REGIONES WHERE nombre = 'Asia Meridional';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Asia Meridional';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r17
    FROM REGIONES WHERE nombre = 'Asia Oriental';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Asia Oriental';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r18
    FROM REGIONES WHERE nombre = 'Sudeste Asiático';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Sudeste Asiático';
    END IF;

    SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r19
    FROM REGIONES WHERE nombre = 'Oceanía';
    IF v_total <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta o está duplicada la región: Oceanía';
    END IF;


    -- ========== AMÉRICA DEL NORTE ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'En el oeste de Norteamérica, varios municipios compiten con la agricultura por el agua de una cuenca con reservas bajas. ¿Qué plan adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'En el oeste de Norteamérica, varios municipios compiten con la agricultura por el agua de una cuenca con reservas bajas. ¿Qué plan adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Repartir cuotas según consumos históricos para asegurar la producción', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -8, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Modernizar riego y reparar fugas con ayudas condicionadas al ahorro real', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 7, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir cultivos de alto consumo e importar alimentos mediante contratos que exijan ahorro de agua', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 4, 9),
           (v_r2, v_solucion, 2, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Comprar derechos de agua a agricultores y compensar la menor producción local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 5, 14),
           (v_r2, v_solucion, -5, 2);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'Una ciudad norteamericana pierde viviendas asequibles cerca de los empleos. ¿Cómo reducirías el coste de vivir allí?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'Una ciudad norteamericana pierde viviendas asequibles cerca de los empleos. ¿Cómo reducirías el coste de vivir allí?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Permitir más viviendas y reservar una parte a alquiler asequible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir viviendas en periferia con autobuses exprés', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 2, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Comprar edificios vacíos para alquiler social con presupuesto limitado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Subvencionar alquileres sin ampliar la oferta', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -2, 5);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'Incendios forestales amenazan poblaciones próximas a bosques del oeste de Canadá y Estados Unidos. ¿Cómo invertirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'Incendios forestales amenazan poblaciones próximas a bosques del oeste de Canadá y Estados Unidos. ¿Cómo invertirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Concentrar recursos solo en la respuesta a emergencias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -3, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reconstruir en las mismas zonas con seguros públicos sin medidas nuevas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -10, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar alertas, refugios y evacuación junto con gestión forestal preventiva', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 8, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar la adaptación de viviendas y comunidades expuestas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 5, 11);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'La red eléctrica sufre picos de demanda en verano e invierno. ¿Qué estrategia energética elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'La red eléctrica sufre picos de demanda en verano e invierno. ¿Qué estrategia energética elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Importar electricidad limpia mediante acuerdos con garantías de suministro', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ampliar centrales de gas con contratos de suministro a largo plazo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 2, 8),
           (v_r3, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Congelar tarifas sin financiar mantenimiento de la red', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -7, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Combinar almacenamiento, aislamiento térmico y gestión de demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 6, 13);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'En zonas rurales faltan profesionales sanitarios y las distancias dificultan las consultas. ¿Cómo mejorarías la atención?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'En zonas rurales faltan profesionales sanitarios y las distancias dificultan las consultas. ¿Cómo mejorarías la atención?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Crear clínicas móviles y telemedicina con conexiones fiables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Centralizar consultas en grandes hospitales urbanos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -7, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar viajes a hospitales sin reforzar atención local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 0, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Ofrecer incentivos de permanencia a personal sanitario rural', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 4, 12);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'Fabricantes de vehículos quieren asegurar minerales para baterías. ¿Cómo organizarías el suministro?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'Fabricantes de vehículos quieren asegurar minerales para baterías. ¿Cómo organizarías el suministro?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reciclar baterías y firmar contratos con trazabilidad y estándares ambientales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 4, 11),
           (v_r3, v_solucion, 1, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Importar minerales al menor precio sin exigir garantías ambientales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 5, 10),
           (v_r3, v_solucion, -10, -4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Abrir minas locales con evaluación ambiental y participación comunitaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Retrasar la electrificación hasta disponer de suficientes minerales nacionales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -6, 2);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r1 AND enunciado = 'Algunas comunidades indígenas reclaman participación en proyectos de infraestructuras. ¿Cómo procederías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Norte 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r1, 'Algunas comunidades indígenas reclaman participación en proyectos de infraestructuras. ¿Cómo procederías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Acelerar permisos y consultar solo al final', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -10, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Negociar consentimiento, trazado alternativo y reparto de beneficios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Financiar proyectos comunitarios y aplazar obras hasta acordar condiciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, 1, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mantener el trazado pero ofrecer únicamente compensación económica', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r1, v_solucion, -3, 5);


<<<<<<< HEAD
    -- ========== AMÉRICA CENTRAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Un huracán ha dañado viviendas y puentes en la costa centroamericana. ¿Cómo distribuirías la reconstrucción?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 1';
=======
    -- ========== CENTROAMÉRICA Y CARIBE ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Un huracán ha dañado viviendas y puentes en la costa centroamericana. ¿Cómo distribuirías la reconstrucción?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 1';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Un huracán ha dañado viviendas y puentes en la costa centroamericana. ¿Cómo distribuirías la reconstrucción?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Coordinar reservas de emergencia y obras resilientes con países vecinos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 4, 10),
           (v_r1, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reconstruir rápido en terrenos expuestos con los mismos materiales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -7, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reparar primero los corredores comerciales para financiar después viviendas y refugios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -3, 13),
           (v_r1, v_solucion, 3, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Reconstruir en zonas seguras con vivienda y empleo accesibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 8, 15);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Las cosechas del Corredor Seco son irregulares y familias campesinas pierden ingresos. ¿Qué medida priorizarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 2';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 2';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Las cosechas del Corredor Seco son irregulares y familias campesinas pierden ingresos. ¿Qué medida priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Importar grano durante dos temporadas y financiar empleo agrícola alternativo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 3, 10),
           (v_r1, v_solucion, 2, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Diversificar cultivos y financiar captación de lluvia y asistencia técnica', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 6, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Crear seguros agrícolas y almacenamiento comunitario', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Extender monocultivos de exportación en tierras con poca agua', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -9, 3),
           (v_r3, v_solucion, 1, 4);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Una localidad rural dispone de escuelas pero muchos jóvenes abandonan por costes de transporte y trabajo familiar. ¿Qué harías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 3';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 3';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Una localidad rural dispone de escuelas pero muchos jóvenes abandonan por costes de transporte y trabajo familiar. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Becas de transporte y alimentación con apoyo a familias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 7, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir un gran centro urbano y cerrar escuelas pequeñas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -7, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Abrir centros de formación técnica cerca de los empleos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 4, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Entregar ordenadores sin asegurar conexión ni docentes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -2, 5);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Una bahía con manglares recibe ofertas de complejos turísticos. ¿Qué desarrollo aceptarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 4';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 4';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Una bahía con manglares recibe ofertas de complejos turísticos. ¿Qué desarrollo aceptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Proteger toda la bahía y ofrecer alternativas laborales a quienes dependían de obras', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Rellenar humedales para maximizar plazas hoteleras', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -8, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Limitar construcción y financiar ecoturismo gestionado localmente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Autorizar complejos con restauración de manglares y acceso público vigilado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 1, 8);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'El transporte de mercancías entre países centroamericanos sufre demoras fronterizas. ¿Cómo mejorarías el comercio?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 5';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 5';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'El transporte de mercancías entre países centroamericanos sufre demoras fronterizas. ¿Cómo mejorarías el comercio?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar combustible sin solucionar trámites', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 0, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Digitalizar aduanas y mejorar carreteras existentes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 6, 11),
           (v_r1, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Eliminar controles sanitarios de mercancías para acelerar el tránsito', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -9, 4),
           (v_r1, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear un corredor ferroviario por fases con evaluación ambiental', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -1, 10);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Un municipio costero registra contaminación por aguas residuales. ¿Qué solución aplicarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 6';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 6';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Un municipio costero registra contaminación por aguas residuales. ¿Qué solución aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Limpiar playas cada temporada sin mejorar alcantarillado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -5, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir tratamiento modular y cobrar tarifas según renta', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 7, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Priorizar saneamiento de escuelas, clínicas y barrios más expuestos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 2, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Desviar aguas residuales a un río compartido sin tratamiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -6, 1);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r2 AND enunciado = 'Los pequeños productores de café reciben ingresos inestables ante cambios de precios. ¿Cómo reforzarías su economía?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América Central 7';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Centroamérica y Caribe 7';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r2, 'Los pequeños productores de café reciben ingresos inestables ante cambios de precios. ¿Cómo reforzarías su economía?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Promover cooperativas, procesamiento local y contratos diversificados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cambiar toda la producción a un único comprador extranjero', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -6, 5),
           (v_r1, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Diversificar ingresos con otros cultivos y formación comercial', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, 5, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Garantizar un precio fijo sin límite presupuestario', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r2, v_solucion, -3, 7);


    -- ========== AMÉRICA DEL SUR ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'La expansión ganadera y agrícola presiona zonas de la Amazonía. ¿Cómo equilibrarías empleo y protección forestal?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'La expansión ganadera y agrícola presiona zonas de la Amazonía. ¿Cómo equilibrarías empleo y protección forestal?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Autorizar nuevas áreas agrícolas sin control suficiente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -10, 3),
           (v_r2, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Pagar conservación a comunidades y apoyar actividades forestales sostenibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 3, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar productividad de tierras ya abiertas y vigilar cadenas de suministro', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 7, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Prohibir toda actividad productiva de golpe sin alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -8, 4);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'En ciudades andinas, el retroceso de glaciares complica el abastecimiento de agua en estación seca. ¿Qué plan aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'En ciudades andinas, el retroceso de glaciares complica el abastecimiento de agua en estación seca. ¿Qué plan aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Coordinar usos urbanos y agrícolas con cuotas revisables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Extraer agua subterránea sin controlar recarga', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -9, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir fugas, recuperar humedales y crear reservas gestionadas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Priorizar solo a industrias que generan ingresos fiscales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -7, 4);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'Aumenta la demanda de litio en salares andinos, donde el agua es limitada. ¿Cómo responderías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'Aumenta la demanda de litio en salares andinos, donde el agua es limitada. ¿Cómo responderías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Invertir en reciclaje regional y diversificación de ingresos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Autorizar extracción limitada con una tasa para agua comunitaria, aun sin datos hídricos completos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -8, 15),
           (v_r1, v_solucion, 4, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Posponer permisos hasta disponer de estudios hídricos y apoyar empleo alternativo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -2, 10),
           (v_r1, v_solucion, -6, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Exigir balances hídricos, consulta comunitaria y monitoreo antes de ampliar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 7, 11),
           (v_r1, v_solucion, 1, 4);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'Una gran ciudad sudamericana tiene barrios periféricos mal conectados. ¿Qué infraestructura elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'Una gran ciudad sudamericana tiene barrios periféricos mal conectados. ¿Qué infraestructura elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ampliar autopistas urbanas sin reforzar transporte público', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -5, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Autobuses rápidos con integración tarifaria y conexiones de barrio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 7, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar coches privados a familias con empleo formal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -6, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear una línea ferroviaria por fases en corredores de alta demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 2, 11);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'Las crecidas de un río dañan barrios en llanuras inundables. ¿Cómo reducirías riesgos?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'Las crecidas de un río dañan barrios en llanuras inundables. ¿Cómo reducirías riesgos?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Restaurar llanuras y ofrecer realojamiento voluntario con servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 7, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar alertas, drenaje y seguros accesibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 3, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reconstruir viviendas en las zonas más expuestas sin adaptación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -10, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Elevar diques solo junto a barrios ricos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -4, 5);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'La pesca artesanal del Pacífico sudamericano compite con flotas industriales. ¿Qué norma aprobarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'La pesca artesanal del Pacífico sudamericano compite con flotas industriales. ¿Qué norma aprobarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Cerrar temporalmente caladeros con compensaciones focalizadas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 1, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cuotas científicas con acceso reservado a pesca artesanal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar capturas industriales para exportar durante un año', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -8, 4),
           (v_r17, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar trazabilidad, conservación y mejores cadenas de frío', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 3, 11);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r3 AND enunciado = 'Una zona agrícola del Cono Sur depende de fertilizantes importados y suelos degradados. ¿Qué transición impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: América del Sur 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r3, 'Una zona agrícola del Cono Sur depende de fertilizantes importados y suelos degradados. ¿Qué transición impulsarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir de golpe todos los insumos sin asistencia técnica', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -7, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Rotaciones, análisis de suelo y fertilización ajustada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 6, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar fertilizantes sin condiciones de uso', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, -4, 5),
           (v_r15, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Apoyar cultivos de cobertura y compra cooperativa', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r3, v_solucion, 2, 9);


    -- ========== EUROPA SEPTENTRIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'El envejecimiento de la población aumenta la demanda de cuidados en países nórdicos. ¿Cómo organizarías los servicios?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'El envejecimiento de la población aumenta la demanda de cuidados en países nórdicos. ¿Cómo organizarías los servicios?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reforzar atención domiciliaria y formación de cuidadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 7, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Concentrar plazas en grandes centros alejados de comunidades rurales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -6, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir servicios públicos y depender del cuidado familiar no remunerado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -9, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Adoptar tecnología asistencial con supervisión humana', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 10);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'Una localidad ártica observa daños en edificios por deshielo del suelo permanentemente congelado. ¿Qué harías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'Una localidad ártica observa daños en edificios por deshielo del suelo permanentemente congelado. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Construir más viviendas con diseños antiguos para abaratar costes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -10, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reparar grietas cada año sin estudiar el terreno', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -6, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Trasladar servicios esenciales a zonas estables por fases', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Adaptar cimientos y evaluar reubicación con participación local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 4, 11);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'Parques eólicos propuestos en el norte de Europa coinciden con rutas de pastoreo y hábitats. ¿Qué criterio aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'Parques eólicos propuestos en el norte de Europa coinciden con rutas de pastoreo y hábitats. ¿Qué criterio aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Combinar tejados, almacenamiento y proyectos en zonas menos sensibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Rechazar toda nueva generación sin reducir demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -6, 2),
           (v_r5, v_solucion, -4, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Acelerar parques eólicos en zonas de mayor rendimiento, con compensación económica a pastores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -5, 13),
           (v_r5, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Rediseñar emplazamientos con comunidades y evaluación de fauna', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 6, 10);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'La calefacción de edificios supone un gasto elevado durante el invierno. ¿Qué programa financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'La calefacción de edificios supone un gasto elevado durante el invierno. ¿Qué programa financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir ayudas sin ofrecer alternativas a hogares vulnerables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -8, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aislar viviendas y apoyar bombas de calor donde sean adecuadas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Instalar calefacción de distrito eficiente con protección tarifaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Subvencionar calefacción fósil sin límite', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 1, 6),
           (v_r15, v_solucion, 1, 4);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'La pesca en mares septentrionales afronta cambios en la distribución de especies. ¿Cómo ajustarías la gestión?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'La pesca en mares septentrionales afronta cambios en la distribución de especies. ¿Cómo ajustarías la gestión?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subir capturas actuales para aprovechar la temporada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -9, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cuotas revisables y cooperación con flotas vecinas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 11),
           (v_r5, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Prohibir toda pesca durante años sin apoyo a trabajadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -6, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar cambio de artes y formación de pescadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 1, 8);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'Los municipios pequeños tienen dificultades para mantener escuelas y servicios digitales. ¿Qué inversión elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'Los municipios pequeños tienen dificultades para mantener escuelas y servicios digitales. ¿Qué inversión elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Cerrar escuelas rurales y ofrecer únicamente clases en línea', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -8, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Conexiones fiables y centros compartidos con transporte escolar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Ofrecer incentivos a docentes y compartir especialistas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 6, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Construir un gran centro sin resolver desplazamientos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -3, 5);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r4 AND enunciado = 'El tráfico marítimo del Báltico genera presión sobre la calidad del agua y los puertos. ¿Cómo actuarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Septentrional 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r4, 'El tráfico marítimo del Báltico genera presión sobre la calidad del agua y los puertos. ¿Cómo actuarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mejorar tratamiento portuario y coordinar normas de vertidos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 5, 11),
           (v_r7, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Financiar puertos eléctricos y seguimiento de contaminación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 6, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Bajar requisitos ambientales para atraer barcos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, 2, 7),
           (v_r7, v_solucion, -7, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restringir todo tráfico comercial sin rutas alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r4, v_solucion, -9, 4),
           (v_r5, v_solucion, -4, -1);


    -- ========== EUROPA OCCIDENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'Una ciudad de Europa Occidental necesita reducir alquileres y emisiones al mismo tiempo. ¿Qué política adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'Una ciudad de Europa Occidental necesita reducir alquileres y emisiones al mismo tiempo. ¿Qué política adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Limitar alquileres sin inspección ni ampliar oferta', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -3, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir viviendas en suelo periférico con tren y servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 1, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Rehabilitar edificios vacíos para vivienda asequible cerca del transporte', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 6, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Subvencionar solo nuevas viviendas de lujo esperando que bajen los precios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -4, 4);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'El Rin y otros ríos atraviesan zonas industriales y urbanas expuestas a inundaciones. ¿Cómo repartirías la inversión?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'El Rin y otros ríos atraviesan zonas industriales y urbanas expuestas a inundaciones. ¿Cómo repartirías la inversión?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Elevar defensas en ciudades densas y financiar medidas compensatorias aguas abajo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Renovar drenaje y adaptar edificios críticos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 4, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Recuperar llanuras de inundación aunque exija comprar tierras agrícolas y coordinar alertas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 4, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar seguros y compensaciones tras cada crecida sin cambiar el uso de suelo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -7, 2);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'La transición industrial requiere electricidad limpia y empleo estable. ¿Qué plan elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'La transición industrial requiere electricidad limpia y empleo estable. ¿Qué plan elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Trasladar procesos contaminantes a proveedores externos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 6, 10),
           (v_r9, v_solucion, -8, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Financiar eficiencia, electrificación y formación con objetivos verificables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 7, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cerrar plantas sin reconversión ni apoyo laboral', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -9, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear contratos de energía renovable para empresas y pequeñas industrias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 5, 8);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'Hospitales urbanos afrontan listas de espera y falta de personal. ¿Qué medida priorizarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'Hospitales urbanos afrontan listas de espera y falta de personal. ¿Qué medida priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Coordinar derivaciones y ampliar capacidad ambulatoria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 2, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reforzar atención primaria y retener profesionales con mejores turnos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 6, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Comprar equipamiento avanzado sin contratar personal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -2, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Derivar pacientes a sistemas vecinos sin acuerdos suficientes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 1, 6),
           (v_r6, v_solucion, -6, -2);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'El comercio en línea aumenta residuos de embalaje. ¿Qué sistema aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'El comercio en línea aumenta residuos de embalaje. ¿Qué sistema aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Exportar residuos mezclados a otros países', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 3, 7),
           (v_r18, v_solucion, -9, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Sustituir todo plástico por papel sin evaluar consumo de materiales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -1, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Responsabilidad del productor y envases reutilizables con logística inversa', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 8, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cobrar por envases desechables y ayudar al pequeño comercio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 6, 12);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'Varias áreas rurales pierden comercios y transporte público. ¿Cómo reforzarías sus servicios?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'Varias áreas rurales pierden comercios y transporte público. ¿Cómo reforzarías sus servicios?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Transporte a demanda y centros de servicios compartidos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 6, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Concentrar servicios especializados en núcleos comarcales y ofrecer transporte subvencionado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -2, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Concentrar todos los recursos en capitales regionales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -8, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Apoyar conectividad y cooperativas locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 2, 10);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r5 AND enunciado = 'Las redes eléctricas requieren interconexiones para integrar renovables. ¿Qué acuerdo elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Occidental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r5, 'Las redes eléctricas requieren interconexiones para integrar renovables. ¿Qué acuerdo elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Construir interconexiones con reparto de costes y protección del paisaje', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 7, 10),
           (v_r6, v_solucion, 3, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aumentar almacenamiento local y respuesta de demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Comprar energía en momentos de escasez sin contratos de respaldo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -5, 5),
           (v_r6, v_solucion, -4, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Bloquear intercambios y duplicar toda capacidad de reserva', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r5, v_solucion, -7, 4),
           (v_r4, v_solucion, -4, -1);


    -- ========== EUROPA MERIDIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'En una cuenca mediterránea, sequías prolongadas enfrentan consumo urbano, turismo y regadío. ¿Cómo asignarías agua?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'En una cuenca mediterránea, sequías prolongadas enfrentan consumo urbano, turismo y regadío. ¿Cómo asignarías agua?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir el regadío local e importar temporalmente productos de zonas norteafricanas con agua limitada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 6, 12),
           (v_r8, v_solucion, -11, -4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aumentar bombeo de acuíferos sin controlar extracciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -10, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir fugas y fijar cuotas transparentes con prioridad a usos esenciales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Construir desalación con renovables y financiar controles de salmuera mediante tarifas progresivas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 1, 16);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'El turismo estival eleva alquileres y satura servicios en ciudades costeras. ¿Qué medida aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'El turismo estival eleva alquileres y satura servicios en ciudades costeras. ¿Qué medida aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Prohibir todo alojamiento turístico de golpe sin alternativas laborales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -8, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Maximizar plazas turísticas y financiar servicios solo en verano', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -6, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cobrar una tasa turística para vivienda y transporte con seguimiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Limitar alquiler turístico en zonas tensas y promover visitas fuera de temporada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 5, 10);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'Los incendios forestales afectan áreas mediterráneas con abandono rural. ¿Cómo prevenirlos?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'Los incendios forestales afectan áreas mediterráneas con abandono rural. ¿Cómo prevenirlos?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar solo equipos de extinción sin prevención', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 0, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Gestión de vegetación, mosaicos agrícolas y protección de viviendas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 9, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Financiar actividad rural compatible y restaurar bosques adaptados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Replantar especies muy uniformes sin valorar riesgo de fuego', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -8, 2);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'Las olas de calor dificultan el trabajo y la vida en barrios urbanos. ¿Qué plan municipal elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'Las olas de calor dificultan el trabajo y la vida en barrios urbanos. ¿Qué plan municipal elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Adaptar horarios de trabajo y transporte con protección salarial', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 6, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Sombra, refugios climáticos y aislamiento de viviendas vulnerables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 8, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar aire acondicionado sin mejorar edificios ni red', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 1, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Reemplazar espacios verdes por aparcamientos cubiertos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -8, 1);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'Una región olivarera sufre pérdidas por plagas y variabilidad climática. ¿Qué apoyo concederías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'Una región olivarera sufre pérdidas por plagas y variabilidad climática. ¿Qué apoyo concederías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Apoyar transformación local y seguros vinculados a buenas prácticas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 2, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Expandir regadío intensivo en cuencas deficitarias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -8, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Compensar cosechas perdidas sin medidas de adaptación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 3, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Investigación, diversidad varietal y asistencia técnica a agricultores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 5, 13);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'La energía solar crece pero proyectos ocupan suelo agrícola valioso. ¿Qué criterios establecerías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'La energía solar crece pero proyectos ocupan suelo agrícola valioso. ¿Qué criterios establecerías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Planificar red, almacenamiento y participación local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 3, 13),
           (v_r5, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Autorizar instalaciones en cualquier tierra de menor precio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 2, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Priorizar tejados, suelos degradados y proyectos compatibles con cultivos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Frenar toda energía solar sin alternativas para reducir emisiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -7, 1);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r6 AND enunciado = 'Los puertos mediterráneos necesitan reducir contaminación del aire sin perder actividad. ¿Qué harías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Meridional 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r6, 'Los puertos mediterráneos necesitan reducir contaminación del aire sin perder actividad. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Atraer barcos mediante menores exigencias ambientales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 3, 7),
           (v_r8, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Renovar transporte terrestre y mejorar logística ferroviaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Electrificar atraques y coordinar estándares con puertos vecinos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, 5, 12),
           (v_r8, v_solucion, 2, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cerrar el puerto a gran parte del comercio sin plan de transición', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r6, v_solucion, -9, 1);


    -- ========== EUROPA ORIENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'En Europa Oriental hay edificios antiguos con altas pérdidas de calefacción. ¿Cómo reducirías facturas y emisiones?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'En Europa Oriental hay edificios antiguos con altas pérdidas de calefacción. ¿Cómo reducirías facturas y emisiones?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Rehabilitar bloques y modernizar calefacción de distrito', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 6, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Eliminar ayudas antes de renovar edificios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -7, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar carbón y gas sin incentivar eficiencia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 1, 7),
           (v_r13, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear préstamos accesibles y formación de instaladores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 3, 10);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'Una región agrícola de la cuenca del Danubio pierde suelo fértil y contamina cursos de agua. ¿Qué medida aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'Una región agrícola de la cuenca del Danubio pierde suelo fértil y contamina cursos de agua. ¿Qué medida aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Canalizar arroyos para cultivar hasta sus márgenes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -9, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aumentar insumos para maximizar rendimiento inmediato', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -6, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Compensar a agricultores por restaurar riberas y diversificar ingresos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Franjas vegetales, rotaciones y fertilización según análisis de suelo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 6, 12);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'Ciudades medianas pierden población joven por falta de oportunidades. ¿Cómo impulsarías empleo?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'Ciudades medianas pierden población joven por falta de oportunidades. ¿Cómo impulsarías empleo?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Concentrar inversión solo en la capital', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -7, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar trenes y conexión digital para trabajo y estudios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Formación técnica vinculada a empresas y apoyo a negocios locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Ofrecer rebajas fiscales sin compromisos de empleo duradero', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -3, 6);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'La red ferroviaria necesita mejoras y compite con transporte por carretera. ¿Qué priorizarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'La red ferroviaria necesita mejoras y compite con transporte por carretera. ¿Qué priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ampliar únicamente carreteras y aparcamientos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 0, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Renovar trenes regionales y logística de mercancías', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Modernizar corredores existentes y estaciones de intercambio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 6, 12),
           (v_r5, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Construir alta velocidad sin asegurar demanda ni mantenimiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -5, 7);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'Una zona minera debe cerrar explotaciones no rentables. ¿Cómo protegerías a trabajadores?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'Una zona minera debe cerrar explotaciones no rentables. ¿Cómo protegerías a trabajadores?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reconversión industrial, formación y restauración de terrenos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar de inmediato sin protección laboral', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -10, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mantener minas deficitarias sin fecha de revisión', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -5, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Atraer nuevos empleos con ayudas ligadas a contratos estables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 4, 11);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'En una cuenca de Europa Oriental existen riesgos de inundación y daños en infraestructuras. ¿Qué plan adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'En una cuenca de Europa Oriental existen riesgos de inundación y daños en infraestructuras. ¿Qué plan adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reforzar hospitales, puentes y redes de emergencia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 6, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aumentar defensas de un solo tramo sin estudiar efectos aguas abajo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -2, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reconstruir después de cada crecida con las mismas especificaciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -8, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Alertas, drenaje y restauración de humedales con coordinación entre países de la cuenca', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 7, 13);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r7 AND enunciado = 'Los agricultores dependen de pocas rutas para vender cereales. ¿Cómo mejorarías su resiliencia?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Europa Oriental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r7, 'Los agricultores dependen de pocas rutas para vender cereales. ¿Cómo mejorarías su resiliencia?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mantener reservas de emergencia y limitar temporalmente exportaciones de cereales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 5, 11),
           (v_r8, v_solucion, -9, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Diversificar rutas, almacenamiento y acuerdos comerciales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 7, 11),
           (v_r8, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar exportaciones de grano durante una mala cosecha en el norte de África, reduciendo reservas locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, -6, 9),
           (v_r8, v_solucion, 8, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear reservas transparentes y apoyar cooperativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r7, v_solucion, 5, 8);


<<<<<<< HEAD
    -- ========== ÁFRICA SEPTENTRIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'Una ciudad del norte de África sufre cortes de agua y pérdidas en tuberías. ¿Cómo asegurarías el suministro?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 1';
=======
    -- ========== NORTE DE ÁFRICA ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'Una ciudad del norte de África sufre cortes de agua y pérdidas en tuberías. ¿Cómo asegurarías el suministro?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 1';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'Una ciudad del norte de África sufre cortes de agua y pérdidas en tuberías. ¿Cómo asegurarías el suministro?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reparar fugas y priorizar consumo doméstico esencial', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 8, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir desalación con energías renovables y gestión de salmuera', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 6, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar extracción de acuíferos sin evaluar recarga', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -10, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Comprar alimentos que consumen mucha agua en lugar de producirlos localmente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 2, 7),
           (v_r6, v_solucion, 1, 5);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'El avance de la salinización amenaza tierras agrícolas del delta del Nilo. ¿Qué inversión elegirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 2';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 2';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'El avance de la salinización amenaza tierras agrícolas del delta del Nilo. ¿Qué inversión elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Convertir tierras muy afectadas a otros usos con apoyo a agricultores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 1, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Proteger zonas agrícolas con infraestructuras y monitoreo costero', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 3, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Intensificar bombeo de agua subterránea sin límites', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -8, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mejorar drenaje y adaptar cultivos a la salinidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 8, 14);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'Jóvenes de ciudades norteafricanas tienen formación pero encuentran pocos empleos estables. ¿Qué programa financiarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 3';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 3';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'Jóvenes de ciudades norteafricanas tienen formación pero encuentran pocos empleos estables. ¿Qué programa financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ofrecer exenciones fiscales sin exigir contratación local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -2, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Promover empleo tecnológico con acceso a conectividad y capacitación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 6, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aprendizaje remunerado y apoyo a pequeñas empresas con evaluación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 4, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear puestos temporales públicos sin formación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 0, 4);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'Una zona desértica atrae grandes proyectos solares para exportar electricidad. ¿Qué condiciones pondrías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 4';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 4';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'Una zona desértica atrae grandes proyectos solares para exportar electricidad. ¿Qué condiciones pondrías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Priorizar pequeñas redes para servicios rurales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Exportar la mayor parte de la electricidad para recaudar fondos destinados a la red local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -3, 15),
           (v_r6, v_solucion, 7, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reservar capacidad local y compartir ingresos con comunidades', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 8, 12),
           (v_r6, v_solucion, 3, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Construir sin evaluar suelo ni acceso local a recursos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -6, 4);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'La subida del precio de cereales importados encarece alimentos básicos. ¿Qué harías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 5';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 5';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'La subida del precio de cereales importados encarece alimentos básicos. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Invertir en almacenamiento y cultivos adaptados a poca agua', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 2, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Diversificar proveedores y ofrecer ayudas alimentarias focalizadas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 6, 13),
           (v_r7, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Congelar todos los precios sin financiar distribución', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -6, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Ampliar cultivos de alto consumo hídrico para reducir importaciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -10, 4);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'Una ciudad turística costera debe mejorar la gestión de residuos. ¿Qué medida elegirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 6';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 6';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'Una ciudad turística costera debe mejorar la gestión de residuos. ¿Qué medida elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Construir incineración sin controles de emisiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -8, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Recogida separada, tratamiento y empleo formal para recicladores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Trasladar residuos a vertederos sin control en zonas interiores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -8, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cobrar tasas turísticas para financiar saneamiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 2, 10);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r8 AND enunciado = 'El calor estival aumenta la demanda de refrigeración en barrios de bajos ingresos. ¿Cómo actuarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Septentrional 7';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de África 7';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r8, 'El calor estival aumenta la demanda de refrigeración en barrios de bajos ingresos. ¿Cómo actuarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar aparatos de refrigeración sin mejorar la red', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 1, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Eliminar ayudas eléctricas durante los picos sin protección social', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, -9, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Sombra urbana, ventilación pasiva y aislamiento en viviendas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 8, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear espacios frescos públicos y adaptar horarios de trabajo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r8, v_solucion, 5, 9);


    -- ========== ÁFRICA OCCIDENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'La variabilidad de lluvias en el Sahel dificulta mantener cosechas de secano. ¿Qué estrategia financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'La variabilidad de lluvias en el Sahel dificulta mantener cosechas de secano. ¿Qué estrategia financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Recuperar suelos, cultivar variedades resistentes y mejorar previsiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 7, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Depender solo de importaciones de grano barato', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -4, 6),
           (v_r8, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Extender regadío con pozos sin seguimiento de acuíferos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -7, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear reservas alimentarias y seguros ligados a alertas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 6, 9);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'La producción de cacao en África Occidental enfrenta ingresos bajos y presión sobre bosques. ¿Cómo mejorarías la cadena?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'La producción de cacao en África Occidental enfrenta ingresos bajos y presión sobre bosques. ¿Cómo mejorarías la cadena?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ampliar cultivos en tierras degradadas y usar una parte del ingreso para restaurar bosque', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -2, 14),
           (v_r5, v_solucion, 3, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Contratos justos y agroforestería en parcelas existentes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 9, 12),
           (v_r5, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Financiar transformación local y cooperativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 2, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Imponer certificaciones costosas sin apoyo a pequeños agricultores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -5, 3);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'Los barrios de una ciudad costera se inundan durante lluvias intensas. ¿Qué obra priorizarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'Los barrios de una ciudad costera se inundan durante lluvias intensas. ¿Qué obra priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Drenaje, retirada de residuos y protección de humedales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 8, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Canalizar aguas a barrios vecinos sin consultar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -8, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Adaptar escuelas y viviendas vulnerables con alertas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 3, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Pavimentar toda superficie libre para facilitar tránsito', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -8, 1);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'Las pequeñas empresas necesitan electricidad fiable y asequible. ¿Qué sistema impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'Las pequeñas empresas necesitan electricidad fiable y asequible. ¿Qué sistema impulsarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar generadores diésel sin límite', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 1, 6),
           (v_r8, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Minirredes renovables con tarifas sostenibles y mantenimiento local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 4, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir una central grande sin conexiones a barrios periféricos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -5, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Rehabilitar redes y apoyar usos productivos eficientes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 6, 10);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'Una comunidad pesquera registra menos capturas frente a flotas industriales. ¿Qué política adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'Una comunidad pesquera registra menos capturas frente a flotas industriales. ¿Qué política adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Vender más licencias sin controlar extracción', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -9, 4),
           (v_r5, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar temporalmente áreas críticas con compensaciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 1, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Vigilar capturas y acordar límites con acceso artesanal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 8, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mejorar conservación de pescado y diversificación laboral', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 6, 10);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'Escuelas rurales tienen asistencia irregular por distancias y falta de materiales. ¿Cómo aumentarías el acceso?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'Escuelas rurales tienen asistencia irregular por distancias y falta de materiales. ¿Cómo aumentarías el acceso?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Formar docentes locales y facilitar transporte y comidas escolares', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar escuelas dispersas para concentrar recursos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -5, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Repartir tabletas sin energía estable ni formación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Ofrecer becas y calendarios adaptados a necesidades familiares', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 3, 9);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r9 AND enunciado = 'Los mercados regionales pierden alimentos por falta de refrigeración y carreteras deficientes. ¿Qué inversión escogerías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Occidental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r9, 'Los mercados regionales pierden alimentos por falta de refrigeración y carreteras deficientes. ¿Qué inversión escogerías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir controles sanitarios para vender más rápido', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -9, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Almacenes solares y mejoras de rutas de última milla', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 4, 10),
           (v_r10, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Organizar cooperativas de transporte y almacenamiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, 5, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Construir un gran centro logístico lejos de productores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r9, v_solucion, -2, 7);


    -- ========== ÁFRICA CENTRAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'La expansión de carreteras en la cuenca del Congo facilita comercio pero fragmenta bosques. ¿Cómo planificarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'La expansión de carreteras en la cuenca del Congo facilita comercio pero fragmenta bosques. ¿Cómo planificarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Abrir carreteras nuevas sin ordenación del suelo ni control de la tala', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -8, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar rutas existentes y evitar zonas ecológicas sensibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 7, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cancelar toda conexión sin alternativas para pueblos aislados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -7, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Combinar transporte fluvial y caminos rurales mantenidos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 5, 9);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'Una comunidad junto a un río tiene abundante agua pero problemas de potabilidad. ¿Qué harías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'Una comunidad junto a un río tiene abundante agua pero problemas de potabilidad. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Construir pozos protegidos y vigilar calidad del agua', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Repartir agua embotellada mientras dure la financiación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Confiar en que el agua del río es segura por su abundancia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -9, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Instalar tratamiento comunitario, saneamiento y mantenimiento local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 10, 15);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'La demanda de cobalto impulsa minería en África Central. ¿Qué acuerdo aceptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'La demanda de cobalto impulsa minería en África Central. ¿Qué acuerdo aceptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar exportaciones de cobalto con inspecciones graduales y destinar regalías a servicios públicos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -6, 16),
           (v_r17, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Suspender concesiones de mayor riesgo y dedicar recursos a diversificar el empleo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -4, 9),
           (v_r5, v_solucion, -6, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Exigir seguridad laboral, trazabilidad y restauración con ingresos locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 7, 12),
           (v_r5, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar procesamiento local con controles de residuos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 6, 11);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'La tala comercial amenaza bosques que sostienen ingresos comunitarios. ¿Qué modelo aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'La tala comercial amenaza bosques que sostienen ingresos comunitarios. ¿Qué modelo aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Permitir tala intensiva para recaudar rápidamente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -10, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar todas las actividades forestales sin compensación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -8, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Pagar conservación y apoyar productos forestales no madereros', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 4, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Concesiones vigiladas y derechos de gestión comunitaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 8, 11);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'Las lluvias y crecidas interrumpen el acceso a centros de salud rurales. ¿Cómo mejorarías la atención?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'Las lluvias y crecidas interrumpen el acceso a centros de salud rurales. ¿Cómo mejorarías la atención?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Clínicas con reservas, equipos móviles y rutas de acceso adaptadas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 8, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Depender solo de campañas médicas ocasionales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 0, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Formar personal local y mejorar comunicaciones de emergencia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 7, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Concentrar recursos en hospitales de capitales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -7, 2);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'Un proyecto hidroeléctrico puede ampliar el acceso a electricidad pero modificar ecosistemas fluviales. ¿Qué decidirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'Un proyecto hidroeléctrico puede ampliar el acceso a electricidad pero modificar ecosistemas fluviales. ¿Qué decidirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Combinar centrales pequeñas y energía solar distribuida', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 7, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Priorizar exportación eléctrica sin garantías comunitarias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 1, 8),
           (v_r11, v_solucion, 3, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir sin valorar pesca ni sedimentos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -10, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Evaluar caudales, reasentamiento voluntario y acceso local antes de aprobar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 5, 13),
           (v_r11, v_solucion, 1, 4);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r10 AND enunciado = 'La malaria afecta a comunidades cercanas a zonas húmedas. ¿Qué programa financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Central 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r10, 'La malaria afecta a comunidades cercanas a zonas húmedas. ¿Qué programa financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Comprar tratamientos sin asegurar diagnóstico ni distribución', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, -5, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Centrar todos los recursos en hospitales sin prevención', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 0, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Prevención con mosquiteras, diagnóstico temprano y atención accesible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 6, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mejorar vigilancia, drenaje apropiado y educación sanitaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r10, v_solucion, 4, 8);


    -- ========== ÁFRICA ORIENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'Pastores y agricultores del Cuerno de África pierden ingresos durante periodos de escasez de lluvia. ¿Cómo responderías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'Pastores y agricultores del Cuerno de África pierden ingresos durante periodos de escasez de lluvia. ¿Cómo responderías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Cerrar rutas de pastoreo sin acuerdos comunitarios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -9, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Importar alimentos y abandonar inversión rural', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -4, 6),
           (v_r8, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Gestionar puntos de agua compartidos, movilidad ganadera y alertas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 6, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear reservas de forraje y seguros de emergencia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 6, 10);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'En una ciudad de África Oriental crecen los asentamientos sin saneamiento suficiente. ¿Qué plan elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'En una ciudad de África Oriental crecen los asentamientos sin saneamiento suficiente. ¿Qué plan elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mejorar drenaje y servicios por fases con participación vecinal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 6, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Desalojar barrios sin alternativa habitacional', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -10, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir viviendas alejadas sin transporte ni servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -5, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Saneamiento descentralizado y conexiones asequibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 5, 11);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'Países de la cuenca del Nilo necesitan electricidad, riego y agua potable. ¿Qué acuerdo impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'Países de la cuenca del Nilo necesitan electricidad, riego y agua potable. ¿Qué acuerdo impulsarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reservar más agua para asegurar la producción hidroeléctrica durante la estación seca', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 8, 16),
           (v_r8, v_solucion, -12, -5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Invertir en eficiencia hídrica y energía alternativa', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 2, 9),
           (v_r8, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aplazar toda inversión sin resolver la demanda creciente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -5, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Compartir datos y fijar reglas de caudal y sequía entre países', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 7, 12),
           (v_r8, v_solucion, 3, 8);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'El turismo de naturaleza aporta empleo pero aumenta presión sobre fauna y hábitats. ¿Qué política adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'El turismo de naturaleza aporta empleo pero aumenta presión sobre fauna y hábitats. ¿Qué política adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ampliar alojamientos en corredores de fauna sin estudios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -7, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Promover turismo comunitario y empleo en conservación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 3, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Limitar aforo y repartir ingresos con comunidades cercanas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 4, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cerrar parques al turismo sin financiar empleos alternativos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -6, 1);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'Los pequeños productores de leche pierden mercancía por cortes eléctricos y transporte lento. ¿Qué harías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'Los pequeños productores de leche pierden mercancía por cortes eléctricos y transporte lento. ¿Qué harías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Eliminar refrigeración para reducir precios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -8, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar caminos rurales y control sanitario', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 3, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Vender toda la leche a un único comprador sin condiciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -2, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cadena de frío cooperativa y energía solar para centros de recogida', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 9, 14);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'El crecimiento de ciudades costeras aumenta demanda de transporte y contaminación. ¿Qué infraestructura elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'El crecimiento de ciudades costeras aumenta demanda de transporte y contaminación. ¿Qué infraestructura elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mejorar tren urbano en corredores de alta demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 2, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ampliar vías para coches privados sin transporte público', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -3, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Autobuses rápidos y vías peatonales con tarifas accesibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 7, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Subvencionar combustible sin planes de movilidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -4, 1);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r11 AND enunciado = 'Una región productora de té y café busca mejorar ingresos ante mercados volátiles. ¿Qué opción escogerías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Oriental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r11, 'Una región productora de té y café busca mejorar ingresos ante mercados volátiles. ¿Qué opción escogerías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Especializar toda la producción en un solo mercado de exportación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -5, 6),
           (v_r5, v_solucion, 2, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Garantizar precios altos sin fondo de respaldo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, -2, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Invertir en procesamiento local y estándares de calidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 4, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Diversificar cultivos y apoyar comercialización cooperativa', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r11, v_solucion, 7, 10);


<<<<<<< HEAD
    -- ========== ÁFRICA MERIDIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'En África Meridional, cortes eléctricos afectan empresas y servicios. ¿Qué transición energética financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'En África Meridional, cortes eléctricos afectan empresas y servicios. ¿Qué transición energética financiarías?');
=======
    -- ========== ÁFRICA AUSTRAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'En África Austral, cortes eléctricos afectan empresas y servicios. ¿Qué transición energética financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'En África Austral, cortes eléctricos afectan empresas y servicios. ¿Qué transición energética financiarías?');
>>>>>>> devSergio
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Combinar generación distribuida y capacitación de trabajadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Rehabilitar redes, ampliar renovables y almacenamiento por fases', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Importar electricidad sin contratos de respaldo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 2, 6),
           (v_r11, v_solucion, -4, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Prolongar temporalmente centrales de carbón con filtros y fecha de cierre para evitar cortes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -3, 13);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'Una ciudad de clima seco debe reducir riesgo de escasez de agua. ¿Qué medida aplicarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 2';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 2';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'Una ciudad de clima seco debe reducir riesgo de escasez de agua. ¿Qué medida aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir fugas, reutilizar agua tratada y proteger consumo básico', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 7, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cobrar tarifas progresivas con ayudas a hogares vulnerables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir nuevos embalses sin evaluar evaporación ni demanda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Bombear acuíferos sin límites para evitar restricciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -10, 2);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'El cierre de minas deja terrenos contaminados y trabajadores sin empleo. ¿Cómo actuarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 3';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 3';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'El cierre de minas deja terrenos contaminados y trabajadores sin empleo. ¿Cómo actuarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Atraer industrias con obligaciones ambientales y empleo local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 2, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Restaurar terrenos y formar trabajadores para nuevas actividades', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 4, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar explotaciones deficitarias indefinidamente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -7, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Abandonar instalaciones para ahorrar gasto', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -10, -1);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'La desigualdad urbana obliga a muchos trabajadores a realizar largos desplazamientos. ¿Qué plan urbanístico adoptarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 4';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 4';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'La desigualdad urbana obliga a muchos trabajadores a realizar largos desplazamientos. ¿Qué plan urbanístico adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Vivienda asequible cerca del empleo y transporte público seguro', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 6, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir más viviendas periféricas sin conexión', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -5, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar trenes y autobuses entre barrios y centros laborales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Financiar aparcamientos en centros de negocios exclusivamente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -4, 3);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'Una reserva natural comparte límites con comunidades ganaderas. ¿Cómo reducirías conflictos con fauna?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 5';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 5';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'Una reserva natural comparte límites con comunidades ganaderas. ¿Cómo reducirías conflictos con fauna?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Repartir ingresos turísticos y financiar pastoreo compatible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ampliar cercados sin estudiar movilidad animal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -5, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Corredores, compensación verificada y medidas preventivas para ganado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 6, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Expulsar actividades ganaderas sin acuerdos ni alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -9, -1);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'La disponibilidad irregular de lluvia afecta cosechas de maíz en zonas de secano. ¿Qué apoyo ofrecerías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 6';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 6';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'La disponibilidad irregular de lluvia afecta cosechas de maíz en zonas de secano. ¿Qué apoyo ofrecerías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar monocultivo en terrenos marginales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -8, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Comprar grano exterior barato sin apoyar agricultura local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -5, 4),
           (v_r3, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Crear reservas y diversificar cultivos y mercados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Semillas adaptadas, información climática y conservación de suelo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 9, 15);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r12 AND enunciado = 'Zonas industriales necesitan atraer inversión sin agravar contaminación. ¿Qué política elegirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Meridional 7';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: África Austral 7';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r12, 'Zonas industriales necesitan atraer inversión sin agravar contaminación. ¿Qué política elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir requisitos ambientales para captar empresas de otras regiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -4, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Crear parques industriales con tratamiento de residuos compartido', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Normas verificables, crédito para tecnologías limpias y formación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, 4, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cerrar instalaciones sin planes de reconversión', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r12, v_solucion, -7, 1);


<<<<<<< HEAD
    -- ========== ASIA SEPTENTRIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'El deshielo del permafrost en Siberia está dañando carreteras y edificios. ¿Cómo adaptarías las infraestructuras?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 1';
=======
    -- ========== NORTE DE ASIA ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'El deshielo del permafrost en Siberia está dañando carreteras y edificios. ¿Cómo adaptarías las infraestructuras?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 1';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'El deshielo del permafrost en Siberia está dañando carreteras y edificios. ¿Cómo adaptarías las infraestructuras?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reparar únicamente los desperfectos visibles cada año', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -6, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reforzar cimientos y trasladar por fases los servicios más expuestos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 9, 17);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Ampliar construcción en terrenos baratos sin estudios geotécnicos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -13, -4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear mapas de riesgo y priorizar hospitales y redes básicas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 4, 10);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Varias poblaciones del norte asiático dependen de suministros que llegan por rutas estacionales. ¿Qué inversión elegirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 2';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 2';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Varias poblaciones del norte asiático dependen de suministros que llegan por rutas estacionales. ¿Qué inversión elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar transporte aéreo de todos los bienes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Desarrollar producción local viable y energía distribuida', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 3, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar almacenes y diversificar rutas con sistemas de alerta', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Centralizar almacenes en ciudades lejanas para reducir costes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -8, -3);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Una comunidad siberiana depende de la industria extractiva para su empleo. ¿Cómo diversificarías su economía?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 3';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 3';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Una comunidad siberiana depende de la industria extractiva para su empleo. ¿Cómo diversificarías su economía?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Invertir ingresos mineros en infraestructuras y nuevas empresas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 7, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar todas las explotaciones sin transición laboral', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -12, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Autorizar más explotaciones con requisitos ambientales mínimos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 6, 12),
           (v_r17, v_solucion, 2, 6),
           (v_r4, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Crear formación y empleo en mantenimiento, restauración y servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 4, 12);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Incendios en bosques boreales generan humo que afecta a poblaciones lejanas. ¿Qué medidas tomarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 4';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 4';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Incendios en bosques boreales generan humo que afecta a poblaciones lejanas. ¿Qué medidas tomarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Recuperar ecosistemas dañados y mejorar alertas a comunidades', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 6, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ignorar incendios alejados de ciudades aunque el humo se extienda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -8, -2),
           (v_r17, v_solucion, -6, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Monitoreo, gestión forestal adaptada y protección sanitaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 10, 16),
           (v_r17, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir únicamente en equipos de extinción', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 2, 6);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Se propone ampliar una ruta comercial en aguas árticas con temporadas de navegación cambiantes. ¿Qué condiciones exigirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 5';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 5';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Se propone ampliar una ruta comercial en aguas árticas con temporadas de navegación cambiantes. ¿Qué condiciones exigirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Ampliar temporalmente la temporada comercial con límites de velocidad y tasas para conservación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 5, 16),
           (v_r4, v_solucion, -7, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Suspender ampliaciones y financiar alternativas de transporte', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 0, 5),
           (v_r17, v_solucion, -5, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Límites de tráfico, protección de fauna y capacidad de respuesta ambiental', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 5, 9),
           (v_r4, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir en puertos existentes y monitoreo antes de ampliar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -1, 7),
           (v_r17, v_solucion, 1, 4);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Los pueblos remotos afrontan falta de atención médica especializada durante el invierno. ¿Cómo reforzarías los servicios?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 6';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 6';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Los pueblos remotos afrontan falta de atención médica especializada durante el invierno. ¿Cómo reforzarías los servicios?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Construir un hospital único en una capital regional', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -4, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Formar personal local y reforzar reservas de medicación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 5, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Depender de visitas de especialistas sin calendario estable', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -7, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Equipos locales con telemedicina y transporte sanitario planificado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 8, 14);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r13 AND enunciado = 'Los asentamientos septentrionales dependen de calefacción y combustible transportado a gran distancia. ¿Cómo reducirías su vulnerabilidad?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Septentrional 7';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Norte de Asia 7';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r13, 'Los asentamientos septentrionales dependen de calefacción y combustible transportado a gran distancia. ¿Cómo reducirías su vulnerabilidad?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar reservas de combustible sin mejorar eficiencia', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 3, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Retirar sistemas existentes antes de comprobar alternativas fiables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, -12, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Probar microrredes con almacenamiento y sistemas híbridos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 1, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Aislar edificios y modernizar sistemas térmicos según condiciones locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r13, v_solucion, 7, 15);


    -- ========== ASIA CENTRAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'Los ríos Amu Daria y Sir Daria sostienen agricultura y ecosistemas en Asia Central. ¿Qué gestión del agua propondrías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'Los ríos Amu Daria y Sir Daria sostienen agricultura y ecosistemas en Asia Central. ¿Qué gestión del agua propondrías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Compensar transición a cultivos menos exigentes y recuperar humedales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 3, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mantener parte del algodón para proteger el empleo y aplicar cuotas hídricas decrecientes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -4, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reservar toda el agua disponible a las zonas más productivas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -7, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mejorar riego y coordinar caudales mínimos entre países', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 9, 14);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'La región del mar de Aral sufre polvo salino y pérdida de medios de vida. ¿Qué inversión priorizarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'La región del mar de Aral sufre polvo salino y pérdida de medios de vida. ¿Qué inversión priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mejorar agua potable y seguimiento sanitario de comunidades', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 7, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Trasladar población sin participación ni garantías laborales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -12, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Financiar grandes obras sin acuerdo sobre el uso de agua', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -5, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restaurar vegetación resistente y apoyar actividades locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 5, 15);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'Las economías sin salida al mar necesitan conexiones comerciales fiables. ¿Cómo mejorarías sus rutas?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'Las economías sin salida al mar necesitan conexiones comerciales fiables. ¿Cómo mejorarías sus rutas?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Depender de una sola ruta barata y un único socio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -4, 9),
           (v_r13, v_solucion, 2, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Modernizar ferrocarriles y aduanas con acuerdos de tránsito', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 6, 14),
           (v_r17, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar camiones sin resolver pasos fronterizos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 0, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Diversificar corredores y mejorar almacenamiento logístico', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 6, 10),
           (v_r15, v_solucion, 1, 4);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'El retroceso de glaciares de montaña altera la disponibilidad estacional de agua. ¿Qué plan impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'El retroceso de glaciares de montaña altera la disponibilidad estacional de agua. ¿Qué plan impulsarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Monitorear reservas y acordar reglas de uso durante años secos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 10, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reducir pérdidas de riego y proteger cuencas de montaña', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir embalses sin evaluar sedimentos ni impactos locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -5, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Priorizar industrias de alto consumo para aumentar ingresos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -10, 5);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'Una ciudad centroasiática registra contaminación por calefacción y tráfico en invierno. ¿Cómo mejorarías el aire?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'Una ciudad centroasiática registra contaminación por calefacción y tráfico en invierno. ¿Cómo mejorarías el aire?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Trasladar industrias contaminantes fuera de zonas urbanas sin controles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -6, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar transporte público y controlar emisiones industriales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 3, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Restringir calefacción sin ofrecer alternativas a hogares pobres', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -12, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Aislar viviendas y sustituir sistemas de calefacción más contaminantes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 8, 14);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'Las localidades remotas tienen poca conectividad digital y escasas opciones de formación. ¿Qué inversión elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'Las localidades remotas tienen poca conectividad digital y escasas opciones de formación. ¿Qué inversión elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Repartir equipos sin conexión ni mantenimiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -3, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Compartir centros técnicos entre municipios con transporte', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 6, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Financiar solo universidades de las capitales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -5, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Internet fiable y formación profesional vinculada a empleos locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 8, 15);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r14 AND enunciado = 'La dependencia de petróleo y gas expone los presupuestos públicos a variaciones de precios. ¿Cómo diversificarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Central 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r14, 'La dependencia de petróleo y gas expone los presupuestos públicos a variaciones de precios. ¿Cómo diversificarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar gasto permanente durante años de precios altos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -10, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Desarrollar energía renovable e industrias con demanda verificada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 3, 12),
           (v_r13, v_solucion, -3, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir inversión en servicios para acumular reservas rápidamente', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, -9, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir ingresos en educación, empresas y un fondo de estabilización', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r14, v_solucion, 6, 15);


<<<<<<< HEAD
    -- ========== ASIA OCCIDENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Una ciudad de la península arábiga depende de desalación para beber. ¿Cómo reducirías sus costes y riesgos ambientales?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 1';
=======
    -- ========== ORIENTE MEDIO ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Una ciudad de la península arábiga depende de desalación para beber. ¿Cómo reducirías sus costes y riesgos ambientales?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 1';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Una ciudad de la península arábiga depende de desalación para beber. ¿Cómo reducirías sus costes y riesgos ambientales?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Eficiencia hídrica y desalación con renovables y control de salmuera', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 6, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reutilizar agua tratada para usos no potables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir más plantas alimentadas con combustibles sin valorar vertidos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 2, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mantener precios muy bajos sin incentivos al ahorro', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -9, 5);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Una economía exportadora de petróleo quiere prepararse para cambios de demanda. ¿Qué inversión priorizarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 2';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 2';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Una economía exportadora de petróleo quiere prepararse para cambios de demanda. ¿Qué inversión priorizarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Financiar industrias limpias con criterios de empleo y viabilidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 2, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reducir servicios públicos para compensar menores ingresos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -9, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Formación, sectores no petroleros y reservas presupuestarias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir todos los ingresos en aumentar capacidad extractiva', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -6, 9),
           (v_r17, v_solucion, 2, 5);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'El calor estival aumenta riesgos para trabajadores al aire libre. ¿Qué política adoptarías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 3';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 3';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'El calor estival aumenta riesgos para trabajadores al aire libre. ¿Qué política adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mecanizar tareas y formar trabajadores para nuevas funciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 3, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mantener horarios habituales con primas económicas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -7, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Pausas, horarios adaptados, sombra y supervisión laboral', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 10, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Suspender todas las obras durante meses sin protección salarial', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -7, 6);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Una ciudad con crecimiento rápido necesita vivienda y transporte. ¿Qué plan urbano elegirías?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 4';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 4';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Una ciudad con crecimiento rápido necesita vivienda y transporte. ¿Qué plan urbano elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Extender urbanizaciones dependientes del coche', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -5, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Rehabilitar barrios y construir transporte de alta capacidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Priorizar vivienda de lujo para atraer capital', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -4, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Barrios compactos con transporte público y edificios eficientes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 9, 12);

    -- Problema 5 de 7
<<<<<<< HEAD
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Un río compartido por países de Asia Occidental presenta demandas agrícolas y urbanas crecientes. ¿Qué acuerdo impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Un río compartido por países de Asia Occidental presenta demandas agrícolas y urbanas crecientes. ¿Qué acuerdo impulsarías?');
=======
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Un río compartido por países de Oriente Medio presenta demandas agrícolas y urbanas crecientes. ¿Qué acuerdo impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Un río compartido por países de Oriente Medio presenta demandas agrícolas y urbanas crecientes. ¿Qué acuerdo impulsarías?');
>>>>>>> devSergio
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reducir pérdidas de riego y reutilizar agua urbana', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 6, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Intercambiar datos y negociar caudales y prioridades en escasez', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 5, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reservar más agua aguas arriba sin coordinación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -8, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Suspender cooperación hasta resolver desacuerdos políticos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -11, -2);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'Una región árida importa gran parte de sus alimentos. ¿Cómo mejorarías la seguridad alimentaria?') THEN
<<<<<<< HEAD
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 6';
=======
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 6';
>>>>>>> devSergio
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'Una región árida importa gran parte de sus alimentos. ¿Cómo mejorarías la seguridad alimentaria?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Producir alimentos adaptados y reducir desperdicio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 4, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Adquirir producción agrícola en África Oriental con contratos que reservan alimentos para el mercado local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 6, 15),
           (v_r11, v_solucion, -5, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Diversificar proveedores y reservas con contratos transparentes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 8, 10),
           (v_r3, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Extender cultivos sedientos usando agua subvencionada', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -7, 4);

    -- Problema 7 de 7
<<<<<<< HEAD
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'El tráfico comercial marítimo de Asia Occidental presiona ecosistemas costeros. ¿Qué política elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Occidental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'El tráfico comercial marítimo de Asia Occidental presiona ecosistemas costeros. ¿Qué política elegirías?');
=======
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r15 AND enunciado = 'El tráfico comercial marítimo de Oriente Medio presiona ecosistemas costeros. ¿Qué política elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oriente Medio 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r15, 'El tráfico comercial marítimo de Oriente Medio presiona ecosistemas costeros. ¿Qué política elegirías?');
>>>>>>> devSergio
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Restringir todo el tráfico sin alternativas comerciales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, -12, 2),
           (v_r17, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Crear zonas marinas protegidas y rutas compatibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 1, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir estándares ambientales para captar más tráfico', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 5, 10),
           (v_r8, v_solucion, -8, -2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Modernizar puertos y vigilar vertidos y emisiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r15, v_solucion, 7, 15),
           (v_r8, v_solucion, 1, 5);


    -- ========== ASIA MERIDIONAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'Las lluvias monzónicas provocan inundaciones en zonas densamente pobladas del sur de Asia. ¿Qué plan financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'Las lluvias monzónicas provocan inundaciones en zonas densamente pobladas del sur de Asia. ¿Qué plan financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Alertas, drenaje y espacios de laminación de crecidas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 8, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reconstruir en las mismas zonas con materiales vulnerables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -11, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Elevar diques sin revisar efectos aguas abajo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Adaptar viviendas y servicios con reubicación voluntaria cuando proceda', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 5, 11);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'Una gran ciudad del sur de Asia registra mala calidad del aire. ¿Qué medida aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'Una gran ciudad del sur de Asia registra mala calidad del aire. ¿Qué medida aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Restringir vehículos privados sin alternativas para trabajadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -4, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Trasladar fábricas contaminantes a municipios sin controles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 4, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar autobuses y reducir emisiones de obras y residuos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 5, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Transporte limpio, control de emisiones industriales y combustibles domésticos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 8, 17);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'La agricultura depende de acuíferos sometidos a extracciones intensivas. ¿Qué incentivo elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'La agricultura depende de acuíferos sometidos a extracciones intensivas. ¿Qué incentivo elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar bombeo eléctrico ilimitado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -11, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Medición, riego eficiente y apoyo a cultivos de menor consumo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 9, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar importaciones sin apoyar productores locales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -6, 6),
           (v_r18, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Garantizar ingresos durante la transición agrícola', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 4, 11);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'Los talleres textiles generan empleo pero contaminan ríos y presentan problemas laborales. ¿Cómo regularías el sector?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'Los talleres textiles generan empleo pero contaminan ríos y presentan problemas laborales. ¿Cómo regularías el sector?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Conceder dos años de transición a pequeños talleres, con financiación y controles de vertidos progresivos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -3, 14),
           (v_r5, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Facilitar créditos para procesos limpios y capacitación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 2, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cerrar talleres sin alternativas laborales ni plazos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -11, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Tratamiento compartido de aguas y cumplimiento laboral verificable', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 4, 15),
           (v_r5, v_solucion, 1, 5);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'La salinización amenaza tierras y agua potable en deltas costeros. ¿Cómo adaptarías las comunidades?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'La salinización amenaza tierras y agua potable en deltas costeros. ¿Cómo adaptarías las comunidades?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Insistir en cultivos sensibles a la salinidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -9, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir defensas rígidas sin evaluar sedimentos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -4, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Facilitar nuevas actividades y realojamiento voluntario', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 1, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restaurar manglares, agua segura y cultivos adaptados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 10, 13);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'Una región rural registra abandono escolar por costes y responsabilidades familiares. ¿Qué programa financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'Una región rural registra abandono escolar por costes y responsabilidades familiares. ¿Qué programa financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar plazas urbanas sin transporte', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -4, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Sustituir enseñanza presencial por vídeos sin conectividad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -5, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Formar docentes y mejorar instalaciones con criterios de accesibilidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 6, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Comidas escolares, transporte y apoyo económico a familias', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 9, 13);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r16 AND enunciado = 'La demanda de electricidad crece rápidamente en el sur de Asia. ¿Cómo ampliarías el acceso?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Meridional 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r16, 'La demanda de electricidad crece rápidamente en el sur de Asia. ¿Cómo ampliarías el acceso?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Expandir carbón sin control de contaminación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 2, 8),
           (v_r18, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Renovables, red y almacenamiento con protección a hogares vulnerables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 8, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar eficiencia y microrredes rurales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Congelar tarifas sin financiar ampliación ni mantenimiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r16, v_solucion, -6, 2);


    -- ========== ASIA ORIENTAL ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'En ciudades costeras de Asia Oriental los tifones y marejadas ponen en riesgo barrios y fábricas. ¿Qué plan elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'En ciudades costeras de Asia Oriental los tifones y marejadas ponen en riesgo barrios y fábricas. ¿Qué plan elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mejorar alertas, refugios y protección de infraestructuras críticas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 8, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reconstruir siempre en áreas expuestas sin medidas nuevas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -12, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Restaurar barreras naturales y adaptar construcciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Proteger únicamente las zonas industriales más rentables', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 3, 6);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'Algunas economías de Asia Oriental envejecen y necesitan más cuidados. ¿Cómo organizarías los servicios?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'Algunas economías de Asia Oriental envejecen y necesitan más cuidados. ¿Cómo organizarías los servicios?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Automatizar cuidados sin supervisión profesional', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -3, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Promover empleo flexible y servicios de apoyo a cuidadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Reducir prestaciones sin alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -8, -5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Atención domiciliaria, formación y adaptación de viviendas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 7, 14);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'La fabricación electrónica genera residuos y demanda minerales. ¿Cómo harías más sostenible la cadena?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'La fabricación electrónica genera residuos y demanda minerales. ¿Cómo harías más sostenible la cadena?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Restringir importaciones de golpe sin oferta alternativa', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -10, 3),
           (v_r3, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reparabilidad, reciclaje y compras con trazabilidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 9, 12),
           (v_r10, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Asegurar importaciones de minerales a bajo coste con controles iniciales limitados y auditorías por fases', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 8, 16),
           (v_r10, v_solucion, -10, -3),
           (v_r18, v_solucion, -5, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Diseñar productos duraderos y financiar recuperación de materiales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 5, 13);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'Una ciudad costera tiene escasez de vivienda y largas jornadas de desplazamiento. ¿Qué política elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'Una ciudad costera tiene escasez de vivienda y largas jornadas de desplazamiento. ¿Qué política elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Vivienda asequible cerca de estaciones y servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 7, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Aumentar autopistas urbanas sin atender transporte colectivo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -4, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Construir torres sin infraestructuras de barrio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 1, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Promover alquiler y rehabilitación de edificios vacíos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 6, 11);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'La agricultura intensiva contamina cursos de agua con nutrientes. ¿Qué medida aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'La agricultura intensiva contamina cursos de agua con nutrientes. ¿Qué medida aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Asistencia técnica y límites de fertilización según análisis de suelo', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 5, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Reducir controles para sostener exportaciones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -5, 6),
           (v_r18, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Restaurar riberas y apoyar tecnologías de precisión', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 6, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Prohibir todos los fertilizantes sin transición', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -7, 2);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'Las industrias de semiconductores requieren suministro eléctrico y agua fiables. ¿Qué condiciones pondrías a nuevas fábricas?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'Las industrias de semiconductores requieren suministro eléctrico y agua fiables. ¿Qué condiciones pondrías a nuevas fábricas?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Dar prioridad absoluta de agua a fábricas en periodos de escasez', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -7, 9),
           (v_r1, v_solucion, 3, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Exigir reutilización de agua y planes de suministro eléctrico limpio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 3, 11),
           (v_r1, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Rechazar toda ampliación aunque haya capacidad disponible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -5, 2),
           (v_r1, v_solucion, -4, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Repartir inversión entre eficiencia industrial y servicios comunitarios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 5, 9);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r17 AND enunciado = 'Los países de Asia Oriental comparten mares con presión pesquera. ¿Cómo gestionarías las capturas?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Asia Oriental 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r17, 'Los países de Asia Oriental comparten mares con presión pesquera. ¿Cómo gestionarías las capturas?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Cerrar puertos a capturas legales de países vecinos sin negociación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, -6, 5),
           (v_r18, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Mejorar acuicultura responsable y trazabilidad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 6, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Acuerdos científicos, vigilancia y apoyo a pescadores afectados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 9, 12),
           (v_r18, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Aumentar licencias sin considerar poblaciones de peces', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r17, v_solucion, 3, 8),
           (v_r18, v_solucion, -9, -3);


    -- ========== SUDESTE ASIÁTICO ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'La deforestación de turberas en el Sudeste Asiático aumenta riesgo de incendios y humo transfronterizo. ¿Cómo actuarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'La deforestación de turberas en el Sudeste Asiático aumenta riesgo de incendios y humo transfronterizo. ¿Cómo actuarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Mantener plantaciones existentes en turberas con niveles mínimos de agua y compensar a agricultores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -5, 13),
           (v_r17, v_solucion, -6, 2);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Prohibir plantaciones existentes sin financiar alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -5, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Rehumedecer turberas y apoyar producción sin nuevas conversiones', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 8, 17),
           (v_r17, v_solucion, 2, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Vigilar incendios y ofrecer incentivos a productores sostenibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 4, 14);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'El delta del Mekong sufre salinización y cambios de sedimentos. ¿Qué estrategia aplicarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'El delta del Mekong sufre salinización y cambios de sedimentos. ¿Qué estrategia aplicarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Aumentar bombeo subterráneo sin límites', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -9, 1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir defensas sin evaluar impactos en pesca y sedimentos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -6, 8);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Diversificar cultivos y coordinar caudales y sedimentos con países de la cuenca', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 9, 14),
           (v_r17, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restaurar manglares y mejorar almacenamiento de agua dulce', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 7, 14);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'Una ciudad del Sudeste Asiático pierde horas de trabajo por congestión. ¿Qué plan de movilidad elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'Una ciudad del Sudeste Asiático pierde horas de trabajo por congestión. ¿Qué plan de movilidad elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Prohibir vehículos de golpe sin alternativas de transporte', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -10, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ampliar autopistas para vehículos privados', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -4, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar autobuses, recorridos peatonales y conexiones de barrio', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 4, 10);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Transporte masivo integrado con tarifas asequibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 5, 16);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'La pesca y el turismo dependen de arrecifes de coral amenazados. ¿Qué medida adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'La pesca y el turismo dependen de arrecifes de coral amenazados. ¿Qué medida adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Restaurar hábitats y mejorar tratamiento de aguas costeras', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 3, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Limitar actividades dañinas y repartir ingresos con comunidades', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 9, 14);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar el número de visitantes sin controlar impacto', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -7, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Cerrar todos los accesos sin compensación a pescadores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -8, 5);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'La industria de confección busca empleo estable ante precios internacionales bajos. ¿Qué acuerdo aceptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'La industria de confección busca empleo estable ante precios internacionales bajos. ¿Qué acuerdo aceptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Rebajar controles laborales para captar pedidos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 5, 8),
           (v_r5, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Cerrar todas las fábricas sin plan de transición', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -9, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Contratos con salarios dignos, seguridad y mejoras de productividad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 5, 11),
           (v_r5, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir en capacitación y diversificar compradores', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 3, 13);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'El aumento de residuos plásticos afecta ríos y costas. ¿Qué sistema impulsarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'El aumento de residuos plásticos afecta ríos y costas. ¿Qué sistema impulsarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Quemar residuos a cielo abierto para reducir acumulación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -12, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Crear empleo formal en reciclaje y mejorar vertederos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 4, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Recogida, reutilización y responsabilidad de fabricantes', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 9, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Aceptar residuos importados sin capacidad suficiente de tratamiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -6, 7),
           (v_r5, v_solucion, 2, 5);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r18 AND enunciado = 'Las islas y zonas rurales necesitan electricidad fiable sin depender tanto de diésel. ¿Qué inversión elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Sudeste Asiático 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r18, 'Las islas y zonas rurales necesitan electricidad fiable sin depender tanto de diésel. ¿Qué inversión elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Reforzar conexiones existentes y eficiencia de servicios', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 2, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Instalar sistemas solares sin repuestos ni formación', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, -5, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Subvencionar generadores sin mejorar suministro de combustible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 1, 7);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Microrredes renovables con almacenamiento y mantenimiento local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r18, v_solucion, 9, 16);


    -- ========== OCEANÍA ==========

    -- Problema 1 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'Islas del Pacífico afrontan subida del nivel del mar e inundaciones costeras. ¿Qué respuesta financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 1';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'Islas del Pacífico afrontan subida del nivel del mar e inundaciones costeras. ¿Qué respuesta financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Adaptar infraestructuras y planificar reubicación voluntaria con derechos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 9, 17);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Construir defensas solo alrededor de instalaciones turísticas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 1, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Esperar a que cada familia financie sus propias medidas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -11, -3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restaurar protección costera natural y garantizar agua potable', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 3, 13);

    -- Problema 2 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'Los incendios de vegetación amenazan comunidades australianas. ¿Cómo reducirías riesgos?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 2';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'Los incendios de vegetación amenazan comunidades australianas. ¿Cómo reducirías riesgos?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Centrar recursos solo en reconstrucción posterior', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -4, 3);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Gestión adaptada de vegetación y protección comunitaria', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 7, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar construcción en zonas de alto riesgo sin requisitos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -10, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Mejorar alertas, evacuación y adaptación de viviendas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 5, 13);

    -- Problema 3 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'La Gran Barrera de Coral y otros arrecifes sufren estrés térmico y contaminación. ¿Cómo protegerías el turismo y ecosistema?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 3';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'La Gran Barrera de Coral y otros arrecifes sufren estrés térmico y contaminación. ¿Cómo protegerías el turismo y ecosistema?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Incrementar turismo para compensar pérdidas sin limitar impactos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -8, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Restaurar hábitats y diversificar empleo costero', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 4, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cerrar toda actividad turística sin transición', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -8, 5);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Reducir escorrentía agrícola y regular visitas en zonas sensibles', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 5, 15);

    -- Problema 4 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'Comunidades rurales e insulares dependen de servicios sanitarios lejanos. ¿Qué programa financiarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 4';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'Comunidades rurales e insulares dependen de servicios sanitarios lejanos. ¿Qué programa financiarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Depender de campañas esporádicas sin seguimiento', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 0, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Formar personal de comunidades y asegurar conectividad', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 4, 12);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Atención local, telemedicina y transporte sanitario planificado', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 6, 15);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Concentrar recursos solo en hospitales metropolitanos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -5, 5);

    -- Problema 5 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'La minería australiana exporta materias primas necesarias para baterías. ¿Qué modelo elegirías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 5';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'La minería australiana exporta materias primas necesarias para baterías. ¿Qué modelo elegirías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Exigir estándares ambientales, consulta y valor añadido local', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 5, 12),
           (v_r17, v_solucion, 2, 6);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Ampliar extracción en zonas autorizadas y destinar parte de los ingresos a restauración hídrica', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -4, 16),
           (v_r17, v_solucion, 5, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Cerrar nuevas concesiones sin evaluar empleo ni alternativas', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -5, 2),
           (v_r17, v_solucion, -5, -1);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Invertir en reciclaje y diversificación de actividad minera', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 5, 14);

    -- Problema 6 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'Una isla importa gran parte de su combustible y sufre costes de electricidad elevados. ¿Qué sistema adoptarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 6';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'Una isla importa gran parte de su combustible y sufre costes de electricidad elevados. ¿Qué sistema adoptarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Subvencionar combustible importado sin diversificar', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 3, 7),
           (v_r15, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Solar y almacenamiento con mantenimiento local y tarifa social', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 6, 16);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Mejorar eficiencia en viviendas y servicios esenciales', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 2, 11);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Instalar tecnología sin plan de repuestos ni personal', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -4, 6);

    -- Problema 7 de 7
    IF EXISTS (SELECT 1 FROM PROBLEMAS WHERE idRegion = v_r19 AND enunciado = 'La pesca del Pacífico es fuente de alimento e ingresos para islas pequeñas. ¿Qué acuerdo aprobarías?') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Problema ya existente: Oceanía 7';
    END IF;
    INSERT INTO PROBLEMAS (idRegion, enunciado)
    VALUES (v_r19, 'La pesca del Pacífico es fuente de alimento e ingresos para islas pequeñas. ¿Qué acuerdo aprobarías?');
    SET v_problema = LAST_INSERT_ID();

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('A', 'Límites de captura y reparto justo de ingresos entre países', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 9, 13),
           (v_r17, v_solucion, 1, 4);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('B', 'Fortalecer pesca local, vigilancia y procesamiento sostenible', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, 5, 13);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('C', 'Aumentar licencias durante dos temporadas y destinar los ingresos a vigilancia pesquera', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -6, 13),
           (v_r17, v_solucion, 4, 9);

    INSERT INTO SOLUCIONES (opcion, texto, idProblema)
    VALUES ('D', 'Restringir todo acceso comercial sin compensar pérdida de ingresos', v_problema);
    SET v_solucion = LAST_INSERT_ID();
    INSERT INTO SOLUCIONES_CONSECUENCIAS (idRegion, idSolucion, puntos_min, puntos_max)
    VALUES (v_r19, v_solucion, -5, 2),
           (v_r17, v_solucion, -5, -1);

    COMMIT;
END$$
DELIMITER ;

CALL cargar_banco_impacto_global_133();
DROP PROCEDURE cargar_banco_impacto_global_133;

-- Fin del banco.
