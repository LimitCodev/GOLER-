<?php
class PartidoController extends Controller {
    public function index() {
        $model = new Partido();
        $faseModel = new FaseEliminatoria();
        $this->view('partidos/index', [
            'titulo' => 'Partidos | GOLERO',
            'partidos' => $model->getAll(),
            'enVivo' => $model->getEnVivo(),
            'fases' => $faseModel->getAll(),
        ]);
    }

    public function detalle($id) {
        $model = new Partido();
        $detalle = $model->getDetalle($id);
        if (!$detalle) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }
        $this->view('partidos/detalle', [
            'titulo' => 'Partido | GOLERO',
            'partido' => $detalle,
        ]);
    }
}
