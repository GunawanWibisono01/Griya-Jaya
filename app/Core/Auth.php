<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'secure' => $isHttps,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function user(): ?array
    {
        self::startSession();
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        static $cached = null;
        if ($cached !== null && (int) $cached['id'] === (int) $_SESSION['user_id']) {
            return $cached;
        }
        $user = Database::fetchOne(
            'SELECT id, name, email, phone, role, avatar_initials, title, created_at FROM users WHERE id = ?',
            [(int) $_SESSION['user_id']]
        );
        if (!$user) {
            unset($_SESSION['user_id']);
            return null;
        }
        $cached = $user;
        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isStaff(): bool
    {
        $u = self::user();
        return $u !== null && in_array($u['role'], ['admin', 'agent'], true);
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u !== null && $u['role'] === 'admin';
    }

    public static function login(array $user): void
    {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            View::flash('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan.');
            $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/');
            header('Location: /login?redirect=' . $redirect);
            exit;
        }
    }

    public static function requireStaff(): void
    {
        if (!self::check()) {
            View::flash('warning', 'Akses panel manajemen memerlukan akun Admin atau Agen Properti.');
            header('Location: /login?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/admin'));
            exit;
        }
        if (!self::isStaff()) {
            View::flash('danger', 'Anda tidak memiliki izin untuk mengakses halaman panel manajemen.');
            header('Location: /akun');
            exit;
        }
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verifyCsrf(): void
    {
        self::startSession();
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($token) || empty($_SESSION['_csrf_token']) || !hash_equals($_SESSION['_csrf_token'], $token)) {
            http_response_code(419);
            View::flash('danger', 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba kembali.');
            $back = $_SERVER['HTTP_REFERER'] ?? '/';
            header('Location: ' . $back);
            exit;
        }
    }
}
