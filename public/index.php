<?php
declare(strict_types=1);

// Load app configuration and paths
$appConfig = require dirname(__DIR__) . '/config/app.php';

// Error handling based on APP_DEBUG
if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Lightweight PSR-4 Autoloader (works with or without composer install)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\KprController;
use App\Controllers\PropertyController;
use App\Core\Auth;
use App\Core\Router;

Auth::startSession();

$router = new Router();

// Public & Customer Routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/properti', [PropertyController::class, 'index']);
$router->get('/properti/{slug}', [PropertyController::class, 'show']);
$router->post('/properti/{id}/booking', [PropertyController::class, 'book']);
$router->post('/properti/{id}/survei', [PropertyController::class, 'scheduleVisit']);
$router->post('/api/favorites/{id}', [PropertyController::class, 'toggleFavorite']);

$router->get('/kpr', [KprController::class, 'index']);
$router->get('/kontak', [HomeController::class, 'contact']);
$router->post('/kontak', [HomeController::class, 'submitContact']);
$router->get('/api/health', [HomeController::class, 'health']);

// Authentication Routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

// Customer Account & Invoice Routes
$router->get('/akun', [AccountController::class, 'index']);
$router->post('/akun/transaksi/{id}/bukti', [AccountController::class, 'uploadProof']);
$router->get('/transaksi/{id}/invoice', [AccountController::class, 'invoice']);

// Admin / Agent Back-Office Routes
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/properti', [AdminController::class, 'properties']);
$router->get('/admin/properti/tambah', [AdminController::class, 'createPropertyForm']);
$router->post('/admin/properti/tambah', [AdminController::class, 'storeProperty']);
$router->get('/admin/properti/{id}/edit', [AdminController::class, 'editPropertyForm']);
$router->post('/admin/properti/{id}/edit', [AdminController::class, 'updateProperty']);
$router->post('/admin/properti/{id}/hapus', [AdminController::class, 'deleteProperty']);

$router->get('/admin/transaksi', [AdminController::class, 'transactions']);
$router->post('/admin/transaksi/tambah', [AdminController::class, 'storeManualTransaction']);
$router->post('/admin/transaksi/{id}/status', [AdminController::class, 'updateTransactionStatus']);

$router->get('/admin/survei', [AdminController::class, 'visits']);
$router->post('/admin/survei/{id}/status', [AdminController::class, 'updateVisitStatus']);
$router->post('/admin/konsultasi/{id}/balas', [AdminController::class, 'markInquiryReplied']);

$router->get('/admin/pengguna', [AdminController::class, 'users']);
$router->post('/admin/pengguna/tambah', [AdminController::class, 'storeUser']);

$router->get('/admin/laporan', [AdminController::class, 'reports']);
$router->get('/admin/laporan/export', [AdminController::class, 'exportReportsCsv']);

$router->dispatch();
