<?php

namespace App\Core;

class Response
{
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function view(string $view, array $data = [], ?string $layout = 'layouts.main'): void
    {
        extract($data, EXTR_SKIP);

        $viewPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewPath)) {
            self::serverError("View not found: {$view}");
            return;
        }

        if ($layout === null) {
            require $viewPath;
            return;
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        $layoutPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $layout) . '.php';

        if (!is_file($layoutPath)) {
            self::serverError("Layout not found: {$layout}");
            return;
        }

        require $layoutPath;
    }

    public static function redirect(string $url, int $status = 302): void
    {
        http_response_code($status);
        header("Location: {$url}");
        exit;
    }

    public static function notFound(): void
    {
        http_response_code(404);
        require dirname(__DIR__) . '/Views/errors/404.php';
        exit;
    }

    public static function methodNotAllowed(): void
    {
        http_response_code(405);
        echo '405 - Method Not Allowed';
        exit;
    }

    public static function serverError(string $debugMessage = ''): void
    {
        http_response_code(500);

        if (Config::get('debug', false) && $debugMessage !== '') {
            echo "500 - Server Error: {$debugMessage}";
        } else {
            echo '500 - Something went wrong. Please try again later.';
        }

        exit;
    }
}
