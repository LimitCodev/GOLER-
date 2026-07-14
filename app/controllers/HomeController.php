<?php
class HomeController extends Controller {
    public function index() {
        $partidoModel = new Partido();
        $equipoModel = new Equipo();
        $noticiaModel = new Noticia();
        $estadisticaModel = new EstadisticaJugador();
        $estadisticaEquipo = new EstadisticaEquipo();

        $data = [
            'titulo' => 'GOLERO | Copa del Mundo 2026',
            'partidosEnVivo' => $partidoModel->getEnVivo(),
            'proximosPartidos' => $partidoModel->getProximos(),
            'noticiasRecientes' => $noticiaModel->getRecientes(4),
            'goleadores' => $estadisticaModel->getRankingGoleadores(8),
            'equiposDestacados' => $equipoModel->getAll(),
            'estadisticasEquipos' => $estadisticaEquipo->getAll(),
            'stats' => [
                'totalEquipos' => $this->db->count('equipos'),
                'totalPartidos' => $this->db->count('partidos'),
                'totalJugadores' => $this->db->count('jugadores'),
                'totalGoles' => $this->db->count('goles'),
            ]
        ];

        $this->view('home/index', $data);
    }
}
