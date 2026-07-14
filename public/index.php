<?php
/**
 * Front Controller - Punto de entrada principal
 * GOLERO | Sistema Web Mundial de Fútbol 2026
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/Controller.php';
require_once BASE_PATH . '/app/core/Router.php';

// Cargar controladores
require_once BASE_PATH . '/app/controllers/HomeController.php';
require_once BASE_PATH . '/app/controllers/PartidoController.php';
require_once BASE_PATH . '/app/controllers/EquipoController.php';
require_once BASE_PATH . '/app/controllers/JugadorController.php';
require_once BASE_PATH . '/app/controllers/EstadisticaController.php';
require_once BASE_PATH . '/app/controllers/NoticiaController.php';
require_once BASE_PATH . '/app/controllers/UsuarioController.php';
require_once BASE_PATH . '/app/controllers/AdminController.php';

// Cargar modelos
require_once BASE_PATH . '/app/models/Pais.php';
require_once BASE_PATH . '/app/models/Estadio.php';
require_once BASE_PATH . '/app/models/Sede.php';
require_once BASE_PATH . '/app/models/Entrenador.php';
require_once BASE_PATH . '/app/models/Equipo.php';
require_once BASE_PATH . '/app/models/Jugador.php';
require_once BASE_PATH . '/app/models/Grupo.php';
require_once BASE_PATH . '/app/models/FaseEliminatoria.php';
require_once BASE_PATH . '/app/models/Partido.php';
require_once BASE_PATH . '/app/models/Gol.php';
require_once BASE_PATH . '/app/models/Tarjeta.php';
require_once BASE_PATH . '/app/models/Arbitro.php';
require_once BASE_PATH . '/app/models/EstadisticaJugador.php';
require_once BASE_PATH . '/app/models/EstadisticaEquipo.php';
require_once BASE_PATH . '/app/models/Multimedia.php';
require_once BASE_PATH . '/app/models/Noticia.php';
require_once BASE_PATH . '/app/models/Usuario.php';
require_once BASE_PATH . '/app/models/Rol.php';
require_once BASE_PATH . '/app/models/Comentario.php';
require_once BASE_PATH . '/app/models/Patrocinador.php';

$router = new Router();

// Rutas públicas
$router->get('/', [HomeController::class, 'index']);
$router->get('/partidos', [PartidoController::class, 'index']);
$router->get('/partidos/{id}', [PartidoController::class, 'detalle']);
$router->get('/equipos', [EquipoController::class, 'index']);
$router->get('/equipos/{id}', [EquipoController::class, 'detalle']);
$router->get('/jugadores', [JugadorController::class, 'index']);
$router->get('/jugadores/{id}', [JugadorController::class, 'detalle']);
$router->get('/estadisticas', [EstadisticaController::class, 'index']);
$router->get('/noticias', [NoticiaController::class, 'index']);
$router->get('/noticias/{id}', [NoticiaController::class, 'detalle']);

// Auth
$router->get('/auth/login', [UsuarioController::class, 'loginForm']);
$router->post('/auth/login', [UsuarioController::class, 'login']);
$router->get('/auth/logout', [UsuarioController::class, 'logout']);

// Admin
$router->get('/admin', [AdminController::class, 'index']);
$router->get('/admin/partidos', [AdminController::class, 'partidos']);
$router->post('/admin/partidos/guardar', [AdminController::class, 'guardarPartido']);
$router->get('/admin/equipos', [AdminController::class, 'equipos']);
$router->post('/admin/equipos/guardar', [AdminController::class, 'guardarEquipo']);
$router->get('/admin/jugadores', [AdminController::class, 'jugadores']);
$router->post('/admin/jugadores/guardar', [AdminController::class, 'guardarJugador']);
$router->get('/admin/noticias', [AdminController::class, 'noticias']);
$router->post('/admin/noticias/guardar', [AdminController::class, 'guardarNoticia']);
$router->get('/admin/usuarios', [AdminController::class, 'usuarios']);
$router->post('/admin/usuarios/guardar', [AdminController::class, 'guardarUsuario']);
$router->get('/admin/gol', [AdminController::class, 'registrarGol']);
$router->post('/admin/gol/guardar', [AdminController::class, 'guardarGol']);
$router->get('/admin/multimedia', [AdminController::class, 'multimedia']);
$router->post('/admin/multimedia/guardar', [AdminController::class, 'guardarMultimedia']);

$router->dispatch();
