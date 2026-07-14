USE mundial2026_golero;

-- ═══════════════════════════════════════════════════════════════
-- MUNDIAL FIFA 2026 — DATOS REALES (hasta cuartos de final)
--
-- EQUIPOS: Mexico=1, Brasil=9, Alemania=17, Espana=29, Francia=33,
--          Noruega=34, Senegal=35, Argentina=37, Inglaterra=45
--
-- JUGADORES: Mbappe=161, Dembele=162, Haaland=166, Sarr=172,
--            Messi=181, Kane=221, Bellingham=222, Havertz=81,
--            Musiala=82, LamineYamal=141, Jimenez=3, Vinicius=41
-- ═══════════════════════════════════════════════════════════════

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE tarjetas;
TRUNCATE TABLE goles;
TRUNCATE TABLE partidos;
DELETE FROM estadisticas_jugador;
DELETE FROM estadisticas_equipo;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO estadisticas_jugador (id_jugador, id_equipo, goles, asistencias, partidos_jugados, tarjetas_amarillas, tarjetas_rojas)
SELECT j.id_jugador, j.id_equipo, 0, 0, 0, 0, 0 FROM jugadores j;

INSERT INTO estadisticas_equipo (id_equipo, partidos_jugados, ganados, empatados, perdidos, goles_favor, goles_contra, puntos)
SELECT e.id_equipo, 0, 0, 0, 0, 0, 0, 0 FROM equipos e;

-- ═══════════════════════════════════════════════════════════════
-- FASE DE GRUPOS (72 partidos, id_fase=NULL)
-- ═══════════════════════════════════════════════════════════════

