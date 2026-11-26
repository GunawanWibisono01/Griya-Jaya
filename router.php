<?php
/**
 * Router script for PHP built-in development server:
 * php -S 0.0.0.0:8080 -t public router.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$publicFile = __DIR__ . '/public' . $uri;

if ($uri !== '/' && is_file($publicFile)) {
    return false;
}

require __DIR__ . '/public/index.php';
