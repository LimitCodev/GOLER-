<?php
class UsuarioController extends Controller {
    public function loginForm() {
        $this->view('auth/login', [
            'titulo' => 'Iniciar Sesión | GOLERO',
            'flash' => $this->getFlash(),
        ]);
    }

    public function login() {
        $this->requireCsrf();
        $email = $this->getPost('email');
        $pass = $this->getPost('password');

        $model = new Usuario();
        $user = $model->autenticar($email, $pass);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id_usuario'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol_nombre'] ?? 'invitado';
            $_SESSION['created_at'] = time();
            $this->setFlash('success', 'Bienvenido, ' . $user['nombre']);
            redirect('/admin');
        } else {
            $this->setFlash('error', 'Credenciales incorrectas');
            redirect('/auth/login');
        }
    }

    public function logout() {
        session_destroy();
        redirect('/');
    }
}
