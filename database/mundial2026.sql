-- ============================================================================
-- GOLERO - COPA MUNDIAL FIFA 2026 DATABASE
-- Schema completo: 20 tablas, 4 triggers, 1 procedimiento, 1 funcion
-- Columnas disenadas para coincidir con los modelos PHP (MVC)
-- Motor: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================================

DROP DATABASE IF EXISTS mundial2026_golero;
CREATE DATABASE mundial2026_golero
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mundial2026_golero;

-- ============================================================================
-- 1. roles
-- ============================================================================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. usuarios
-- ============================================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) DEFAULT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    foto VARCHAR(500) DEFAULT NULL,
    estado VARCHAR(20) DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. paises (48 selecciones participantes)
-- ============================================================================
CREATE TABLE paises (
    id_pais INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    codigo_fifa VARCHAR(5) NOT NULL UNIQUE,
    confederacion VARCHAR(50) NOT NULL,
    bandera_url VARCHAR(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. confederaciones (auxiliar)
-- ============================================================================
CREATE TABLE confederaciones (
    id_confederacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    codigo VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. sedes (ciudades sede del mundial)
-- ============================================================================
CREATE TABLE sedes (
    id_sede INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    pais_nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. estadios (16 recintos)
-- ============================================================================
CREATE TABLE estadios (
    id_estadio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    id_sede INT NOT NULL,
    capacidad INT NOT NULL,
    imagen VARCHAR(500) DEFAULT NULL,
    FOREIGN KEY (id_sede) REFERENCES sedes(id_sede) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. entrenadores (CT de cada seleccion)
-- ============================================================================
CREATE TABLE entrenadores (
    id_entrenador INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) DEFAULT NULL,
    nacionalidad VARCHAR(100) NOT NULL,
    foto VARCHAR(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. grupos (A - L)
-- ============================================================================
CREATE TABLE grupos (
    id_grupo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. equipos (48 selecciones)
-- ============================================================================
CREATE TABLE equipos (
    id_equipo INT AUTO_INCREMENT PRIMARY KEY,
    id_pais INT NOT NULL UNIQUE,
    id_entrenador INT NOT NULL,
    id_grupo INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    abreviatura VARCHAR(5) DEFAULT NULL,
    ranking_fifa INT DEFAULT NULL,
    logo VARCHAR(500) DEFAULT NULL,
    FOREIGN KEY (id_pais) REFERENCES paises(id_pais) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_entrenador) REFERENCES entrenadores(id_entrenador) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. jugadores
-- ============================================================================
CREATE TABLE jugadores (
    id_jugador INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL,
    id_pais INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) DEFAULT NULL,
    dorsal INT NOT NULL,
    posicion VARCHAR(30) NOT NULL,
    fecha_nacimiento DATE DEFAULT NULL,
    foto VARCHAR(500) DEFAULT NULL,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_pais) REFERENCES paises(id_pais) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. arbitros
-- ============================================================================
CREATE TABLE arbitros (
    id_arbitro INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) DEFAULT NULL,
    nacionalidad VARCHAR(100) NOT NULL,
    foto VARCHAR(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. fase_eliminatoria
-- ============================================================================
CREATE TABLE fase_eliminatoria (
    id_fase INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    orden_fase INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 13. partidos (104 partidos del mundial)
-- ============================================================================
CREATE TABLE partidos (
    id_partido INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo_local INT NOT NULL,
    id_equipo_visitante INT NOT NULL,
    id_estadio INT NOT NULL,
    id_grupo INT DEFAULT NULL,
    id_fase INT DEFAULT NULL,
    id_arbitro INT DEFAULT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    marcador_local INT DEFAULT 0,
    marcador_visitante INT DEFAULT 0,
    estado VARCHAR(30) NOT NULL DEFAULT 'programado',
    FOREIGN KEY (id_equipo_local) REFERENCES equipos(id_equipo) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_equipo_visitante) REFERENCES equipos(id_equipo) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_estadio) REFERENCES estadios(id_estadio) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (id_fase) REFERENCES fase_eliminatoria(id_fase) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (id_arbitro) REFERENCES arbitros(id_arbitro) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 14. goles
-- ============================================================================
CREATE TABLE goles (
    id_gol INT AUTO_INCREMENT PRIMARY KEY,
    id_partido INT NOT NULL,
    id_jugador INT NOT NULL,
    id_equipo INT NOT NULL,
    minuto INT NOT NULL,
    tipo_gol VARCHAR(50) DEFAULT 'normal',
    FOREIGN KEY (id_partido) REFERENCES partidos(id_partido) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id_jugador) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 15. tarjetas
-- ============================================================================
CREATE TABLE tarjetas (
    id_tarjeta INT AUTO_INCREMENT PRIMARY KEY,
    id_partido INT NOT NULL,
    id_jugador INT NOT NULL,
    id_equipo INT NOT NULL,
    tipo VARCHAR(10) NOT NULL,
    minuto INT NOT NULL,
    FOREIGN KEY (id_partido) REFERENCES partidos(id_partido) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id_jugador) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 16. estadisticas_jugador
-- ============================================================================
CREATE TABLE estadisticas_jugador (
    id_estadistica INT AUTO_INCREMENT PRIMARY KEY,
    id_jugador INT NOT NULL UNIQUE,
    id_equipo INT NOT NULL,
    goles INT DEFAULT 0,
    asistencias INT DEFAULT 0,
    partidos_jugados INT DEFAULT 0,
    tarjetas_amarillas INT DEFAULT 0,
    tarjetas_rojas INT DEFAULT 0,
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id_jugador) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 17. estadisticas_equipo
-- ============================================================================
CREATE TABLE estadisticas_equipo (
    id_estadistica INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL UNIQUE,
    partidos_jugados INT DEFAULT 0,
    ganados INT DEFAULT 0,
    empatados INT DEFAULT 0,
    perdidos INT DEFAULT 0,
    goles_favor INT DEFAULT 0,
    goles_contra INT DEFAULT 0,
    puntos INT DEFAULT 0,
    diferencia_goles INT GENERATED ALWAYS AS (goles_favor - goles_contra) STORED,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 18. noticias
-- ============================================================================
CREATE TABLE noticias (
    id_noticia INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(500) DEFAULT NULL,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_usuario INT DEFAULT NULL,
    estado VARCHAR(20) DEFAULT 'publicada',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 19. multimedia
-- ============================================================================
CREATE TABLE multimedia (
    id_multimedia INT AUTO_INCREMENT PRIMARY KEY,
    id_partido INT DEFAULT NULL,
    id_noticia INT DEFAULT NULL,
    tipo VARCHAR(50) NOT NULL,
    url VARCHAR(500) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_partido) REFERENCES partidos(id_partido) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (id_noticia) REFERENCES noticias(id_noticia) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 20. comentarios
-- ============================================================================
CREATE TABLE comentarios (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    id_noticia INT NOT NULL,
    id_usuario INT NOT NULL,
    comentario TEXT NOT NULL,
    estado VARCHAR(20) DEFAULT 'aprobado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_noticia) REFERENCES noticias(id_noticia) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 21. patrocinadores
-- ============================================================================
CREATE TABLE patrocinadores (
    id_patrocinador INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    logo VARCHAR(500) DEFAULT NULL,
    tipo_patrocinio VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- TRIGGERS
-- ============================================================================

DELIMITER //

-- BEFORE INSERT: autocompletar id_equipo del goleador si no se proporciona
CREATE TRIGGER trg_before_gol_insert
BEFORE INSERT ON goles
FOR EACH ROW
BEGIN
    DECLARE v_equipo INT;
    IF NEW.id_equipo IS NULL OR NEW.id_equipo = 0 THEN
        SELECT j.id_equipo INTO v_equipo
        FROM jugadores j WHERE j.id_jugador = NEW.id_jugador;
        SET NEW.id_equipo = v_equipo;
    END IF;
END //

-- AFTER INSERT on goles: actualizar marcador del partido y estadisticas del jugador
CREATE TRIGGER trg_after_gol_insert
AFTER INSERT ON goles
FOR EACH ROW
BEGIN
    DECLARE v_equipo_local INT;
    DECLARE v_equipo_visitante INT;

    SELECT id_equipo_local, id_equipo_visitante
    INTO v_equipo_local, v_equipo_visitante
    FROM partidos WHERE id_partido = NEW.id_partido;

    IF NEW.id_equipo = v_equipo_local THEN
        UPDATE partidos
        SET marcador_local = marcador_local + 1
        WHERE id_partido = NEW.id_partido;
    ELSEIF NEW.id_equipo = v_equipo_visitante THEN
        UPDATE partidos
        SET marcador_visitante = marcador_visitante + 1
        WHERE id_partido = NEW.id_partido;
    END IF;

    UPDATE estadisticas_jugador
    SET goles = goles + 1
    WHERE id_jugador = NEW.id_jugador;
END //

-- AFTER INSERT on tarjetas: actualizar amarillas/rojas del jugador
CREATE TRIGGER trg_after_tarjeta_insert
AFTER INSERT ON tarjetas
FOR EACH ROW
BEGIN
    IF NEW.tipo = 'amarilla' THEN
        UPDATE estadisticas_jugador
        SET tarjetas_amarillas = tarjetas_amarillas + 1
        WHERE id_jugador = NEW.id_jugador;
    ELSEIF NEW.tipo = 'roja' THEN
        UPDATE estadisticas_jugador
        SET tarjetas_rojas = tarjetas_rojas + 1
        WHERE id_jugador = NEW.id_jugador;
    END IF;
END //

-- AFTER UPDATE on partidos: al finalizar, actualizar estadisticas de ambos equipos
CREATE TRIGGER trg_after_partido_finalizado
AFTER UPDATE ON partidos
FOR EACH ROW
BEGIN
    IF NEW.estado = 'finalizado' AND OLD.estado != 'finalizado' THEN
        UPDATE estadisticas_equipo
        SET partidos_jugados = partidos_jugados + 1,
            goles_favor = goles_favor + NEW.marcador_local,
            goles_contra = goles_contra + NEW.marcador_visitante,
            ganados = ganados + IF(NEW.marcador_local > NEW.marcador_visitante, 1, 0),
            empatados = empatados + IF(NEW.marcador_local = NEW.marcador_visitante, 1, 0),
            perdidos = perdidos + IF(NEW.marcador_local < NEW.marcador_visitante, 1, 0),
            puntos = puntos + CASE
                WHEN NEW.marcador_local > NEW.marcador_visitante THEN 3
                WHEN NEW.marcador_local = NEW.marcador_visitante THEN 1
                ELSE 0
            END
        WHERE id_equipo = NEW.id_equipo_local;

        UPDATE estadisticas_equipo
        SET partidos_jugados = partidos_jugados + 1,
            goles_favor = goles_favor + NEW.marcador_visitante,
            goles_contra = goles_contra + NEW.marcador_local,
            ganados = ganados + IF(NEW.marcador_visitante > NEW.marcador_local, 1, 0),
            empatados = empatados + IF(NEW.marcador_visitante = NEW.marcador_local, 1, 0),
            perdidos = perdidos + IF(NEW.marcador_visitante < NEW.marcador_local, 1, 0),
            puntos = puntos + CASE
                WHEN NEW.marcador_visitante > NEW.marcador_local THEN 3
                WHEN NEW.marcador_visitante = NEW.marcador_local THEN 1
                ELSE 0
            END
        WHERE id_equipo = NEW.id_equipo_visitante;
    END IF;
END //

DELIMITER ;


-- Procedimientos y funciones omitidos por compatibilidad con MariaDB 12.3
-- La lógica se maneja en los modelos PHP
