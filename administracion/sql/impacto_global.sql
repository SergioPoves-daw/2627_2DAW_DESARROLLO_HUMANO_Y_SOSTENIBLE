CREATE DATABASE IF NOT EXISTS impacto_global
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE impacto_global;

CREATE TABLE USUARIOS (
    idUsuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    es_admin BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB;

CREATE TABLE REGIONES (
    idRegion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    bienestar_inicial DECIMAL(5,2) NOT NULL,
    contexto TEXT NOT NULL,
    imagen VARCHAR(255),
    CHECK (bienestar_inicial BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE PARTIDAS (
    idPartida INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modo_inicio VARCHAR(30) NOT NULL,
    idUsuario INT UNSIGNED NOT NULL,
    UNIQUE (idUsuario, idPartida),
    FOREIGN KEY (idUsuario) REFERENCES USUARIOS (idUsuario)
) ENGINE=InnoDB;

CREATE TABLE PROBLEMAS (
    idProblema INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idRegion INT UNSIGNED NOT NULL,
    enunciado TEXT NOT NULL,
    FOREIGN KEY (idRegion) REFERENCES REGIONES (idRegion)
) ENGINE=InnoDB;

CREATE TABLE SOLUCIONES (
    idSolucion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    opcion CHAR(1) NOT NULL,
    texto TEXT NOT NULL,
    idProblema INT UNSIGNED NOT NULL,
    UNIQUE (idProblema, opcion),
    UNIQUE (idProblema, idSolucion),
    FOREIGN KEY (idProblema) REFERENCES PROBLEMAS (idProblema) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE FRONTERAS (
    idRegion1 INT UNSIGNED NOT NULL,
    idRegion2 INT UNSIGNED NOT NULL,
    PRIMARY KEY (idRegion1, idRegion2),
    FOREIGN KEY (idRegion1) REFERENCES REGIONES (idRegion),
    FOREIGN KEY (idRegion2) REFERENCES REGIONES (idRegion),
    CHECK (idRegion1 <> idRegion2)
) ENGINE=InnoDB;

CREATE TABLE REGIONES_PARTIDA (
    idPartida INT UNSIGNED NOT NULL,
    idRegion INT UNSIGNED NOT NULL,
    bienestar_inicial DECIMAL(5,2) NOT NULL,
    bienestar_actual DECIMAL(5,2) NOT NULL,
    estado VARCHAR(30) NOT NULL,
    PRIMARY KEY (idPartida, idRegion),
    FOREIGN KEY (idPartida) REFERENCES PARTIDAS (idPartida),
    FOREIGN KEY (idRegion) REFERENCES REGIONES (idRegion),
    CHECK (bienestar_inicial BETWEEN 0 AND 100),
    CHECK (bienestar_actual BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE SOLUCIONES_CONSECUENCIAS (
    idRegion INT UNSIGNED NOT NULL,
    idSolucion INT UNSIGNED NOT NULL,
    puntos_min SMALLINT NOT NULL,
    puntos_max SMALLINT NOT NULL,
    PRIMARY KEY (idRegion, idSolucion),
    FOREIGN KEY (idRegion) REFERENCES REGIONES (idRegion),
    FOREIGN KEY (idSolucion) REFERENCES SOLUCIONES (idSolucion) ON DELETE CASCADE ON UPDATE CASCADE,
    CHECK (puntos_min <= puntos_max)
) ENGINE=InnoDB;

CREATE TABLE PROBLEMAS_SORTEADOS (
    idPartida INT UNSIGNED NOT NULL,
    idProblema INT UNSIGNED NOT NULL,
    PRIMARY KEY (idPartida, idProblema),
    FOREIGN KEY (idPartida) REFERENCES PARTIDAS (idPartida),
    FOREIGN KEY (idProblema) REFERENCES PROBLEMAS (idProblema)
) ENGINE=InnoDB;

CREATE TABLE DECISIONES (
    idPartida INT UNSIGNED NOT NULL,
    idProblema INT UNSIGNED NOT NULL,
    idSolucion INT UNSIGNED NOT NULL,
    PRIMARY KEY (idPartida, idProblema),
    FOREIGN KEY (idPartida) REFERENCES PARTIDAS (idPartida),
    FOREIGN KEY (idProblema) REFERENCES PROBLEMAS (idProblema),
    FOREIGN KEY (idProblema, idSolucion)
        REFERENCES SOLUCIONES (idProblema, idSolucion)
) ENGINE=InnoDB;

CREATE TABLE RESULTADO (
    idPartida INT UNSIGNED NOT NULL,
    idRegion INT UNSIGNED NOT NULL,
    idSolucion INT UNSIGNED NOT NULL,
    PRIMARY KEY (idPartida, idRegion, idSolucion),
    FOREIGN KEY (idPartida) REFERENCES PARTIDAS (idPartida),
    FOREIGN KEY (idRegion) REFERENCES REGIONES (idRegion),
    FOREIGN KEY (idSolucion) REFERENCES SOLUCIONES (idSolucion)
) ENGINE=InnoDB;

CREATE TABLE RANKING (
    idUsuario INT UNSIGNED PRIMARY KEY,
    idPartida INT UNSIGNED NOT NULL UNIQUE,
    bienestar_global DECIMAL(5,2) NOT NULL,
    duracion_seg INT UNSIGNED NOT NULL,
    fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES USUARIOS (idUsuario),
    FOREIGN KEY (idUsuario, idPartida)
        REFERENCES PARTIDAS (idUsuario, idPartida),
    CHECK (bienestar_global BETWEEN 0 AND 100)
) ENGINE=InnoDB;
