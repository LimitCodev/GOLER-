<?php
class EstadisticaController extends Controller {
    public function index() {
        $jugadorModel = new EstadisticaJugador();
        $equipoModel = new EstadisticaEquipo();
        $grupoModel = new Grupo();

        $this->view('estadisticas/index', [
            'titulo' => 'Estadísticas | GOLERO',
            'goleadores' => $jugadorModel->getRankingGoleadores(20),
            'grupos' => $grupoModel->getConEquipos(),
            'totalGoles' => $this->db->count('goles'),
            'totalPartidos' => $this->db->count('partidos'),
        ]);
    }
}
