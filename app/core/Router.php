<?php
/**
 * Router simple para MVC
 */
class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remover BASE_URL del path
        $basePath = rtrim(str_replace('/public', '', BASE_URL), '/');
        $uri = str_replace($basePath, '', $uri);
        $uri = '/' . trim($uri, '/');

        // Buscar ruta exacta
        if (isset($this->routes[$method][$uri])) {
            return $this->call($this->routes[$method][$uri]);
        }

        // Buscar rutas con parámetros
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->call($handler, $params);
            }
        }

        // 404
        http_response_code(404);
        require BASE_PATH . '/app/views/errors/404.php';
    }

    private function call($handler, $params = []) {
        if (is_array($handler)) {
            $controller = new $handler[0]();
            $method = $handler[1];
            return call_user_func_array([$controller, $method], $params);
        }
        return call_user_func_array($handler, $params);
    }
}
