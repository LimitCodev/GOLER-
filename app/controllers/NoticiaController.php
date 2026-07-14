<?php
class NoticiaController extends Controller {
    public function index() {
        $model = new Noticia();
        $this->view('noticias/index', [
            'titulo' => 'Noticias | GOLERO',
            'noticias' => $model->getAll(),
        ]);
    }

    public function detalle($id) {
        $model = new Noticia();
        $detalle = $model->getDetallada($id);
        if (!$detalle) {
            http_response_code(404);
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }
        $this->view('noticias/detalle', [
            'titulo' => $detalle['titulo'] . ' | GOLERO',
            'noticia' => $detalle,
        ]);
    }
}