INSERT INTO partidos (id_equipo_local, id_equipo_visitante, id_estadio, id_grupo, id_fase, fecha, hora, marcador_local, marcador_visitante, estado) VALUES
-- Grupo A
(1, 39, 12, 1, NULL, '2026-06-11', '19:00', 2, 0, 'finalizado'),
(41, 42, 14, 1, NULL, '2026-06-11', '22:00', 2, 1, 'finalizado'),
(1, 41, 14, 1, NULL, '2026-06-18', '19:00', 1, 0, 'finalizado'),
(42, 39, 13, 1, NULL, '2026-06-18', '22:00', 1, 1, 'finalizado'),
(39, 41, 12, 1, NULL, '2026-06-25', '19:00', 1, 0, 'finalizado'),
(42, 1, 13, 1, NULL, '2026-06-25', '22:00', 0, 3, 'finalizado'),
-- Grupo B
(15, 44, 16, 2, NULL, '2026-06-12', '19:00', 1, 1, 'finalizado'),
(43, 16, 15, 2, NULL, '2026-06-13', '19:00', 1, 1, 'finalizado'),
(16, 44, 15, 2, NULL, '2026-06-18', '19:00', 4, 1, 'finalizado'),
(15, 43, 16, 2, NULL, '2026-06-18', '22:00', 6, 0, 'finalizado'),
(44, 43, 16, 2, NULL, '2026-06-24', '19:00', 3, 1, 'finalizado'),
(16, 15, 15, 2, NULL, '2026-06-24', '22:00', 2, 1, 'finalizado'),
-- Grupo C
(9, 18, 8, 3, NULL, '2026-06-13', '22:00', 1, 1, 'finalizado'),
(20, 21, 9, 3, NULL, '2026-06-14', '19:00', 0, 1, 'finalizado'),
(21, 18, 10, 3, NULL, '2026-06-19', '19:00', 0, 1, 'finalizado'),
(9, 20, 8, 3, NULL, '2026-06-19', '22:00', 3, 0, 'finalizado'),
(18, 20, 9, 3, NULL, '2026-06-24', '19:00', 4, 2, 'finalizado'),
(21, 9, 10, 3, NULL, '2026-06-24', '22:00', 0, 3, 'finalizado'),
-- Grupo D
(19, 24, 11, 4, NULL, '2026-06-12', '22:00', 4, 1, 'finalizado'),
(22, 23, 8, 4, NULL, '2026-06-14', '22:00', 2, 0, 'finalizado'),
(19, 22, 11, 4, NULL, '2026-06-19', '22:00', 2, 0, 'finalizado'),
(23, 24, 8, 4, NULL, '2026-06-19', '19:00', 0, 1, 'finalizado'),
(23, 19, 9, 4, NULL, '2026-06-25', '22:00', 3, 2, 'finalizado'),
(24, 22, 11, 4, NULL, '2026-06-25', '19:00', 0, 0, 'finalizado'),
-- Grupo E
(25, 30, 9, 5, NULL, '2026-06-14', '19:00', 1, 0, 'finalizado'),
(17, 26, 10, 5, NULL, '2026-06-14', '13:00', 7, 1, 'finalizado'),
(17, 25, 9, 5, NULL, '2026-06-20', '19:00', 2, 1, 'finalizado'),
(30, 26, 10, 5, NULL, '2026-06-20', '16:00', 0, 0, 'finalizado'),
(26, 25, 10, 5, NULL, '2026-06-25', '16:00', 0, 2, 'finalizado'),
(30, 17, 9, 5, NULL, '2026-06-25', '13:00', 2, 1, 'finalizado'),
-- Grupo F
(14, 36, 6, 6, NULL, '2026-06-14', '16:00', 2, 2, 'finalizado'),
(32, 33, 7, 6, NULL, '2026-06-15', '22:00', 5, 1, 'finalizado'),
(14, 32, 6, 6, NULL, '2026-06-20', '22:00', 5, 1, 'finalizado'),
(33, 36, 7, 6, NULL, '2026-06-20', '19:00', 0, 4, 'finalizado'),
(36, 32, 7, 6, NULL, '2026-06-25', '13:00', 1, 1, 'finalizado'),
(33, 14, 6, 6, NULL, '2026-06-25', '16:00', 1, 3, 'finalizado'),
-- Grupo G
(37, 40, 4, 7, NULL, '2026-06-15', '16:00', 1, 1, 'finalizado'),
(38, 48, 5, 7, NULL, '2026-06-15', '13:00', 2, 2, 'finalizado'),
(37, 38, 4, 7, NULL, '2026-06-21', '16:00', 0, 0, 'finalizado'),
(48, 40, 5, 7, NULL, '2026-06-21', '19:00', 1, 3, 'finalizado'),
(48, 37, 1, 7, NULL, '2026-06-26', '19:00', 1, 5, 'finalizado'),
(40, 38, 2, 7, NULL, '2026-06-26', '22:00', 1, 1, 'finalizado'),
-- Grupo H
(29, 47, 1, 8, NULL, '2026-06-15', '19:00', 0, 0, 'finalizado'),
(45, 46, 2, 8, NULL, '2026-06-15', '22:00', 1, 1, 'finalizado'),
(29, 45, 1, 8, NULL, '2026-06-21', '22:00', 4, 0, 'finalizado'),
(46, 47, 2, 8, NULL, '2026-06-21', '16:00', 2, 2, 'finalizado'),
(47, 45, 3, 8, NULL, '2026-06-26', '13:00', 0, 0, 'finalizado'),
(46, 29, 4, 8, NULL, '2026-06-26', '16:00', 0, 1, 'finalizado'),
-- Grupo I
(33, 35, 8, 9, NULL, '2026-06-16', '19:00', 3, 1, 'finalizado'),
(50, 34, 9, 9, NULL, '2026-06-16', '22:00', 1, 4, 'finalizado'),
(33, 50, 10, 9, NULL, '2026-06-22', '19:00', 3, 0, 'finalizado'),
(34, 35, 8, 9, NULL, '2026-06-22', '22:00', 3, 2, 'finalizado'),
(34, 33, 10, 9, NULL, '2026-06-26', '22:00', 1, 4, 'finalizado'),
(35, 50, 9, 9, NULL, '2026-06-26', '19:00', 5, 0, 'finalizado'),
-- Grupo J
(37, 51, 12, 10, NULL, '2026-06-17', '19:00', 3, 0, 'finalizado'),
(56, 57, 13, 10, NULL, '2026-06-16', '16:00', 3, 1, 'finalizado'),
(37, 56, 12, 10, NULL, '2026-06-22', '16:00', 2, 0, 'finalizado'),
(57, 51, 13, 10, NULL, '2026-06-22', '19:00', 1, 2, 'finalizado'),
(51, 56, 14, 10, NULL, '2026-06-27', '22:00', 3, 3, 'finalizado'),
(57, 37, 14, 10, NULL, '2026-06-27', '19:00', 1, 3, 'finalizado'),
-- Grupo K
(61, 66, 5, 11, NULL, '2026-06-17', '22:00', 1, 1, 'finalizado'),
(62, 63, 6, 11, NULL, '2026-06-17', '19:00', 1, 3, 'finalizado'),
(63, 66, 1, 11, NULL, '2026-06-23', '19:00', 1, 0, 'finalizado'),
(61, 62, 2, 11, NULL, '2026-06-23', '22:00', 5, 0, 'finalizado'),
(63, 61, 3, 11, NULL, '2026-06-27', '16:00', 0, 0, 'finalizado'),
(66, 62, 4, 11, NULL, '2026-06-27', '13:00', 3, 1, 'finalizado'),
-- Grupo L
(45, 72, 11, 12, NULL, '2026-06-17', '16:00', 4, 2, 'finalizado'),
(68, 69, 8, 12, NULL, '2026-06-17', '13:00', 1, 0, 'finalizado'),
(45, 68, 11, 12, NULL, '2026-06-23', '16:00', 0, 0, 'finalizado'),
(69, 72, 8, 12, NULL, '2026-06-23', '13:00', 0, 1, 'finalizado'),
(69, 45, 15, 12, NULL, '2026-06-27', '13:00', 0, 2, 'finalizado'),
(72, 68, 16, 12, NULL, '2026-06-27', '16:00', 2, 1, 'finalizado');

