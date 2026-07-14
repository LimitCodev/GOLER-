<?php
class JugadorController extends Controller {
    public function index() {
        $model = new Jugador();
        $this->view('jugadores/index', [
            'titulo' => 'Jugadores | GOLERO',
            'jugadores' => $model->getAll(),
        ]);
    }

    public function detalle($id) {
        $model = new Jugador();
        $detalle = $model->getDetallado($id);
        if (!$detalle) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }
        $this->view('jugadores/detalle', [
            'titulo' => $detalle['nombre'] . ' | GOLERO',
            'jugador' => $detalle,
        ]);
    }
}
