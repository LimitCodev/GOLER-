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
            'confederaciones' => $this->db->fetchAll(
                "SELECT confederacion as nombre, COUNT(*) as total
                 FROM goles g
                 JOIN equipos e ON g.id_equipo = e.id_equipo
                 JOIN paises p ON e.id_pais = p.id_pais
                 GROUP BY confederacion
                 ORDER BY total DESC"
            ),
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