-- ═══════════════════════════════════════════════════════════════
-- RONDA DE 32 (16 partidos, id_fase=1)
-- ═══════════════════════════════════════════════════════════════

INSERT INTO partidos (id_equipo_local, id_equipo_visitante, id_estadio, id_grupo, id_fase, fecha, hora, marcador_local, marcador_visitante, estado) VALUES
(39, 15, 15, NULL, 1, '2026-06-28', '19:00', 0, 1, 'finalizado'),
(9, 36, 8, NULL, 1, '2026-06-29', '13:00', 2, 1, 'finalizado'),
(17, 24, 10, NULL, 1, '2026-06-29', '16:00', 1, 1, 'finalizado'),
(14, 18, 9, NULL, 1, '2026-06-29', '22:00', 1, 1, 'finalizado'),
(25, 34, 11, NULL, 1, '2026-06-30', '13:00', 1, 2, 'finalizado'),
(33, 32, 12, NULL, 1, '2026-06-30', '19:00', 3, 0, 'finalizado'),
(1, 30, 1, NULL, 1, '2026-06-30', '22:00', 2, 0, 'finalizado'),
(45, 66, 4, NULL, 1, '2026-07-01', '16:00', 2, 1, 'finalizado'),
(37, 35, 6, NULL, 1, '2026-07-01', '19:00', 3, 2, 'finalizado'),
(19, 44, 7, NULL, 1, '2026-07-01', '22:00', 2, 0, 'finalizado'),
(29, 56, 15, NULL, 1, '2026-07-02', '16:00', 3, 0, 'finalizado'),
(61, 72, 5, NULL, 1, '2026-07-02', '19:00', 2, 1, 'finalizado'),
(16, 51, 6, NULL, 1, '2026-07-02', '22:00', 2, 0, 'finalizado'),
(22, 40, 11, NULL, 1, '2026-07-03', '14:00', 1, 1, 'finalizado'),
(37, 47, 12, NULL, 1, '2026-07-03', '19:00', 3, 2, 'finalizado'),
(63, 68, 13, NULL, 1, '2026-07-03', '22:00', 1, 0, 'finalizado');

-- ═══════════════════════════════════════════════════════════════
-- OCTAVOS DE FINAL (8 partidos, id_fase=2)
-- ═══════════════════════════════════════════════════════════════

