<?php

/**
 * FlowFinance Core - Router
 */

class Router
{
    private array $routes = [];
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    /**
     * Register GET route
     */
    public function get(string $path, string|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Register POST route
     */
    public function post(string $path, string|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Register GET and POST
     */
    public function any(string $path, string|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, string|callable $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    /**
     * Dispatch the request
     */
    public function dispatch(): void
    {
        $method     = strtoupper($_SERVER['REQUEST_METHOD']);
        $uri        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri        = str_replace($this->basePath, '', $uri);
        $uri        = '/' . trim($uri, '/');
        if ($uri === '') $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = $this->buildPattern($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $params = array_values($matches);
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        // 404
        http_response_code(404);
        require __DIR__ . '/../app/views/errors/404.php';
    }

    /**
     * Convert route path to regex pattern
     */
    private function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * Call route handler
     */
    private function callHandler(string|callable $handler, array $params): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        // Format: 'ControllerClass@method'
        [$class, $method] = explode('@', $handler);
        $controllerFile   = __DIR__ . "/../app/controllers/{$class}.php";

        if (!file_exists($controllerFile)) {
            throw new RuntimeException("Controller not found: {$class}");
        }

        require_once $controllerFile;
        $controller = new $class();
        call_user_func_array([$controller, $method], $params);
    }
}
