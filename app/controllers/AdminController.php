<?php
class AdminController extends Controller {
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index() {
        $this->viewAdmin('admin/index', [
            'titulo' => 'Panel Administrativo | GOLERO',
            'stats' => [
                'equipos' => $this->db->count('equipos'),
                'jugadores' => $this->db->count('jugadores'),
                'partidos' => $this->db->count('partidos'),
                'goles' => $this->db->count('goles'),
                'noticias' => $this->db->count('noticias'),
                'usuarios' => $this->db->count('usuarios'),
            ],
            'ultimosPartidos' => (new Partido())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function partidos() {
        $model = new Partido();
        $this->viewAdmin('admin/partidos', [
            'titulo' => 'Gestionar Partidos | GOLERO',
            'partidos' => $model->getAll(),
            'equipos' => (new Equipo())->getAll(),
            'estadios' => (new Estadio())->getAll(),
            'grupos' => (new Grupo())->getAll(),
            'fases' => (new FaseEliminatoria())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarPartido() {
        $this->requireCsrf();
        $model = new Partido();
        $data = [
            'id_equipo_local' => $this->getPost('id_equipo_local'),
            'id_equipo_visitante' => $this->getPost('id_equipo_visitante'),
            'id_estadio' => $this->getPost('id_estadio'),
            'id_grupo' => $this->getPost('id_grupo') ?: null,
            'id_fase' => $this->getPost('id_fase') ?: null,
            'fecha' => $this->getPost('fecha'),
            'hora' => $this->getPost('hora'),
            'marcador_local' => $this->getPost('marcador_local') ?: 0,
            'marcador_visitante' => $this->getPost('marcador_visitante') ?: 0,
            'estado' => $this->getPost('estado'),
        ];

        $id = $this->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $this->setFlash('success', 'Partido actualizado correctamente');
        } else {
            $model->create($data);
            $this->setFlash('success', 'Partido creado correctamente');
        }
        redirect('/admin/partidos');
    }

    public function equipos() {
        $model = new Equipo();
        $this->viewAdmin('admin/equipos', [
            'titulo' => 'Gestionar Equipos | GOLERO',
            'equipos' => $model->getAll(),
            'paises' => (new Pais())->getAll(),
            'entrenadores' => (new Entrenador())->getAll(),
            'grupos' => (new Grupo())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarEquipo() {
        $this->requireCsrf();
        $model = new Equipo();
        $data = [
            'id_pais' => $this->getPost('id_pais'),
            'nombre' => $this->getPost('nombre'),
            'id_entrenador' => $this->getPost('id_entrenador') ?: null,
            'id_grupo' => $this->getPost('id_grupo') ?: null,
            'ranking_fifa' => $this->getPost('ranking_fifa') ?: null,
            'logo' => $this->getPost('logo') ?: null,
        ];

        $id = $this->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $this->setFlash('success', 'Equipo actualizado');
        } else {
            $model->create($data);
            $this->setFlash('success', 'Equipo creado');
        }
        redirect('/admin/equipos');
    }

    public function jugadores() {
        $this->viewAdmin('admin/jugadores', [
            'titulo' => 'Gestionar Jugadores | GOLERO',
            'jugadores' => (new Jugador())->getAll(),
            'equipos' => (new Equipo())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarJugador() {
        $this->requireCsrf();
        $model = new Jugador();
        $data = [
            'id_equipo' => $this->getPost('id_equipo'),
            'nombre' => $this->getPost('nombre'),
            'dorsal' => $this->getPost('dorsal'),
            'posicion' => $this->getPost('posicion'),
            'fecha_nacimiento' => $this->getPost('fecha_nacimiento') ?: null,
            'foto' => $this->getPost('foto') ?: null,
        ];

        $id = $this->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $this->setFlash('success', 'Jugador actualizado');
        } else {
            $model->create($data);
            $this->setFlash('success', 'Jugador creado');
        }
        redirect('/admin/jugadores');
    }

    public function noticias() {
        $this->viewAdmin('admin/noticias', [
            'titulo' => 'Gestionar Noticias | GOLERO',
            'noticias' => (new Noticia())->getAll(),
            'usuarios' => (new Usuario())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarNoticia() {
        $this->requireCsrf();
        $model = new Noticia();
        $data = [
            'titulo' => $this->getPost('titulo'),
            'contenido' => $this->getPost('contenido'),
            'imagen' => $this->getPost('imagen') ?: null,
            'fecha_publicacion' => date('Y-m-d H:i:s'),
            'id_usuario' => $_SESSION['user_id'] ?? 1,
        ];

        $id = $this->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $this->setFlash('success', 'Noticia actualizada');
        } else {
            $model->create($data);
            $this->setFlash('success', 'Noticia creada');
        }
        redirect('/admin/noticias');
    }

    public function usuarios() {
        $this->viewAdmin('admin/usuarios', [
            'titulo' => 'Gestionar Usuarios | GOLERO',
            'usuarios' => (new Usuario())->getAll(),
            'roles' => (new Rol())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarUsuario() {
        $this->requireCsrf();
        $model = new Usuario();
        $data = [
            'nombre' => $this->getPost('nombre'),
            'email' => $this->getPost('email'),
            'password' => password_hash($this->getPost('password'), PASSWORD_DEFAULT),
            'id_rol' => $this->getPost('id_rol'),
            'foto' => $this->getPost('foto') ?: null,
        ];

        $id = $this->getPost('id');
        if ($id) {
            if (empty($data['password'])) {
                unset($data['password']);
            }
            $model->update($id, $data);
            $this->setFlash('success', 'Usuario actualizado');
        } else {
            $model->create($data);
            $this->setFlash('success', 'Usuario creado');
        }
        redirect('/admin/usuarios');
    }

    public function registrarGol() {
        $this->viewAdmin('admin/gol', [
            'titulo' => 'Registrar Gol | GOLERO',
            'partidos' => (new Partido())->getAll(),
            'jugadores' => (new Jugador())->getAll(),
            'equipos' => (new Equipo())->getAll(),
            'goles' => (new Gol())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarGol() {
        $this->requireCsrf();
        $model = new Gol();
        $data = [
            'id_partido' => $this->getPost('id_partido'),
            'id_jugador' => $this->getPost('id_jugador'),
            'id_equipo' => $this->getPost('id_equipo'),
            'minuto' => $this->getPost('minuto'),
            'tipo_gol' => $this->getPost('tipo_gol') ?: 'normal',
        ];
        $model->create($data);
        $this->setFlash('success', 'Gol registrado. El marcador se actualizó automáticamente (trigger).');
        redirect('/admin/gol');
    }

    public function multimedia() {
        $this->viewAdmin('admin/multimedia', [
            'titulo' => 'Gestionar Multimedia | GOLERO',
            'multimedia' => (new Multimedia())->getAll(),
            'partidos' => (new Partido())->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function guardarMultimedia() {
        $this->requireCsrf();
        $model = new Multimedia();
        $data = [
            'id_partido' => $this->getPost('id_partido') ?: null,
            'tipo' => $this->getPost('tipo'),
            'url' => $this->getPost('url'),
            'descripcion' => $this->getPost('descripcion') ?: null,
        ];
        $model->create($data);
        $this->setFlash('success', 'Elemento multimedia agregado');
        redirect('/admin/multimedia');
    }
}
