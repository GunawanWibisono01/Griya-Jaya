<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'layouts/main'): void
    {
        Auth::startSession();
        $appConfig = require BASE_PATH . '/config/app.php';
        $currentUser = Auth::user();
        $flashes = self::consumeFlashes();
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        extract($data, EXTR_SKIP);

        ob_start();
        $viewFile = VIEW_PATH . '/' . $template . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: $template");
        }
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === '') {
            echo $content;
            return;
        }

        $layoutFile = VIEW_PATH . '/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout not found: $layout");
        }
        require $layoutFile;
    }

    public static function flash(string $type, string $message): void
    {
        Auth::startSession();
        $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
    }

    public static function consumeFlashes(): array
    {
        Auth::startSession();
        $flashes = $_SESSION['_flashes'] ?? [];
        unset($_SESSION['_flashes']);
        return $flashes;
    }

    public static function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
