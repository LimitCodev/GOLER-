<?php
/**
 * Controlador base - todas las clases controlador heredan de esta
 */
class Controller {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    protected function view($viewPath, $data = []) {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $viewPath . '.php';
        
        if (!file_exists($viewFile)) {
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }

        require BASE_PATH . '/app/views/layout/header.php';
        require $viewFile;
        require BASE_PATH . '/app/views/layout/footer.php';
    }

    protected function viewAdmin($viewPath, $data = []) {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $viewPath . '.php';
        
        if (!file_exists($viewFile)) {
            require BASE_PATH . '/app/views/errors/404.php';
            return;
        }

        require BASE_PATH . '/app/views/admin/layout/header.php';
        require $viewFile;
        require BASE_PATH . '/app/views/admin/layout/footer.php';
    }

    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            redirect('/auth/login');
        }
    }

    protected function requireAdmin() {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            redirect('/');
        }
    }

    protected function getPost($key = null, $default = null) {
        if ($key === null) return $_POST;
        return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
    }

    protected function getQuery($key = null, $default = null) {
        if ($key === null) return $_GET;
        return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
    }

    protected function setFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    protected function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function csrfField(): string {
        return '<input type="hidden" name="_token" value="' . $this->csrfToken() . '">';
    }

    protected function verifyCsrf(): bool {
        $token = $_POST['_token'] ?? '';
        return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    protected function requireCsrf() {
        if (!$this->verifyCsrf()) {
            http_response_code(403);
            die('Token CSRF inválido. Vuelve e intenta de nuevo.');
        }
    }
}
