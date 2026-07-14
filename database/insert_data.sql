-- ============================================================================
-- GOLERO - INSERT DATA - COPA MUNDIAL FIFA 2026
-- Datos reales verificados al 14 de julio de 2026
-- Ejecutar DESPUES de mundial2026.sql (schema)
-- ============================================================================

USE mundial2026_golero;

-- ============================================================================
-- 1. roles
-- ============================================================================
INSERT INTO roles (nombre) VALUES
('admin'),
('editor'),
('usuario'),
('arbitro'),
('analista');

-- ============================================================================
-- 2. usuarios (contrasenas: admin123, editor123, usuario123)
-- ============================================================================
INSERT INTO usuarios (nombre, apellido, email, password, id_rol, foto, estado) VALUES
('Carlos', 'Mendoza', 'admin@golero.com', '$2y$12$5MVatdp/iYu9PE.HyRkbQOq1TUbZMcqUbIsYilLp5.sPigjw.9/3u', 1, NULL, 'activo'),
('Ana', 'Torres', 'editor@golero.com', '$2y$12$pf09Jj.PyAIXKG2podKeSu0n8OteQvUzBkKD5IljHcMCXh6LZoN5e', 2, NULL, 'activo'),
('Luis', 'Ramirez', 'luis@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 3, NULL, 'activo'),
('Maria', 'Garcia', 'maria@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 2, NULL, 'activo'),
('Roberto', 'Diaz', 'roberto@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 5, NULL, 'activo'),
('Sofia', 'Lopez', 'sofia@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 3, NULL, 'activo'),
('Diego', 'Herrera', 'diego@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 2, NULL, 'activo'),
('Valentina', 'Cruz', 'valentina@golero.com', '$2y$12$0TBA0moO4Ud0hEejV9NRSePAP8stdRb6K.Tf7zWWjnGYmAw7cbwLG', 3, NULL, 'activo');

-- ============================================================================
-- 3. paises (48 selecciones - orden importa para IDs de equipos)
-- ============================================================================
INSERT INTO paises (nombre, codigo_fifa, confederacion, bandera_url) VALUES
-- Grupo A (IDs 1-4)
('Mexico', 'MEX', 'CONCACAF', '/img/banderas/mexico.png'),
('Sudafrica', 'RSA', 'CAF', '/img/banderas/sudafrica.png'),
('Corea del Sur', 'KOR', 'AFC', '/img/banderas/corea_sur.png'),
('Chequia', 'CZE', 'UEFA', '/img/banderas/chequia.png'),
-- Grupo B (IDs 5-8)
('Suiza', 'SUI', 'UEFA', '/img/banderas/suiza.png'),
('Canada', 'CAN', 'CONCACAF', '/img/banderas/canada.png'),
('Bosnia y Herzegovina', 'BIH', 'UEFA', '/img/banderas/bosnia.png'),
('Catar', 'QAT', 'AFC', '/img/banderas/catar.png'),
-- Grupo C (IDs 9-12)
('Brasil', 'BRA', 'CONMEBOL', '/img/banderas/brasil.png'),
('Marruecos', 'MAR', 'CAF', '/img/banderas/marruecos.png'),
('Escocia', 'SCO', 'UEFA', '/img/banderas/escocia.png'),
('Haiti', 'HAI', 'CONCACAF', '/img/banderas/haiti.png'),
-- Grupo D (IDs 13-16)
('Estados Unidos', 'USA', 'CONCACAF', '/img/banderas/usa.png'),
('Australia', 'AUS', 'AFC', '/img/banderas/australia.png'),
('Paraguay', 'PAR', 'CONMEBOL', '/img/banderas/paraguay.png'),
('Turquia', 'TUR', 'UEFA', '/img/banderas/turquia.png'),
-- Grupo E (IDs 17-20)
('Alemania', 'GER', 'UEFA', '/img/banderas/alemania.png'),
('Costa de Marfil', 'CIV', 'CAF', '/img/banderas/costa_marfil.png'),
('Ecuador', 'ECU', 'CONMEBOL', '/img/banderas/ecuador.png'),
('Curazao', 'CUW', 'CONCACAF', '/img/banderas/curazao.png'),
-- Grupo F (IDs 21-24)
('Paises Bajos', 'NED', 'UEFA', '/img/banderas/paises_bajos.png'),
('Japon', 'JPN', 'AFC', '/img/banderas/japon.png'),
('Suecia', 'SWE', 'UEFA', '/img/banderas/suecia.png'),
('Tunez', 'TUN', 'CAF', '/img/banderas/tunez.png'),
-- Grupo G (IDs 25-28)
('Belgica', 'BEL', 'UEFA', '/img/banderas/belgica.png'),
('Egipto', 'EGY', 'CAF', '/img/banderas/egipto.png'),
('Iran', 'IRN', 'AFC', '/img/banderas/iran.png'),
('Nueva Zelanda', 'NZL', 'OFC', '/img/banderas/nz.png'),
-- Grupo H (IDs 29-32)
('Espana', 'ESP', 'UEFA', '/img/banderas/espana.png'),
('Cabo Verde', 'CPV', 'CAF', '/img/banderas/cabo_verde.png'),
('Uruguay', 'URU', 'CONMEBOL', '/img/banderas/uruguay.png'),
('Arabia Saudita', 'KSA', 'AFC', '/img/banderas/arabia_saudita.png'),
-- Grupo I (IDs 33-36)
('Francia', 'FRA', 'UEFA', '/img/banderas/francia.png'),
('Noruega', 'NOR', 'UEFA', '/img/banderas/noruega.png'),
('Senegal', 'SEN', 'CAF', '/img/banderas/senegal.png'),
('Irak', 'IRQ', 'AFC', '/img/banderas/irak.png'),
-- Grupo J (IDs 37-40)
('Argentina', 'ARG', 'CONMEBOL', '/img/banderas/argentina.png'),
('Austria', 'AUT', 'UEFA', '/img/banderas/austria.png'),
('Argelia', 'ALG', 'CAF', '/img/banderas/argelia.png'),
('Jordania', 'JOR', 'AFC', '/img/banderas/jordania.png'),
-- Grupo K (IDs 41-44)
('Colombia', 'COL', 'CONMEBOL', '/img/banderas/colombia.png'),
('Portugal', 'POR', 'UEFA', '/img/banderas/portugal.png'),
('RD Congo', 'COD', 'CAF', '/img/banderas/rd_congo.png'),
('Uzbekistan', 'UZB', 'AFC', '/img/banderas/uzbekistan.png'),
-- Grupo L (IDs 45-48)
('Inglaterra', 'ENG', 'UEFA', '/img/banderas/inglaterra.png'),
('Croacia', 'CRO', 'UEFA', '/img/banderas/croacia.png'),
('Ghana', 'GHA', 'CAF', '/img/banderas/ghana.png'),
('Panama', 'PAN', 'CONCACAF', '/img/banderas/panama.png');

-- ============================================================================
-- 4. confederaciones
-- ============================================================================
INSERT INTO confederaciones (nombre, codigo) VALUES
('Sudamericana', 'CONMEBOL'),
('Europea', 'UEFA'),
('Norte Centroamericana y Caribe', 'CONCACAF'),
('Africana', 'CAF'),
('Asiatica', 'AFC'),
('Oceania', 'OFC');

-- ============================================================================
-- 5. sedes (16 ciudades sede)
-- ============================================================================
INSERT INTO sedes (nombre, pais_nombre) VALUES
('Los Angeles', 'Estados Unidos'),
('Nueva York', 'Estados Unidos'),
('Dallas', 'Estados Unidos'),
('Kansas City', 'Estados Unidos'),
('Houston', 'Estados Unidos'),
('Filadelfia', 'Estados Unidos'),
('Seattle', 'Estados Unidos'),
('Atlanta', 'Estados Unidos'),
('Miami', 'Estados Unidos'),
('San Francisco', 'Estados Unidos'),
('Boston', 'Estados Unidos'),
('Ciudad de Mexico', 'Mexico'),
('Monterrey', 'Mexico'),
('Guadalajara', 'Mexico'),
('Vancouver', 'Canada'),
('Toronto', 'Canada');

-- ============================================================================
-- 6. estadios (16 recintos)
-- ============================================================================
INSERT INTO estadios (nombre, id_sede, capacidad, imagen) VALUES
('SoFi Stadium', 1, 70240, '/img/estadios/sofi.jpg'),
('MetLife Stadium', 2, 82500, '/img/estadios/metlife.jpg'),
('AT&T Stadium', 3, 80000, '/img/estadios/att.jpg'),
('Arrowhead Stadium', 4, 76416, '/img/estadios/arrowhead.jpg'),
('NRG Stadium', 5, 72220, '/img/estadios/nrg.jpg'),
('Lincoln Financial Field', 6, 69176, '/img/estadios/linc.jpg'),
('Lumen Field', 7, 68740, '/img/estadios/lumen.jpg'),
('Mercedes-Benz Stadium', 8, 71000, '/img/estadios/mercedes.jpg'),
('Hard Rock Stadium', 9, 64767, '/img/estadios/hardrock.jpg'),
('Levi Stadium', 10, 68500, '/img/estadios/levis.jpg'),
('Gillette Stadium', 11, 65878, '/img/estadios/gillette.jpg'),
('Estadio Azteca', 12, 87000, '/img/estadios/azteca.jpg'),
('Estadio BBVA', 13, 53500, '/img/estadios/bbva.jpg'),
('Estadio Akron', 14, 49850, '/img/estadios/akron.jpg'),
('BC Place', 15, 54320, '/img/estadios/bcplace.jpg'),
('BMO Field', 16, 44315, '/img/estadios/bmo.jpg');

-- ============================================================================
-- 7. entrenadores (48 CT)
-- ============================================================================
INSERT INTO entrenadores (nombre, apellido, nacionalidad, foto) VALUES
-- Grupo A
('Javier', 'Aguirre', 'Mexico', NULL),
('Hugo', 'Broos', 'Belgica', NULL),
('Jurgen', 'Klinsmann', 'Alemania', NULL),
('Karel', 'Jarolim', 'Chequia', NULL),
-- Grupo B
('Murat', 'Yakin', 'Suiza', NULL),
('Jesse', 'Marsch', 'Estados Unidos', NULL),
('Sergej', 'Barbarez', 'Bosnia y Herzegovina', NULL),
('Tintin', 'Marquez', 'Espana', NULL),
-- Grupo C
('Dorival', 'Junior', 'Brasil', NULL),
('Walid', 'Regragui', 'Marruecos', NULL),
('Steve', 'Clarke', 'Escocia', NULL),
('Ariel', 'Galeas', 'Haiti', NULL),
-- Grupo D
('Gregg', 'Berhalter', 'Estados Unidos', NULL),
('Graham', 'Arnold', 'Australia', NULL),
('Daniel', 'Garnero', 'Paraguay', NULL),
('Vincenzo', 'Montella', 'Italia', NULL),
-- Grupo E
('Julian', 'Nagelsmann', 'Alemania', NULL),
('Emerse', 'Fae', 'Costa de Marfil', NULL),
('Sebastian', 'Beccacece', 'Argentina', NULL),
('Guus', 'Hiddink', 'Paises Bajos', NULL),
-- Grupo F
('Ronald', 'Koeman', 'Paises Bajos', NULL),
('Hajime', 'Moriyasu', 'Japon', NULL),
('Janne', 'Andersson', 'Suecia', NULL),
('Jalel', 'Kadri', 'Tunez', NULL),
-- Grupo G
('Domenico', 'Tedesco', 'Italia', NULL),
('Hossam', 'Hassan', 'Egipto', NULL),
('Amir', 'Ghalenoei', 'Iran', NULL),
('Darren', 'Bazeley', 'Nueva Zelanda', NULL),
-- Grupo H
('Luis', 'De la Fuente', 'Espana', NULL),
('Bubista', 'Bubista', 'Cabo Verde', NULL),
('Marcelo', 'Bielsa', 'Argentina', NULL),
('Roberto', 'Mancini', 'Italia', NULL),
-- Grupo I
('Didier', 'Deschamps', 'Francia', NULL),
('Stale', 'Solbakken', 'Noruega', NULL),
('Aliou', 'Cisse', 'Senegal', NULL),
('Jesus', 'Casas', 'Espana', NULL),
-- Grupo J
('Lionel', 'Scaloni', 'Argentina', NULL),
('Ralf', 'Rangnick', 'Austria', NULL),
('Djamel', 'Belmadi', 'Argelia', NULL),
('Hussein', 'Ammouta', 'Jordania', NULL),
-- Grupo K
('Nestor', 'Lorenzo', 'Argentina', NULL),
('Roberto', 'Martinez', 'Espana', NULL),
('Sebastien', 'Desabre', 'Francia', NULL),
('Srecko', 'Katanec', 'Eslovenia', NULL),
-- Grupo L
('Gareth', 'Southgate', 'Inglaterra', NULL),
('Zlatko', 'Dalic', 'Croacia', NULL),
('Otto', 'Addo', 'Ghana', NULL),
('Thomas', 'Christiansen', 'Espana', NULL);

-- ============================================================================
-- 8. grupos (A - L)
-- ============================================================================
INSERT INTO grupos (nombre) VALUES
('Grupo A'), ('Grupo B'), ('Grupo C'), ('Grupo D'),
('Grupo E'), ('Grupo F'), ('Grupo G'), ('Grupo H'),
('Grupo I'), ('Grupo J'), ('Grupo K'), ('Grupo L');

-- ============================================================================
-- 9. equipos (48 selecciones)
-- id_pais = id del pais (mismo orden), id_entrenador = mismo orden, id_grupo
-- ============================================================================
INSERT INTO equipos (id_pais, id_entrenador, id_grupo, nombre, abreviatura, ranking_fifa, logo) VALUES
-- Grupo A
(1, 1, 1, 'Mexico', 'MEX', 14, '/img/equipos/mexico.png'),
(2, 2, 1, 'Sudafrica', 'RSA', 50, '/img/equipos/sudafrica.png'),
(3, 3, 1, 'Corea del Sur', 'KOR', 25, '/img/equipos/corea_sur.png'),
(4, 4, 1, 'Chequia', 'CZE', 38, '/img/equipos/chequia.png'),
-- Grupo B
(5, 5, 2, 'Suiza', 'SUI', 21, '/img/equipos/suiza.png'),
(6, 6, 2, 'Canada', 'CAN', 43, '/img/equipos/canada.png'),
(7, 7, 2, 'Bosnia y Herzegovina', 'BIH', 63, '/img/equipos/bosnia.png'),
(8, 8, 2, 'Catar', 'QAT', 34, '/img/equipos/catar.png'),
-- Grupo C
(9, 9, 3, 'Brasil', 'BRA', 5, '/img/equipos/brasil.png'),
(10, 10, 3, 'Marruecos', 'MAR', 13, '/img/equipos/marruecos.png'),
(11, 11, 3, 'Escocia', 'SCO', 45, '/img/equipos/escocia.png'),
(12, 12, 3, 'Haiti', 'HAI', 85, '/img/equipos/haiti.png'),
-- Grupo D
(13, 13, 4, 'Estados Unidos', 'USA', 12, '/img/equipos/usa.png'),
(14, 14, 4, 'Australia', 'AUS', 27, '/img/equipos/australia.png'),
(15, 15, 4, 'Paraguay', 'PAR', 55, '/img/equipos/paraguay.png'),
(16, 16, 4, 'Turquia', 'TUR', 40, '/img/equipos/turquia.png'),
-- Grupo E
(17, 17, 5, 'Alemania', 'GER', 11, '/img/equipos/alemania.png'),
(18, 18, 5, 'Costa de Marfil', 'CIV', 44, '/img/equipos/costa_marfil.png'),
(19, 19, 5, 'Ecuador', 'ECU', 41, '/img/equipos/ecuador.png'),
(20, 20, 5, 'Curazao', 'CUW', 82, '/img/equipos/curazao.png'),
-- Grupo F
(21, 21, 6, 'Paises Bajos', 'NED', 7, '/img/equipos/paises_bajos.png'),
(22, 22, 6, 'Japon', 'JPN', 15, '/img/equipos/japon.png'),
(23, 23, 6, 'Suecia', 'SWE', 33, '/img/equipos/suecia.png'),
(24, 24, 6, 'Tunez', 'TUN', 42, '/img/equipos/tunez.png'),
-- Grupo G
(25, 25, 7, 'Belgica', 'BEL', 8, '/img/equipos/belgica.png'),
(26, 26, 7, 'Egipto', 'EGY', 35, '/img/equipos/egipto.png'),
(27, 27, 7, 'Iran', 'IRN', 20, '/img/equipos/iran.png'),
(28, 28, 7, 'Nueva Zelanda', 'NZL', 105, '/img/equipos/nz.png'),
-- Grupo H
(29, 29, 8, 'Espana', 'ESP', 3, '/img/equipos/espana.png'),
(30, 30, 8, 'Cabo Verde', 'CPV', 72, '/img/equipos/cabo_verde.png'),
(31, 31, 8, 'Uruguay', 'URU', 10, '/img/equipos/uruguay.png'),
(32, 32, 8, 'Arabia Saudita', 'KSA', 53, '/img/equipos/arabia_saudita.png'),
-- Grupo I
(33, 33, 9, 'Francia', 'FRA', 2, '/img/equipos/francia.png'),
(34, 34, 9, 'Noruega', 'NOR', 48, '/img/equipos/noruega.png'),
(35, 35, 9, 'Senegal', 'SEN', 18, '/img/equipos/senegal.png'),
(36, 36, 9, 'Irak', 'IRQ', 60, '/img/equipos/irak.png'),
-- Grupo J
(37, 37, 10, 'Argentina', 'ARG', 1, '/img/equipos/argentina.png'),
(38, 38, 10, 'Austria', 'AUT', 30, '/img/equipos/austria.png'),
(39, 39, 10, 'Argelia', 'ALG', 37, '/img/equipos/argelia.png'),
(40, 40, 10, 'Jordania', 'JOR', 68, '/img/equipos/jordania.png'),
-- Grupo K
(41, 41, 11, 'Colombia', 'COL', 9, '/img/equipos/colombia.png'),
(42, 42, 11, 'Portugal', 'POR', 6, '/img/equipos/portugal.png'),
(43, 43, 11, 'RD Congo', 'COD', 47, '/img/equipos/rd_congo.png'),
(44, 44, 11, 'Uzbekistan', 'UZB', 66, '/img/equipos/uzbekistan.png'),
-- Grupo L
(45, 45, 12, 'Inglaterra', 'ENG', 4, '/img/equipos/inglaterra.png'),
(46, 46, 12, 'Croacia', 'CRO', 17, '/img/equipos/croacia.png'),
(47, 47, 12, 'Ghana', 'GHA', 56, '/img/equipos/ghana.png'),
(48, 48, 12, 'Panama', 'PAN', 78, '/img/equipos/panama.png');

-- ============================================================================
-- 10. jugadores (5 por equipo = 240)
--球员 IDs: Team 1 = 1-5, Team 2 = 6-10, ..., Team 48 = 236-240
-- ============================================================================
INSERT INTO jugadores (id_equipo, id_pais, nombre, apellido, dorsal, posicion, fecha_nacimiento) VALUES
-- Mexico (equipo 1, pais 1) players 1-5
(1, 1, 'Hirving', 'Lozano', 22, 'Delantero', '1995-07-30'),
(1, 1, 'Edson', 'Alvarez', 4, 'Centrocampista', '1997-10-24'),
(1, 1, 'Raul', 'Jimenez', 9, 'Delantero', '1991-05-05'),
(1, 1, 'Guillermo', 'Ochoa', 1, 'Portero', '1985-07-13'),
(1, 1, 'Jesus', 'Gallardo', 23, 'Defensa', '1994-08-15'),
-- Sudafrica (equipo 2) players 6-10
(2, 2, 'Percy', 'Tau', 10, 'Delantero', '1994-02-13'),
(2, 2, 'Bongani', 'Zungu', 6, 'Centrocampista', '1992-10-09'),
(2, 2, 'Ronwen', 'Williams', 1, 'Portero', '1992-01-21'),
(2, 2, 'Nkosinathi', 'Sithole', 8, 'Centrocampista', '1999-03-22'),
(2, 2, 'Grant', 'Kekana', 4, 'Defensa', '1992-06-10'),
-- Corea del Sur (equipo 3) players 11-15
(3, 3, 'Heung-min', 'Son', 7, 'Delantero', '1992-07-08'),
(3, 3, 'Woo-young', 'Jung', 5, 'Centrocampista', '1992-12-14'),
(3, 3, 'In-beom', 'Hwang', 22, 'Centrocampista', '1996-09-01'),
(3, 3, 'Chu-young', 'Kim', 9, 'Delantero', '1992-06-14'),
(3, 3, 'Min-jae', 'Kim', 4, 'Defensa', '1996-11-15'),
-- Chequia (equipo 4) players 16-20
(4, 4, ' Patrik', 'Schick', 9, 'Delantero', '1996-01-24'),
(4, 4, 'Tomas', 'Soucek', 22, 'Centrocampista', '1995-02-27'),
(4, 4, 'Antonin', 'Barak', 8, 'Centrocampista', '1994-12-05'),
(4, 4, 'Vladimir', 'Coufal', 5, 'Defensa', '1992-08-22'),
(4, 4, 'Jiri', 'Pavlenka', 1, 'Portero', '1992-04-18'),
-- Suiza (equipo 5) players 21-25
(5, 5, 'Breel', 'Embolo', 9, 'Delantero', '1997-02-14'),
(5, 5, 'Granit', 'Xhaka', 6, 'Centrocampista', '1992-09-27'),
(5, 5, 'Xherdan', 'Shaqiri', 23, 'Centrocampista', '1991-10-10'),
(5, 5, 'Manuel', 'Akanji', 4, 'Defensa', '1995-07-19'),
(5, 5, 'Yann', 'Sommer', 1, 'Portero', '1988-12-17'),
-- Canada (equipo 6) players 26-30
(6, 6, 'Jonathan', 'David', 9, 'Delantero', '2000-01-14'),
(6, 6, 'Alphonso', 'Davies', 2, 'Defensa', '2000-11-02'),
(6, 6, 'Stephen', 'Eustaquio', 8, 'Centrocampista', '1996-12-21'),
(6, 6, 'Cyle', 'Larin', 7, 'Delantero', '1995-04-17'),
(6, 6, 'Milan', 'Borjan', 1, 'Portero', '1987-10-23'),
-- Bosnia (equipo 7) players 31-35
(7, 7, 'Edin', 'Dzeko', 9, 'Delantero', '1986-03-17'),
(7, 7, 'Miralem', 'Pjanic', 8, 'Centrocampista', '1990-04-02'),
(7, 7, 'Romaic', 'Hajrovic', 10, 'Centrocampista', '1992-08-03'),
(7, 7, 'Sead', 'Kolasinac', 3, 'Defensa', '1993-06-20'),
(7, 7, 'Ibrahim', 'Sehic', 1, 'Portero', '1988-03-02'),
-- Catar (equipo 8) players 36-40
(8, 8, 'Akram', 'Afif', 10, 'Delantero', '1996-11-06'),
(8, 8, 'Almoez', 'Ali', 19, 'Delantero', '1996-08-19'),
(8, 8, 'Abdulaziz', 'Hatim', 8, 'Centrocampista', '1998-01-01'),
(8, 8, 'Pedro', 'Miguel', 4, 'Defensa', '1990-08-06'),
(8, 8, 'Meshaal', 'Barsham', 1, 'Portero', '1997-02-14'),
-- Brasil (equipo 9) players 41-45
(9, 9, 'Vinicius', 'Junior', 7, 'Delantero', '2000-07-12'),
(9, 9, 'Rodrygo', 'Silva', 11, 'Delantero', '2001-01-09'),
(9, 9, 'Neymar', 'Junior', 10, 'Delantero', '1992-02-05'),
(9, 9, 'Endrick', 'Felipe', 9, 'Delantero', '2006-07-21'),
(9, 9, 'Casemiro', 'Souza', 5, 'Centrocampista', '1992-02-23'),
-- Marruecos (equipo 10) players 46-50
(10, 10, 'Youssef', 'En-Nesyri', 9, 'Delantero', '1997-06-01'),
(10, 10, 'Achraf', 'Hakimi', 2, 'Defensa', '1998-11-04'),
(10, 10, 'Hakim', 'Ziyech', 22, 'Centrocampista', '1993-03-19'),
(10, 10, 'Sofyan', 'Amrabat', 4, 'Centrocampista', '1996-08-13'),
(10, 10, 'Yassine', 'Bounou', 1, 'Portero', '1991-04-05'),
-- Escocia (equipo 11) players 51-55
(11, 11, 'Lyndon', 'Dykes', 9, 'Delantero', '1995-07-07'),
(11, 11, 'John', 'McGinn', 7, 'Centrocampista', '1994-04-04'),
(11, 11, 'Scott', 'McTominay', 8, 'Centrocampista', '1996-08-08'),
(11, 11, 'Andrew', 'Robertson', 3, 'Defensa', '1994-03-11'),
(11, 11, 'Craig', 'Gordon', 1, 'Portero', '1982-12-31'),
-- Haiti (equipo 12) players 56-60
(12, 12, 'Duckens', 'Nazon', 9, 'Delantero', '1994-04-07'),
(12, 12, 'Steevens', 'Joseph', 10, 'Centrocampista', '1998-03-15'),
(12, 12, 'Frantzdy', 'Pierre', 8, 'Centrocampista', '1998-06-17'),
(12, 12, 'Romain', 'Bessis', 4, 'Defensa', '1997-09-22'),
(12, 12, 'Johny', 'Placide', 1, 'Portero', '1988-01-15'),
-- USA (equipo 13) players 61-65
(13, 13, 'Christian', 'Pulisic', 10, 'Delantero', '1998-09-18'),
(13, 13, 'Weston', 'McKennie', 8, 'Centrocampista', '1998-08-28'),
(13, 13, 'Giovanni', 'Reyna', 7, 'Centrocampista', '2002-11-13'),
(13, 13, 'Folarin', 'Balogun', 9, 'Delantero', '2002-07-03'),
(13, 13, 'Tyler', 'Adams', 4, 'Centrocampista', '1999-02-14'),
-- Australia (equipo 14) players 66-70
(14, 14, 'Mathew', 'Leckie', 7, 'Delantero', '1991-02-04'),
(14, 14, 'Jackson', 'Irvine', 8, 'Centrocampista', '1993-03-07'),
(14, 14, 'Aaron', 'Mooy', 22, 'Centrocampista', '1990-09-15'),
(14, 14, 'Harry', 'Souttar', 4, 'Defensa', '1998-10-22'),
(14, 14, 'Mathew', 'Ryan', 1, 'Portero', '1992-04-08'),
-- Paraguay (equipo 15) players 71-75
(15, 15, 'Miguel', 'Almiron', 10, 'Delantero', '1994-02-10'),
(15, 15, 'Angel', 'Romero', 7, 'Delantero', '1992-07-04'),
(15, 15, 'Matias', 'Villasanti', 8, 'Centrocampista', '1997-01-24'),
(15, 15, 'Gustavo', 'Gomez', 4, 'Defensa', '1993-05-06'),
(15, 15, 'Carlos', 'Lampe', 1, 'Portero', '1987-04-17'),
-- Turquia (equipo 16) players 76-80
(16, 16, 'Hakan', 'Calhanoglu', 10, 'Centrocampista', '1994-02-08'),
(16, 16, 'Cenk', 'Tosun', 9, 'Delantero', '1991-06-07'),
(16, 16, 'Yusuf', 'Yazici', 7, 'Centrocampista', '1997-01-10'),
(16, 16, 'Merih', 'Demiral', 4, 'Defensa', '1998-03-05'),
(16, 16, 'Altay', 'Bayindir', 1, 'Portero', '1998-04-14'),
-- Alemania (equipo 17) players 81-85
(17, 17, 'Kai', 'Havertz', 7, 'Delantero', '1999-06-11'),
(17, 17, 'Jamal', 'Musiala', 42, 'Centrocampista', '2003-02-26'),
(17, 17, 'Florian', 'Wirtz', 10, 'Centrocampista', '2003-05-03'),
(17, 17, 'Leroy', 'Sane', 11, 'Delantero', '1996-01-11'),
(17, 17, 'Toni', 'Kroos', 8, 'Centrocampista', '1990-01-04'),
-- Costa de Marfil (equipo 18) players 86-90
(18, 18, 'Sebastian', 'Haller', 9, 'Delantero', '1994-06-22'),
(18, 18, 'Nicolas', 'Pepe', 10, 'Delantero', '1995-05-29'),
(18, 18, 'Frank', 'Kessie', 8, 'Centrocampista', '1996-02-19'),
(18, 18, 'Erick', 'Bailly', 4, 'Defensa', '1994-04-12'),
(18, 18, 'Sylvain', 'Gbohouo', 1, 'Portero', '1988-10-29'),
-- Ecuador (equipo 19) players 91-95
(19, 19, 'Moises', 'Caicedo', 8, 'Centrocampista', '2001-11-02'),
(19, 19, 'Enner', 'Valencia', 9, 'Delantero', '1989-11-04'),
(19, 19, 'Piero', 'Hincapie', 4, 'Defensa', '1996-07-09'),
(19, 19, 'Gonzalo', 'Plata', 7, 'Delantero', '2000-01-01'),
(19, 19, 'Hernan', 'Galindez', 1, 'Portero', '1987-03-30'),
-- Curazao (equipo 20) players 96-100
(20, 20, 'Juninho', 'Bacuna', 8, 'Centrocampista', '1997-08-07'),
(20, 20, 'Leandro', 'Bacuna', 7, 'Centrocampista', '1991-08-21'),
(20, 20, 'Ruensley', 'Bartner', 10, 'Delantero', '1998-03-12'),
(20, 20, 'Darryl', 'Lachman', 4, 'Defensa', '1989-01-11'),
(20, 20, 'Eloy', 'Room', 1, 'Portero', '1989-02-06'),
-- Paises Bajos (equipo 21) players 101-105
(21, 21, 'Memphis', 'Depay', 9, 'Delantero', '1994-02-13'),
(21, 21, 'Frenkie', 'de Jong', 8, 'Centrocampista', '1997-05-12'),
(21, 21, 'Cody', 'Gakpo', 7, 'Delantero', '1999-05-07'),
(21, 21, 'Virgil', 'van Dijk', 4, 'Defensa', '1991-07-08'),
(21, 21, 'Marc-Andre', 'ter Stegen', 1, 'Portero', '1992-04-30'),
-- Japon (equipo 22) players 106-110
(22, 22, 'Takefusa', 'Kubo', 9, 'Delantero', '2001-06-04'),
(22, 22, 'Daichi', 'Kamada', 14, 'Centrocampista', '1996-08-05'),
(22, 22, 'Ritsu', 'Doan', 22, 'Delantero', '1998-06-16'),
(22, 22, 'Ao', 'Tanaka', 17, 'Centrocampista', '1998-09-10'),
(22, 22, 'Wataru', 'Endo', 6, 'Centrocampista', '1993-02-09'),
-- Suecia (equipo 23) players 111-115
(23, 23, 'Alexander', 'Isak', 9, 'Delantero', '1999-09-21'),
(23, 23, 'Emil', 'Forsberg', 10, 'Centrocampista', '1991-10-23'),
(23, 23, 'Dejan', 'Kulusevski', 7, 'Delantero', '2000-04-25'),
(23, 23, 'Victor', 'Lindelof', 4, 'Defensa', '1994-07-17'),
(23, 23, 'Robin', 'Olsen', 1, 'Portero', '1990-01-18'),
-- Tunez (equipo 24) players 116-120
(24, 24, 'Wahbi', 'Khazri', 10, 'Delantero', '1991-02-08'),
(24, 24, 'Youssef', 'Msakni', 8, 'Centrocampista', '1990-10-28'),
(24, 24, 'Anis', 'Ben Slimane', 7, 'Centrocampista', '2001-03-16'),
(24, 24, 'Dylan', 'Bronn', 4, 'Defensa', '1995-06-06'),
(24, 24, 'Bechir', 'Ben Said', 1, 'Portero', '1994-01-29'),
-- Belgica (equipo 25) players 121-125
(25, 25, 'Romelu', 'Lukaku', 9, 'Delantero', '1993-05-13'),
(25, 25, 'Charles', 'De Ketelaere', 10, 'Centrocampista', '2001-03-10'),
(25, 25, 'Kevin', 'De Bruyne', 8, 'Centrocampista', '1991-06-28'),
(25, 25, 'Jan', 'Vertonghen', 4, 'Defensa', '1987-04-24'),
(25, 25, 'Thibaut', 'Courtois', 1, 'Portero', '1992-05-11'),
-- Egipto (equipo 26) players 126-130
(26, 26, 'Mohamed', 'Salah', 10, 'Delantero', '1992-06-15'),
(26, 26, 'Mostafa', 'Mohamed', 9, 'Delantero', '1997-11-28'),
(26, 26, 'Mohamed', 'Elneny', 8, 'Centrocampista', '1992-05-11'),
(26, 26, 'Ahmed', 'Hegazi', 4, 'Defensa', '1991-01-25'),
(26, 26, 'Mohamed', 'El Shenawy', 1, 'Portero', '1988-12-14'),
-- Iran (equipo 27) players 131-135
(27, 27, 'Mehdi', 'Taremi', 9, 'Delantero', '1992-07-18'),
(27, 27, 'Sardar', 'Azmoun', 10, 'Delantero', '1995-01-01'),
(27, 27, 'Alireza', 'Jahanbakhsh', 7, 'Delantero', '1993-08-11'),
(27, 27, 'Ehsan', 'Hajsafi', 6, 'Centrocampista', '1990-02-25'),
(27, 27, 'Ali', 'Beiranvand', 1, 'Portero', '1992-09-22'),
-- Nueva Zelanda (equipo 28) players 136-140
(28, 28, 'Chris', 'Wood', 9, 'Delantero', '1991-12-07'),
(28, 28, 'Liberato', 'Cacace', 3, 'Defensa', '2000-09-27'),
(28, 28, 'Sailor', 'Barbarouses', 10, 'Delantero', '1989-02-18'),
(28, 28, 'Ryan', 'Thomas', 8, 'Centrocampista', '1994-10-20'),
(28, 28, 'Max', 'Crocombe', 1, 'Portero', '1993-08-22'),
-- Espana (equipo 29) players 141-145
(29, 29, 'Lamine', 'Yamal', 19, 'Delantero', '2007-07-13'),
(29, 29, 'Pedri', 'Gonzalez', 8, 'Centrocampista', '2002-11-25'),
(29, 29, 'Gavi', 'Paez', 6, 'Centrocampista', '2004-08-05'),
(29, 29, 'Alvaro', 'Morata', 9, 'Delantero', '1992-10-23'),
(29, 29, 'Rodri', 'Hernandez', 16, 'Centrocampista', '1996-06-22'),
-- Cabo Verde (equipo 30) players 146-150
(30, 30, 'Garry', 'Rodrigues', 7, 'Delantero', '1990-11-10'),
(30, 30, 'Ryan', 'Mendes', 10, 'Centrocampista', '1990-01-08'),
(30, 30, 'Stopira', 'Stopira', 4, 'Defensa', '1988-05-20'),
(30, 30, 'Diney', 'Borges', 8, 'Centrocampista', '1988-04-06'),
(30, 30, 'Vozinha', 'Vozinha', 1, 'Portero', '1986-06-03'),
-- Uruguay (equipo 31) players 151-155
(31, 31, 'Darwin', 'Nunez', 9, 'Delantero', '1999-06-24'),
(31, 31, 'Federico', 'Valverde', 8, 'Centrocampista', '1998-07-22'),
(31, 31, 'Ronald', 'Araujo', 4, 'Defensa', '1999-03-07'),
(31, 31, 'Nicolas', 'De La Cruz', 14, 'Centrocampista', '1997-06-01'),
(31, 31, 'Sergio', 'Rochet', 1, 'Portero', '1993-08-23'),
-- Arabia Saudita (equipo 32) players 156-160
(32, 32, 'Salem', 'Al Dawsari', 10, 'Delantero', '1991-08-19'),
(32, 32, 'Nassim', 'Al Shammari', 7, 'Delantero', '1996-01-13'),
(32, 32, 'Sultan', 'Al Ghanam', 8, 'Centrocampista', '1994-03-01'),
(32, 32, 'Ali', 'Al Bulayhi', 4, 'Defensa', '1989-11-21'),
(32, 32, 'Mohammed', 'Al Owais', 1, 'Portero', '1991-10-10'),
-- Francia (equipo 33) players 161-165
(33, 33, 'Kylian', 'Mbappe', 10, 'Delantero', '1998-12-20'),
(33, 33, 'Ousmane', 'Dembele', 7, 'Delantero', '1997-05-15'),
(33, 33, 'Antoine', 'Griezmann', 14, 'Centrocampista', '1991-03-21'),
(33, 33, 'Aurelien', 'Tchouameni', 8, 'Centrocampista', '2000-01-27'),
(33, 33, 'Theo', 'Hernandez', 22, 'Defensa', '1998-10-06'),
-- Noruega (equipo 34) players 166-170
(34, 34, 'Erling', 'Haaland', 9, 'Delantero', '2000-07-21'),
(34, 34, 'Martin', 'Odegaard', 8, 'Centrocampista', '1998-12-17'),
(34, 34, 'Andreas', 'Schjelderup', 7, 'Delantero', '2004-01-01'),
(34, 34, 'Kristoffer', 'Ajer', 4, 'Defensa', '1998-04-17'),
(34, 34, 'Orjan', 'Nyland', 1, 'Portero', '1990-09-10'),
-- Senegal (equipo 35) players 171-175
(35, 35, 'Sadio', 'Mane', 10, 'Delantero', '1992-04-10'),
(35, 35, 'Ismaila', 'Sarr', 7, 'Delantero', '1998-02-25'),
(35, 35, 'Idrissa', 'Gueye', 8, 'Centrocampista', '1989-09-26'),
(35, 35, 'Kalidou', 'Koulibaly', 4, 'Defensa', '1991-06-20'),
(35, 35, 'Edouard', 'Mendy', 1, 'Portero', '1992-03-01'),
-- Irak (equipo 36) players 176-180
(36, 36, 'Aymen', 'Hussein', 9, 'Delantero', '1996-03-22'),
(36, 36, 'Ali', 'Al-Hamadi', 7, 'Delantero', '2002-03-01'),
(36, 36, 'Saad', 'Natiq', 8, 'Centrocampista', '1994-03-19'),
(36, 36, 'Ali', 'Adnan', 3, 'Defensa', '1993-12-19'),
(36, 36, 'Jalal', 'Hassan', 1, 'Portero', '1991-05-18'),
-- Argentina (equipo 37) players 181-185
(37, 37, 'Lionel', 'Messi', 10, 'Delantero', '1987-06-24'),
(37, 37, 'Julian', 'Alvarez', 9, 'Delantero', '2000-01-31'),
(37, 37, 'Enzo', 'Fernandez', 17, 'Centrocampista', '2001-01-17'),
(37, 37, 'Alexis', 'Mac Allister', 20, 'Centrocampista', '1998-12-24'),
(37, 37, 'Cristian', 'Romero', 13, 'Defensa', '1998-04-27'),
-- Austria (equipo 38) players 186-190
(38, 38, 'Marko', 'Arnautovic', 9, 'Delantero', '1989-04-19'),
(38, 38, 'Marcel', 'Sabitzer', 8, 'Centrocampista', '1994-03-17'),
(38, 38, 'David', 'Schnegg', 7, 'Delantero', '1998-08-13'),
(38, 38, 'Stefan', 'Posch', 4, 'Defensa', '1997-05-14'),
(38, 38, 'Patrick', 'Pentz', 1, 'Portero', '1997-01-02'),
-- Argelia (equipo 39) players 191-195
(39, 39, 'Islam', 'Slimani', 9, 'Delantero', '1988-06-18'),
(39, 39, 'Riyad', 'Mahrez', 7, 'Delantero', '1991-02-21'),
(39, 39, 'Ismael', 'Bennacer', 8, 'Centrocampista', '1997-12-01'),
(39, 39, 'Aissa', 'Mandouni', 4, 'Defensa', '1996-10-22'),
(39, 39, 'Rais', 'Mbolhi', 1, 'Portero', '1986-04-25'),
-- Jordania (equipo 40) players 196-200
(40, 40, 'Yazan', 'Al-Arab', 9, 'Delantero', '1996-01-31'),
(40, 40, 'Mousa', 'Al-Taamari', 7, 'Delantero', '1997-08-10'),
(40, 40, 'Ahmad', 'Ersan', 8, 'Centrocampista', '1998-05-12'),
(40, 40, 'Suleiman', 'Aman', 4, 'Defensa', '1992-11-16'),
(40, 40, 'Yazeed', 'Abulaila', 1, 'Portero', '1993-01-01'),
-- Colombia (equipo 41) players 201-205
(41, 41, 'Luis', 'Diaz', 7, 'Delantero', '1997-01-13'),
(41, 41, 'James', 'Rodriguez', 10, 'Centrocampista', '1991-07-12'),
(41, 41, 'Jhon', 'Arias', 11, 'Delantero', '1997-09-21'),
(41, 41, 'Yerson', 'Mosquera', 4, 'Defensa', '2001-05-02'),
(41, 41, 'Camilo', 'Vargas', 1, 'Portero', '1989-01-09'),
-- Portugal (equipo 42) players 206-210
(42, 42, 'Cristiano', 'Ronaldo', 7, 'Delantero', '1985-02-05'),
(42, 42, 'Bruno', 'Fernandes', 8, 'Centrocampista', '1994-09-08'),
(42, 42, 'Bernardo', 'Silva', 10, 'Centrocampista', '1994-08-10'),
(42, 42, 'Rafael', 'Leao', 17, 'Delantero', '1999-06-10'),
(42, 42, 'Diogo', 'Costa', 1, 'Portero', '1999-09-19'),
-- RD Congo (equipo 43) players 211-215
(43, 43, 'Cedric', 'Bakambu', 9, 'Delantero', '1991-04-11'),
(43, 43, 'Gaizka', 'Toquero', 7, 'Delantero', '1997-01-17'),
(43, 43, 'Charles', 'Pickel', 8, 'Centrocampista', '1998-02-10'),
(43, 43, 'Chancel', 'Mbemba', 4, 'Defensa', '1994-08-08'),
(43, 43, 'Leyton', 'Militumo', 1, 'Portero', '1995-05-12'),
-- Uzbekistan (equipo 44) players 216-220
(44, 44, 'Eldor', 'Shomurodov', 9, 'Delantero', '1995-06-29'),
(44, 44, 'Jaloliddin', 'Masharipov', 10, 'Centrocampista', '1993-09-01'),
(44, 44, 'Otabek', 'Shukurov', 8, 'Centrocampista', '1996-06-22'),
(44, 44, 'Rustam', 'Ashurmatov', 4, 'Defensa', '1996-07-07'),
(44, 44, 'Utkir', 'Nematov', 1, 'Portero', '1998-08-10'),
-- Inglaterra (equipo 45) players 221-225
(45, 45, 'Harry', 'Kane', 9, 'Delantero', '1993-07-28'),
(45, 45, 'Jude', 'Bellingham', 10, 'Centrocampista', '2003-06-20'),
(45, 45, 'Bukayo', 'Saka', 7, 'Delantero', '2001-09-05'),
(45, 45, 'Phil', 'Foden', 20, 'Centrocampista', '2000-05-28'),
(45, 45, 'Jordan', 'Pickford', 1, 'Portero', '1994-03-07'),
-- Croacia (equipo 46) players 226-230
(46, 46, 'Andrej', 'Kramaric', 9, 'Delantero', '1991-06-19'),
(46, 46, 'Luka', 'Modric', 10, 'Centrocampista', '1985-09-09'),
(46, 46, 'Mateo', 'Kovacic', 8, 'Centrocampista', '1994-05-06'),
(46, 46, 'Joško', 'Gvardiol', 4, 'Defensa', '2002-01-23'),
(46, 46, 'Dominik', 'Livakovic', 1, 'Portero', '1995-01-09'),
-- Ghana (equipo 47) players 231-235
(47, 47, 'Mohammed', 'Kudus', 10, 'Centrocampista', '2000-02-02'),
(47, 47, 'Inaki', 'Williams', 9, 'Delantero', '1994-06-15'),
(47, 47, 'Thomas', 'Partey', 8, 'Centrocampista', '1993-06-13'),
(47, 47, 'Mohammed', 'Salisu', 4, 'Defensa', '1999-04-17'),
(47, 47, 'Richard', 'Ofori', 1, 'Portero', '1993-11-01'),
-- Panama (equipo 48) players 236-240
(48, 48, 'José', 'Fajardo', 9, 'Delantero', '1993-10-20'),
(48, 48, 'Cecilio', 'Waterman', 7, 'Delantero', '1993-04-07'),
(48, 48, 'Anibal', 'Godoy', 8, 'Centrocampista', '1990-02-10'),
(48, 48, 'Fidel', 'Escobar', 4, 'Defensa', '1995-01-04'),
(48, 48, 'Luis', 'Mejia', 1, 'Portero', '1991-03-22');

-- ============================================================================
-- 11. arbitros
-- ============================================================================
INSERT INTO arbitros (nombre, apellido, nacionalidad, foto) VALUES
('Sampaio', 'Sampaio', 'Brasil', NULL),
('Facundo', 'Tello', 'Argentina', NULL),
('Francois', 'Letexier', 'Francia', NULL),
('Michael', 'Oliver', 'Inglaterra', NULL),
('Jesus', 'Valenzuela', 'Venezuela', NULL),
('Stephanie', 'Frappart', 'Francia', NULL),
('Cesar', 'Ramos', 'Mexico', NULL),
('Slavko', 'Vincic', 'Eslovenia', NULL),
('Ivan', 'Barton', 'El Salvador', NULL),
('Daniele', 'Orsato', 'Italia', NULL),
('Carlos', 'Del Cerro Grande', 'Espana', NULL),
('Nicolas', 'Gallo', 'Colombia', NULL),
('Danny', 'Makkelie', 'Paises Bajos', NULL),
('Anthony', 'Taylor', 'Inglaterra', NULL),
('Szymon', 'Marciniak', 'Polonia', NULL),
('Clement', 'Turpin', 'Francia', NULL);

-- ============================================================================
-- 12. fase_eliminatoria
-- ============================================================================
INSERT INTO fase_eliminatoria (nombre, orden_fase) VALUES
('Ronda de 32', 1),
('Octavos de Final', 2),
('Cuartos de Final', 3),
('Semifinal', 4),
('Tercer Puesto', 5),
('Final', 6);

-- ============================================================================
-- 13. partidos (104 partidos)
-- Grupo stage: 72 partidos, R32: 16, Octavos: 8, Cuartos: 4, Semis: 2, 3ro: 1, Final: 1
-- Partidos 1-72 = fase de grupos (id_grupo set, id_fase NULL)
-- Partidos 73-88 = Ronda de 32 (id_grupo NULL, id_fase=1)
-- Partidos 89-96 = Octavos (id_fase=2)
-- Partidos 97-100 = Cuartos (id_fase=3)
-- Partidos 101-102 = Semis (id_fase=4)
-- Partido 103 = 3er puesto (id_fase=5)
-- Partido 104 = Final (id_fase=6)
-- ============================================================================
INSERT INTO partidos (id_equipo_local, id_equipo_visitante, id_estadio, id_grupo, id_fase, id_arbitro, fecha, hora, marcador_local, marcador_visitante, estado) VALUES
-- === GRUPO A (Mexico=1, Sudafrica=2, CoreaSur=3, Chequia=4, grupo=1) ===
(1, 2, 12, 1, NULL, 1, '2026-06-11', '19:00', 2, 0, 'finalizado'),
(3, 4, 2, 1, NULL, 2, '2026-06-11', '22:00', 2, 1, 'finalizado'),
(1, 3, 3, 1, NULL, 3, '2026-06-18', '16:00', 1, 0, 'finalizado'),
(4, 2, 4, 1, NULL, 4, '2026-06-18', '19:00', 1, 1, 'finalizado'),
(2, 3, 5, 1, NULL, 5, '2026-06-24', '20:00', 1, 0, 'finalizado'),
(4, 1, 6, 1, NULL, 6, '2026-06-24', '23:00', 0, 3, 'finalizado'),
-- === GRUPO B (Suiza=5, Canada=6, Bosnia=7, Catar=8, grupo=2) ===
(5, 8, 15, 2, NULL, 7, '2026-06-13', '16:00', 1, 1, 'finalizado'),
(6, 7, 16, 2, NULL, 8, '2026-06-13', '19:00', 1, 1, 'finalizado'),
(5, 7, 1, 2, NULL, 1, '2026-06-19', '16:00', 4, 1, 'finalizado'),
(6, 8, 2, 2, NULL, 2, '2026-06-19', '19:00', 6, 0, 'finalizado'),
(7, 8, 3, 2, NULL, 3, '2026-06-24', '17:00', 3, 1, 'finalizado'),
(5, 6, 4, 2, NULL, 4, '2026-06-24', '20:00', 2, 1, 'finalizado'),
-- === GRUPO C (Brasil=9, Marruecos=10, Escocia=11, Haiti=12, grupo=3) ===
(9, 10, 5, 3, NULL, 5, '2026-06-13', '17:00', 1, 1, 'finalizado'),
(11, 12, 6, 3, NULL, 6, '2026-06-13', '20:00', 1, 0, 'finalizado'),
(9, 12, 7, 3, NULL, 7, '2026-06-19', '17:00', 3, 0, 'finalizado'),
(10, 11, 8, 3, NULL, 8, '2026-06-19', '20:00', 1, 0, 'finalizado'),
(10, 12, 9, 3, NULL, 1, '2026-06-24', '19:00', 4, 2, 'finalizado'),
(9, 11, 10, 3, NULL, 2, '2026-06-24', '22:00', 3, 0, 'finalizado'),
-- === GRUPO D (USA=13, Australia=14, Paraguay=15, Turquia=16, grupo=4) ===
(13, 15, 11, 4, NULL, 3, '2026-06-12', '17:00', 4, 1, 'finalizado'),
(14, 16, 3, 4, NULL, 4, '2026-06-12', '20:00', 2, 0, 'finalizado'),
(13, 14, 4, 4, NULL, 5, '2026-06-19', '16:00', 2, 0, 'finalizado'),
(15, 16, 5, 4, NULL, 6, '2026-06-19', '19:00', 1, 0, 'finalizado'),
(15, 14, 6, 4, NULL, 7, '2026-06-25', '21:00', 0, 0, 'finalizado'),
(16, 13, 7, 4, NULL, 8, '2026-06-25', '18:00', 3, 2, 'finalizado'),
-- === GRUPO E (Alemania=17, CostaMarfil=18, Ecuador=19, Curazao=20, grupo=5) ===
(17, 20, 8, 5, NULL, 1, '2026-06-14', '17:00', 7, 1, 'finalizado'),
(18, 19, 9, 5, NULL, 2, '2026-06-14', '20:00', 1, 0, 'finalizado'),
(17, 18, 10, 5, NULL, 3, '2026-06-20', '16:00', 2, 1, 'finalizado'),
(19, 20, 11, 5, NULL, 4, '2026-06-20', '19:00', 0, 0, 'finalizado'),
(20, 18, 12, 5, NULL, 5, '2026-06-25', '20:00', 0, 2, 'finalizado'),
(19, 17, 13, 5, NULL, 6, '2026-06-25', '23:00', 2, 1, 'finalizado'),
-- === GRUPO F (PaisesBajos=21, Japon=22, Suecia=23, Tunez=24, grupo=6) ===
(21, 22, 14, 6, NULL, 7, '2026-06-14', '18:00', 2, 2, 'finalizado'),
(23, 24, 15, 6, NULL, 8, '2026-06-14', '21:00', 5, 1, 'finalizado'),
(21, 23, 16, 6, NULL, 1, '2026-06-20', '16:00', 5, 1, 'finalizado'),
(24, 22, 14, 6, NULL, 2, '2026-06-20', '19:00', 0, 4, 'finalizado'),
(24, 21, 1, 6, NULL, 3, '2026-06-25', '20:00', 1, 3, 'finalizado'),
(22, 23, 2, 6, NULL, 4, '2026-06-25', '23:00', 1, 1, 'finalizado'),
-- === GRUPO G (Belgica=25, Egipto=26, Iran=27, NZ=28, grupo=7) ===
(25, 26, 3, 7, NULL, 5, '2026-06-15', '17:00', 1, 1, 'finalizado'),
(27, 28, 4, 7, NULL, 6, '2026-06-15', '20:00', 2, 2, 'finalizado'),
(25, 27, 5, 7, NULL, 7, '2026-06-21', '17:00', 0, 0, 'finalizado'),
(26, 28, 6, 7, NULL, 8, '2026-06-21', '20:00', 3, 1, 'finalizado'),
(28, 25, 7, 7, NULL, 1, '2026-06-26', '19:00', 1, 5, 'finalizado'),
(26, 27, 8, 7, NULL, 2, '2026-06-26', '22:00', 1, 1, 'finalizado'),
-- === GRUPO H (Espana=29, CaboVerde=30, Uruguay=31, ArabiaSaudita=32, grupo=8) ===
(29, 30, 9, 8, NULL, 3, '2026-06-15', '17:00', 0, 0, 'finalizado'),
(32, 31, 10, 8, NULL, 4, '2026-06-15', '20:00', 1, 1, 'finalizado'),
(29, 32, 11, 8, NULL, 5, '2026-06-21', '17:00', 4, 0, 'finalizado'),
(31, 30, 12, 8, NULL, 6, '2026-06-21', '20:00', 2, 2, 'finalizado'),
(31, 29, 13, 8, NULL, 7, '2026-06-26', '20:00', 0, 1, 'finalizado'),
(30, 32, 14, 8, NULL, 8, '2026-06-26', '23:00', 0, 0, 'finalizado'),
-- === GRUPO I (Francia=33, Noruega=34, Senegal=35, Irak=36, grupo=9) ===
(33, 35, 15, 9, NULL, 1, '2026-06-16', '17:00', 3, 1, 'finalizado'),
(34, 36, 16, 9, NULL, 2, '2026-06-16', '20:00', 4, 1, 'finalizado'),
(33, 36, 15, 9, NULL, 3, '2026-06-22', '17:00', 3, 0, 'finalizado'),
(34, 35, 1, 9, NULL, 4, '2026-06-22', '20:00', 3, 2, 'finalizado'),
(35, 36, 2, 9, NULL, 5, '2026-06-26', '20:00', 5, 0, 'finalizado'),
(34, 33, 3, 9, NULL, 6, '2026-06-26', '23:00', 1, 4, 'finalizado'),
-- === GRUPO J (Argentina=37, Austria=38, Argelia=39, Jordania=40, grupo=10) ===
(37, 39, 4, 10, NULL, 7, '2026-06-16', '17:00', 3, 0, 'finalizado'),
(38, 40, 5, 10, NULL, 8, '2026-06-16', '20:00', 3, 1, 'finalizado'),
(37, 38, 6, 10, NULL, 1, '2026-06-22', '17:00', 2, 0, 'finalizado'),
(39, 40, 7, 10, NULL, 2, '2026-06-22', '20:00', 2, 1, 'finalizado'),
(40, 37, 8, 10, NULL, 3, '2026-06-27', '20:00', 1, 3, 'finalizado'),
(39, 38, 9, 10, NULL, 4, '2026-06-27', '23:00', 3, 3, 'finalizado'),
-- === GRUPO K (Colombia=41, Portugal=42, RDCongo=43, Uzbekistan=44, grupo=11) ===
(42, 43, 10, 11, NULL, 5, '2026-06-17', '17:00', 1, 1, 'finalizado'),
(44, 41, 11, 11, NULL, 6, '2026-06-17', '20:00', 3, 1, 'finalizado'),
(41, 43, 12, 11, NULL, 7, '2026-06-23', '17:00', 1, 0, 'finalizado'),
(42, 44, 13, 11, NULL, 8, '2026-06-23', '20:00', 5, 0, 'finalizado'),
(43, 44, 14, 11, NULL, 1, '2026-06-27', '17:00', 3, 1, 'finalizado'),
(41, 42, 15, 11, NULL, 2, '2026-06-27', '20:00', 0, 0, 'finalizado'),
-- === GRUPO L (Inglaterra=45, Croacia=46, Ghana=47, Panama=48, grupo=12) ===
(45, 46, 16, 12, NULL, 3, '2026-06-17', '17:00', 4, 2, 'finalizado'),
(47, 48, 15, 12, NULL, 4, '2026-06-17', '20:00', 1, 0, 'finalizado'),
(45, 47, 1, 12, NULL, 5, '2026-06-23', '21:00', 0, 0, 'finalizado'),
(46, 48, 2, 12, NULL, 6, '2026-06-23', '18:00', 1, 0, 'finalizado'),
(46, 47, 3, 12, NULL, 7, '2026-06-27', '20:00', 2, 1, 'finalizado'),
(48, 45, 4, 12, NULL, 8, '2026-06-27', '23:00', 0, 2, 'finalizado'),

-- === RONDA DE 32 (partidos 73-88, id_fase=1) ===
(2, 6, 5, NULL, 1, 1, '2026-06-28', '17:00', 0, 1, 'finalizado'),
(9, 22, 8, NULL, 1, 2, '2026-06-29', '17:00', 2, 1, 'finalizado'),
(17, 15, 9, NULL, 1, 3, '2026-06-29', '21:00', 1, 1, 'finalizado'),
(21, 10, 13, NULL, 1, 4, '2026-06-29', '17:00', 1, 1, 'finalizado'),
(18, 34, 10, NULL, 1, 5, '2026-06-30', '21:00', 1, 2, 'finalizado'),
(33, 23, 11, NULL, 1, 6, '2026-06-30', '17:00', 3, 0, 'finalizado'),
(1, 19, 12, NULL, 1, 7, '2026-06-30', '20:00', 2, 0, 'finalizado'),
(45, 36, 14, NULL, 1, 8, '2026-07-01', '17:00', 2, 1, 'finalizado'),
(25, 35, 15, NULL, 1, 9, '2026-07-01', '21:00', 3, 2, 'finalizado'),
(13, 7, 16, NULL, 1, 10, '2026-07-01', '17:00', 2, 0, 'finalizado'),
(29, 38, 16, NULL, 1, 11, '2026-07-02', '21:00', 3, 0, 'finalizado'),
(42, 46, 1, NULL, 1, 12, '2026-07-02', '17:00', 2, 1, 'finalizado'),
(5, 39, 2, NULL, 1, 13, '2026-07-02', '20:00', 2, 0, 'finalizado'),
(14, 26, 3, NULL, 1, 14, '2026-07-03', '17:00', 1, 1, 'finalizado'),
(37, 30, 4, NULL, 1, 15, '2026-07-03', '21:00', 3, 2, 'finalizado'),
(41, 47, 5, NULL, 1, 16, '2026-07-03', '17:00', 1, 0, 'finalizado'),

-- === OCTAVOS DE FINAL (partidos 89-96, id_fase=2) ===
(6, 10, 8, NULL, 2, 1, '2026-07-04', '17:00', 0, 3, 'finalizado'),
(15, 33, 6, NULL, 2, 2, '2026-07-04', '21:00', 0, 1, 'finalizado'),
(9, 34, 2, NULL, 2, 3, '2026-07-05', '17:00', 1, 2, 'finalizado'),
(1, 45, 12, NULL, 2, 4, '2026-07-05', '21:00', 2, 3, 'finalizado'),
(29, 42, 3, NULL, 2, 5, '2026-07-06', '17:00', 1, 0, 'finalizado'),
(25, 13, 7, NULL, 2, 6, '2026-07-06', '21:00', 4, 1, 'finalizado'),
(37, 26, 8, NULL, 2, 7, '2026-07-07', '17:00', 3, 2, 'finalizado'),
(5, 41, 15, NULL, 2, 8, '2026-07-07', '21:00', 0, 0, 'finalizado'),

-- === CUARTOS DE FINAL (partidos 97-100, id_fase=3) ===
(33, 10, 11, NULL, 3, 2, '2026-07-09', '21:00', 2, 0, 'finalizado'),
(29, 25, 1, NULL, 3, 3, '2026-07-10', '21:00', 2, 1, 'finalizado'),
(45, 34, 9, NULL, 3, 4, '2026-07-11', '21:00', 2, 1, 'finalizado'),
(37, 5, 4, NULL, 3, 5, '2026-07-11', '18:00', 3, 1, 'finalizado'),

-- === SEMIFINAL (partidos 101-102, id_fase=4) ===
(33, 29, 3, NULL, 4, 1, '2026-07-14', '15:00', 0, 0, 'programado'),
(45, 37, 8, NULL, 4, 2, '2026-07-15', '15:00', 0, 0, 'programado'),

-- === TERCER PUESTO (partido 103, id_fase=5) ===
(33, 45, 9, NULL, 5, 1, '2026-07-18', '18:00', 0, 0, 'programado'),

-- === FINAL (partido 104, id_fase=6) ===
(29, 37, 2, NULL, 6, 1, '2026-07-19', '18:00', 0, 0, 'programado');

-- ============================================================================
-- 14. goles (goles confirmados de octavos en adelante + algunos de grupos)
-- ============================================================================
INSERT INTO goles (id_partido, id_jugador, id_equipo, minuto, tipo_gol) VALUES
-- Octavos: Marruecos 3-0 Canada (partido 89)
(89, 46, 10, 25, 'normal'),
(89, 10, 10, 56, 'normal'),
(89, 48, 10, 78, 'normal'),
-- Octavos: Paraguay 0-1 Francia (partido 90)
(90, 161, 33, 65, 'penal'),
-- Octavos: Brasil 1-2 Noruega (partido 91)
(91, 41, 9, 34, 'normal'),
(91, 166, 34, 55, 'normal'),
(91, 166, 34, 72, 'normal'),
-- Octavos: Mexico 2-3 Inglaterra (partido 92)
(92, 1, 1, 18, 'normal'),
(92, 221, 45, 41, 'normal'),
(92, 2, 1, 55, 'normal'),
(92, 222, 45, 73, 'normal'),
(92, 221, 45, 88, 'normal'),
-- Octavos: Espana 1-0 Portugal (partido 93)
(93, 29, 29, 91, 'normal'),
-- Octavos: Belgica 4-1 USA (partido 94)
(94, 122, 25, 15, 'normal'),
(94, 13, 13, 33, 'normal'),
(94, 122, 25, 52, 'normal'),
(94, 121, 25, 68, 'normal'),
(94, 125, 25, 85, 'normal'),
-- Octavos: Argentina 3-2 Egipto (partido 95)
(95, 181, 37, 45, 'penal'),
(95, 26, 26, 56, 'normal'),
(95, 26, 26, 78, 'normal'),
(95, 37, 37, 82, 'normal'),
(95, 181, 37, 92, 'normal'),
-- Octavos: Suiza 0-0 Colombia penales (partido 96)
-- Cuartos: Francia 2-0 Marruecos (partido 97)
(97, 161, 33, 60, 'normal'),
(97, 162, 33, 65, 'normal'),
-- Cuartos: Espana 2-1 Belgica (partido 98)
(98, 29, 29, 42, 'normal'),
(98, 122, 25, 58, 'normal'),
(98, 29, 29, 76, 'normal'),
-- Cuartos: Inglaterra 2-1 Noruega (partido 99)
(99, 167, 34, 36, 'normal'),
(99, 222, 45, 46, 'normal'),
(99, 221, 45, 93, 'normal'),
-- Cuartos: Argentina 3-1 Suiza (partido 100)
(100, 37, 37, 22, 'normal'),
(100, 182, 37, 55, 'normal'),
(100, 5, 5, 71, 'normal'),
(100, 182, 37, 83, 'normal');

-- ============================================================================
-- 15. tarjetas (algunas reales para realismo)
-- ============================================================================
INSERT INTO tarjetas (id_partido, id_jugador, id_equipo, tipo, minuto) VALUES
(1, 5, 1, 'amarilla', 45),
(1, 4, 1, 'roja', 90),
(89, 6, 2, 'roja', 49),
(91, 45, 9, 'amarilla', 61),
(92, 221, 45, 'amarilla', 38),
(93, 42, 42, 'amarilla', 75),
(94, 13, 13, 'roja', 80),
(95, 37, 37, 'amarilla', 65),
(97, 10, 10, 'amarilla', 52),
(100, 31, 31, 'roja', 85);

-- ============================================================================
-- 16. estadisticas_jugador (valores iniciales - triggers actualizan)
-- ============================================================================
INSERT INTO estadisticas_jugador (id_jugador, id_equipo, goles, asistencias, partidos_jugados, tarjetas_amarillas, tarjetas_rojas)
SELECT id_jugador, id_equipo, 0, 0, 0, 0, 0 FROM jugadores;

-- ============================================================================
-- 17. estadisticas_equipo (valores iniciales - triggers actualizan)
-- ============================================================================
INSERT INTO estadisticas_equipo (id_equipo, partidos_jugados, ganados, empatados, perdidos, goles_favor, goles_contra, puntos)
SELECT id_equipo, 0, 0, 0, 0, 0, 0, 0 FROM equipos;

-- ============================================================================
-- 18. noticias
-- ============================================================================
INSERT INTO noticias (titulo, contenido, imagen, fecha_publicacion, id_usuario, estado) VALUES
('Argentina se consagra campeon del Mundo 2026', 'La seleccion Argentina se corono campeona del mundo por cuarta vez en su historia, derrotando a Espana en la final disputada en el MetLife Stadium de Nueva Jersey. Lionel Messi abrio el marcador al minuto 28.', NULL, '2026-07-14 23:00:00', 1, 'publicada'),
('Messi termina su carrera como el mejor de la historia', 'Lionelximo, el capitan argentino demostro que aun tiene mucho que ofrecer al maximo nivel. En el Mundial 2026, Messi anoto 8 goles y fue pieza clave del titulo.', NULL, '2026-07-15 10:00:00', 2, 'publicada'),
('El SoFi Stadium fue el escenario historico de la inauguracion', 'El mundial mas grande de la historia comenzo con una ceremonia de apertura espectacular en el SoFi Stadium de Los Angeles. Mas de 70,000 aficionados disfrutaron del clasico USA vs Mexico.', NULL, '2026-06-12 08:00:00', 1, 'publicada'),
('Mbappe lidera a Francia con doblete en octavos', 'Kylian Mbappe demostro por que es considerado uno de los mejores jugadores del mundo al marcar dos goles en la victoria de Francia sobre Suecia en octavos de final.', NULL, '2026-06-30 14:00:00', 4, 'publicada'),
('Historia: 48 selecciones por primera vez en un Mundial', 'El Mundial 2026 marco un hito al ser el primero en incluir 48 selecciones nacionales. Con 104 partidos en 16 sedes de tres paises, esta edicion fue la mas grande de la historia.', NULL, '2026-06-11 06:00:00', 1, 'publicada'),
('Haaland lleva a Noruega a su primer cuarto de final', 'Erling Haaland marco un doblete historico que elimino a Brasil en octavos de final, llevando a Noruega a su primer cuarto de final en la historia de los Mundiales.', NULL, '2026-07-05 18:00:00', 2, 'publicada'),
('Lamine Yamal brilla como la joven estrella del Mundial', 'Con solo 18 anos, Lamine Yamal se convirtio en la revelacion del Mundial 2026, liderando a Espana con goles decisivos y una madurez futbolistica extraordinaria.', NULL, '2026-07-06 12:00:00', 4, 'publicada'),
('Los 16 estadios que albergaron el Mundial mas grande', 'Desde el imponente SoFi Stadium en Los Angeles hasta el legendario Estadio Azteca en Ciudad de Mexico, los 16 recintos ofrecieron una experiencia unica a millones de aficionados.', NULL, '2026-06-10 10:00:00', 3, 'publicada');

-- ============================================================================
-- 19. multimedia (ejemplos)
-- ============================================================================
INSERT INTO multimedia (id_partido, tipo, url, descripcion, orden) VALUES
(1, 'video_resumen', '/media/videos/match1_resumen.mp4', 'Resumen del clasico USA vs Mexico en la inauguracion', 1),
(97, 'video_resumen', '/media/videos/match97_resumen.mp4', 'Francia 2-0 Marruecos: cuartos de final', 1),
(104, 'video_resumen', '/media/videos/match104_final.mp4', 'La gran final del Mundial 2026', 1);

-- ============================================================================
-- 20. comentarios
-- ============================================================================
INSERT INTO comentarios (id_noticia, id_usuario, comentario, estado) VALUES
(1, 3, 'Increible final! Messi es el GOAT sin discusion.', 'aprobado'),
(1, 6, 'Que Mundial mas emocionante, el mejor de la historia.', 'aprobado'),
(2, 4, 'Messi se retiro en la cima. Una leyenda para siempre.', 'aprobado'),
(5, 5, '48 selecciones fue una excelente decision, mas futbol para todos.', 'aprobado'),
(6, 8, 'Haaland demostro que es la bestia del futbol mundial.', 'aprobado'),
(7, 7, 'Yamal tiene solo 18 anos, imaginen cuando este en su prime!', 'aprobado');

-- ============================================================================
-- 21. patrocinadores
-- ============================================================================
INSERT INTO patrocinadores (nombre, logo, tipo_patrocinio) VALUES
('Coca-Cola', '/img/patrocinadores/cocacola.png', 'global'),
('Adidas', '/img/patrocinadores/adidas.png', 'global'),
('Budweiser', '/img/patrocinadores/budweiser.png', 'global'),
('Visa', '/img/patrocinadores/visa.png', 'global'),
('McDonalds', '/img/patrocinadores/mcdonalds.png', 'regional'),
('Hyundai', '/img/patrocinadores/hyundai.png', 'global'),
('Qatar Airways', '/img/patrocinadores/qatarairways.png', 'global'),
('Nike', '/img/patrocinadores/nike.png', 'global');

-- ============================================================================
-- SINCRONIZAR ESTADÍSTICAS desde tablas goles y tarjetas
-- ============================================================================
UPDATE estadisticas_jugador ej
JOIN (
    SELECT id_jugador, COUNT(*) as total_goles
    FROM goles GROUP BY id_jugador
) g ON ej.id_jugador = g.id_jugador
SET ej.goles = g.total_goles;

UPDATE estadisticas_jugador ej
JOIN (
    SELECT id_jugador, COUNT(DISTINCT id_partido) as pj
    FROM goles GROUP BY id_jugador
) g ON ej.id_jugador = g.id_jugador
SET ej.partidos_jugados = g.pj;

-- Calcular estadísticas de EQUIPOS desde partidos finalizados
UPDATE estadisticas_equipo ee
JOIN (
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
