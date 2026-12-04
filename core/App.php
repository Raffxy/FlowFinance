<?php

/**
 * FlowFinance Core - Application Bootstrap
 */

class App
{
    private Router $router;

    public function __construct()
    {
        $config        = require __DIR__ . '/../config/app.php';
        date_default_timezone_set($config['timezone']);

        // Define base URL constant
        define('BASE_URL', $config['url']);
        define('APP_NAME', $config['name']);
        define('APP_DEBUG', $config['debug']);

        // Storage paths
        define('STORAGE_PATH', realpath(__DIR__ . '/../storage'));
        define('PUBLIC_PATH', realpath(__DIR__ . '/../public'));

        // Start session
        Session::start();

        // Initialize router - extract subfolder from URL
        $urlParts   = parse_url($config['url']);
        $basePath   = $urlParts['path'] ?? '';
        $this->router = new Router($basePath);
    }

    public function getRouter(): Router
    {
        return $this->router;
    }

    public function run(): void
    {
        try {
            $this->router->dispatch();
        } catch (Throwable $e) {
            if (APP_DEBUG) {
                http_response_code(500);
                echo "<pre style='background:#1e293b;color:#f87171;padding:20px;border-radius:8px;'>";
                echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "\n\n";
                echo "<strong>File:</strong> " . $e->getFile() . " (Line " . $e->getLine() . ")\n\n";
                echo "<strong>Stack Trace:</strong>\n" . $e->getTraceAsString();
                echo "</pre>";
            } else {
                http_response_code(500);
                require __DIR__ . '/../app/views/errors/500.php';
            }
        }
    }
}
