<?php
class EquipoController extends Controller {
    public function index() {
        $model = new Equipo();
        $grupoModel = new Grupo();
        $this->view('equipos/index', [
            'titulo' => 'Equipos | GOLERO',
            'equipos' => $model->getAll(),
            'grupos' => $grupoModel->getConEquipos(),
        ]);
    }

    public function detalle($id) {
        $model = new Equipo();
        $detalle = $model->getDetallado($id);
        if (!$detalle) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }
        $this->view('equipos/detalle', [
            'titulo' => $detalle['nombre'] . ' | GOLERO',
            'equipo' => $detalle,
        ]);
    }
}
