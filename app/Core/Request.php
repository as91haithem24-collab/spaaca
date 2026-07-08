<?php

namespace App\Core;

class Request
{
    public string $method;
    public string $path;
    public array $query = [];
    public array $body = [];
    public array $params = [];

    /** Detected sub-folder the app lives in (e.g. "/spacca/public"), or "" if at domain root. */
    private string $basePath = '';

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

        /*
         |--------------------------------------------------------------
         | Remove project/public path automatically
         |
         | Works regardless of folder name/case, on virtual hosts, and
         | on shared hosting where the app sits in a sub-folder, e.g.:
         |   http://localhost/spacca/public
         |   http://localhost/my-project/public
         |   http://example.com/                (domain root)
         |--------------------------------------------------------------
         */

        $this->basePath = $this->detectBasePath($uri);

        if ($this->basePath !== '' && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }

        $uri = '/' . ltrim($uri, '/');
        $this->path = rtrim($uri, '/');

        if ($this->path === '') {
            $this->path = '/';
        }

        $this->query = $_GET;

        $raw = file_get_contents('php://input');
        $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? '');

        if (str_contains($contentType, 'application/json') && !empty($raw)) {
            $decoded = json_decode($raw, true);
            $this->body = is_array($decoded) ? $decoded : [];
        } else {
            $this->body = $_POST;
        }
    }

    /**
     * Detect the base path under which the app is served.
     *
     * Two real deployments have to both work:
     *  1) Apache/Nginx DocumentRoot points straight at /public — SCRIPT_NAME's
     *     directory IS what the browser sees (e.g. "/spacca/public").
     *  2) DocumentRoot points at the project root (common on shared hosting /
     *     XAMPP), and the project-root .htaccess internally forwards into
     *     public/ — here SCRIPT_NAME still says ".../public/index.php" but the
     *     browser's actual URL never contained "/public" (e.g. "/spacca/ar").
     *
     * We try the SCRIPT_NAME-derived path first, and if that isn't actually a
     * prefix of the real request URI, we strip a trailing "/public" and try
     * again — that covers case 2 without needing any manual configuration.
     */
    private function detectBasePath(string $uri): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $candidate = rtrim(dirname($scriptName), '/');
        if ($candidate === '.') {
            $candidate = '';
        }

        if ($candidate === '' || str_starts_with($uri, $candidate)) {
            return $candidate;
        }

        $withoutPublic = preg_replace('#/public$#', '', $candidate);
        if ($withoutPublic !== null && ($withoutPublic === '' || str_starts_with($uri, $withoutPublic))) {
            return $withoutPublic;
        }

        return $candidate;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    }

    public function url(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
    }

    public function host(): string
    {
        return $_SERVER['HTTP_HOST'] ?? '';
    }

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }

    public function isMethod(string $method): bool
    {
        return strtoupper($method) === $this->method;
    }

    /** e.g. "/spacca/public" or "" if the app is served from the domain root. */
    public function basePath(): string
    {
        return $this->basePath;
    }

    /** Full origin, e.g. "http://localhost" (no trailing slash, no path). */
    public function origin(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
}
