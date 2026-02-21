<?php

class Router {
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void {
        $this->addRoute('GET', $path, $controller, $method);
    }

    public function post(string $path, string $controller, string $method): void {
        $this->addRoute('POST', $path, $controller, $method);
    }

    private function addRoute(string $httpMethod, string $path, string $controller, string $method): void {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        $this->routes[] = [
            'httpMethod' => $httpMethod,
            'pattern'    => $pattern,
            'controller' => $controller,
            'method'     => $method,
        ];
    }

    public function dispatch(string $uri, string $httpMethod): void {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['httpMethod'] !== $httpMethod) continue;

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $controllerName = $route['controller'];
                $methodName = $route['method'];

                $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';
                if (!file_exists($controllerFile)) {
                    $this->notFound();
                    return;
                }

                require_once $controllerFile;
                $parts = explode('/', $controllerName);
                $className = end($parts);
                $controller = new $className();

                if (!method_exists($controller, $methodName)) {
                    $this->notFound();
                    return;
                }

                call_user_func_array([$controller, $methodName], $params);
                return;
            }
        }

        $this->notFound();
    }

    private function notFound(): void {
        http_response_code(404);
        require VIEWS_PATH . '/layouts/header.php';
        echo '<main class="container py-5 text-center">';
        echo '<h1 class="display-4 mb-3">404</h1>';
        echo '<p class="lead text-muted">Page introuvable</p>';
        echo '<a href="' . url('/') . '" class="btn btn-gold mt-3">Retour à l\'accueil</a>';
        echo '</main>';
        require VIEWS_PATH . '/layouts/footer.php';
    }
}
