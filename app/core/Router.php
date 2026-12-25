<?php
class Router
{
    private array $routes = [];
    public function add(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes[] = ['method'=>strtoupper($method), 'pattern'=>$pattern, 'controller'=>$controller, 'action'=>$action];
    }
    public function dispatch(string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (preg_match('#^' . $route['pattern'] . '$#', $path, $m)) {
                array_shift($m);
                $class = $route['controller'] . 'Controller';
                $file = dirname(__DIR__) . '/controllers/' . $class . '.php';
                if (!is_file($file)) throw new RuntimeException('Controller not found');
                require_once $file;
                $controller = new $class();
                call_user_func_array([$controller, $route['action']], $m);
                return;
            }
        }
        http_response_code(404);
        View::render('errors/404', ['title'=>'Страница не найдена']);
    }
}