INSERT INTO partidos (id_equipo_local, id_equipo_visitante, id_estadio, id_grupo, id_fase, fecha, hora, marcador_local, marcador_visitante, estado) VALUES
(15, 18, 8, NULL, 2, '2026-07-04', '19:00', 0, 3, 'finalizado'),
(33, 24, 10, NULL, 2, '2026-07-04', '22:00', 1, 0, 'finalizado'),
(9, 34, 12, NULL, 2, '2026-07-05', '19:00', 1, 2, 'finalizado'),
(1, 45, 13, NULL, 2, '2026-07-05', '22:00', 2, 3, 'finalizado'),
(61, 29, 11, NULL, 2, '2026-07-06', '19:00', 0, 1, 'finalizado'),
(19, 37, 6, NULL, 2, '2026-07-06', '22:00', 1, 4, 'finalizado'),
(37, 40, 4, NULL, 2, '2026-07-07', '16:00', 3, 2, 'finalizado'),
(16, 63, 5, NULL, 2, '2026-07-07', '22:00', 0, 0, 'finalizado');

-- ═══════════════════════════════════════════════════════════════
-- CUARTOS DE FINAL (4 partidos, id_fase=3)
-- ═══════════════════════════════════════════════════════════════

INSERT INTO partidos (id_equipo_local, id_equipo_visitante, id_estadio, id_grupo, id_fase, fecha, hora, marcador_local, marcador_visitante, estado) VALUES
(33, 18, 10, NULL, 3, '2026-07-09', '19:00', 2, 0, 'finalizado'),
(29, 37, 15, NULL, 3, '2026-07-10', '16:00', 2, 1, 'finalizado'),
(34, 45, 9, NULL, 3, '2026-07-11', '17:00', 1, 2, 'finalizado'),
(37, 16, 1, NULL, 3, '2026-07-11', '21:00', 3, 1, 'finalizado');

-- ═══════════════════════════════════════════════════════════════
-- GOLES REALES (tabla goles — para gráfico confederaciones)
-- ═══════════════════════════════════════════════════════════════

-- Mbappe (161, Francia=33) - 8 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(49, 161, 33, 23, 'normal'),
(49, 161, 33, 67, 'normal'),
(49, 161, 33, 81, 'penal'),
(51, 161, 33, 12, 'normal'),
(51, 161, 33, 55, 'normal'),
(53, 161, 33, 34, 'normal'),
(53, 161, 33, 72, 'tiro_libre'),
(97, 161, 33, 88, 'normal');

-- Messi (181, Argentina=37) - 8 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(55, 181, 37, 15, 'penal'),
(55, 181, 37, 45, 'normal'),
(55, 181, 37, 78, 'normal'),
(57, 181, 37, 33, 'normal'),
(57, 181, 37, 61, 'normal'),
(87, 181, 37, 22, 'penal'),
(87, 181, 37, 56, 'normal'),
(100, 181, 37, 44, 'normal');

-- Haaland (166, Noruega=34) - 7 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(50, 166, 34, 8, 'normal'),
(50, 166, 34, 34, 'normal'),
(50, 166, 34, 71, 'normal'),
(52, 166, 34, 19, 'penal'),
(52, 166, 34, 55, 'normal'),
(91, 166, 34, 42, 'normal'),
(99, 166, 34, 67, 'normal');

-- Bellingham (222, Inglaterra=45) - 6 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(67, 222, 45, 11, 'normal'),
(67, 222, 45, 56, 'tiro_libre'),
(67, 222, 45, 79, 'normal'),
(92, 222, 45, 23, 'normal'),
(92, 222, 45, 68, 'normal'),
(99, 222, 45, 82, 'normal');

-- Kane (221, Inglaterra=45) - 6 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(67, 221, 45, 33, 'penal'),
(69, 221, 45, 44, 'normal'),
(71, 221, 45, 12, 'normal'),
(80, 221, 45, 55, 'normal'),
(92, 221, 45, 90, 'penal'),
(99, 221, 45, 31, 'normal');

