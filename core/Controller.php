<?php

/**
 * FlowFinance Core - Base Controller
 */

abstract class Controller
{
    protected array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
    }

    /**
     * Render a view file
     */
    protected function view(string $path, array $data = [], string $layout = 'app'): void
    {
        extract($data);
        $config   = $this->config;
        $viewFile = __DIR__ . "/../app/views/{$path}.php";
        $layoutFile = __DIR__ . "/../app/views/layouts/{$layout}.php";

        if (!file_exists($viewFile)) {
            http_response_code(404);
            die("View not found: {$path}");
        }

        // Buffer view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render layout with content
        require $layoutFile;
    }

    /**
     * Return JSON response
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Return success JSON
     */
    protected function success(string $message = 'Success', array $data = []): void
    {
        $this->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    /**
     * Return error JSON
     */
    protected function error(string $message = 'Error', int $status = 400, array $data = []): void
    {
        $this->json(['success' => false, 'message' => $message, 'data' => $data], $status);
    }

    /**
     * Redirect to URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf(): void
    {
        $token    = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $expected = Session::get('csrf_token');
        if (!$token || !hash_equals($expected, $token)) {
            $this->error('Invalid CSRF token', 403);
        }
    }

    /**
     * Require authenticated user
     */
    protected function requireAuth(): array
    {
        $user = Session::get('user');
        if (!$user) {
            if ($this->isAjax()) {
                $this->error('Unauthenticated', 401);
            }
            $this->redirect(BASE_URL . '/login');
        }
        return $user;
    }

    /**
     * Require admin role
     */
    protected function requireAdmin(): array
    {
        $user = $this->requireAuth();
        if ($user['role'] !== 'admin') {
            if ($this->isAjax()) {
                $this->error('Forbidden', 403);
            }
            $this->redirect(BASE_URL . '/dashboard');
        }
        return $user;
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Get request method
     */
    protected function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    /**
     * Get POST data with optional sanitization
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        if (is_string($value)) {
            return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
        return $value;
    }
}