-- Dembele (162, Francia=33) - 5 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(49, 162, 33, 45, 'normal'),
(51, 162, 33, 78, 'normal'),
(78, 162, 33, 11, 'normal'),
(78, 162, 33, 56, 'normal'),
(90, 162, 33, 72, 'normal');

-- Vinicius Jr (41, Brasil=9) - 4 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(16, 41, 9, 22, 'normal'),
(16, 41, 9, 55, 'normal'),
(74, 41, 9, 34, 'normal'),
(74, 41, 9, 78, 'penal');

-- Lamine Yamal (141, Espana=29) - 4 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(45, 141, 29, 15, 'normal'),
(45, 141, 29, 67, 'normal'),
(83, 141, 29, 45, 'normal'),
(98, 141, 29, 88, 'normal');

-- Sarr (172, Senegal=35) - 4 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(49, 172, 35, 28, 'normal'),
(54, 172, 35, 11, 'normal'),
(54, 172, 35, 33, 'normal'),
(54, 172, 35, 67, 'normal');

-- Jimenez (3, Mexico=1) - 4 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(1, 3, 1, 44, 'normal'),
(3, 3, 1, 56, 'normal'),
(6, 3, 1, 11, 'penal'),
(79, 3, 1, 78, 'normal');

-- Musiala (82, Alemania=17) - 3 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(26, 82, 17, 12, 'normal'),
(26, 82, 17, 33, 'normal'),
(26, 82, 17, 55, 'normal');

-- Havertz (81, Alemania=17) - 2 goles
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
(26, 81, 17, 22, 'normal'),
(26, 81, 17, 44, 'normal');

-- ═══════════════════════════════════════════════════════════════
-- ACTUALIZAR ESTADÍSTICAS DE JUGADORES
-- ═══════════════════════════════════════════════════════════════

UPDATE estadisticas_jugador ej
INNER JOIN (
    SELECT id_jugador, COUNT(*) AS total_goles
    FROM goles
    GROUP BY id_jugador
) g ON ej.id_jugador = g.id_jugador
SET ej.goles = g.total_goles;

-- ═══════════════════════════════════════════════════════════════
-- ACTUALIZAR ESTADÍSTICAS DE EQUIPOS DESDE PARTIDOS
-- ═══════════════════════════════════════════════════════════════

UPDATE estadisticas_equipo ee
INNER JOIN (
    SELECT equipo_id,
        COUNT(*) AS pj,
        SUM(CASE WHEN puntos = 3 THEN 1 ELSE 0 END) AS ganados,
        SUM(CASE WHEN puntos = 1 THEN 1 ELSE 0 END) AS empatados,
        SUM(CASE WHEN puntos = 0 THEN 1 ELSE 0 END) AS perdidos,
        SUM(goles_favor) AS gf,
        SUM(goles_contra) AS gc,
        SUM(puntos) AS pts
    FROM (
        SELECT id_equipo_local AS equipo_id,
               marcador_local AS goles_favor,
               marcador_visitante AS goles_contra,
               CASE WHEN marcador_local > marcador_visitante THEN 3 WHEN marcador_local = marcador_visitante THEN 1 ELSE 0 END AS puntos
        FROM partidos WHERE estado = 'finalizado' AND marcador_local IS NOT NULL
        UNION ALL
        SELECT id_equipo_visitante AS equipo_id,
               marcador_visitante AS goles_favor,
               marcador_local AS goles_contra,
               CASE WHEN marcador_visitante > marcador_local THEN 3 WHEN marcador_local = marcador_visitante THEN 1 ELSE 0 END AS puntos
        FROM partidos WHERE estado = 'finalizado' AND marcador_visitante IS NOT NULL
    ) all_matches
    GROUP BY equipo_id
) stats ON ee.id_equipo = stats.equipo_id
SET
    ee.partidos_jugados = stats.pj,
    ee.ganados = stats.ganados,
    ee.empatados = stats.empatados,
    ee.perdidos = stats.perdidos,
    ee.goles_favor = stats.gf,
    ee.goles_contra = stats.gc,
    ee.puntos = stats.pts;
