<?php
use App\Core\Auth;
use App\Core\Helpers;

$active = $adminMenu ?? 'dashboard';
$navItems = [
    'dashboard' => ['href' => '/admin', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard Eksekutif'],
    'properties' => ['href' => '/admin/properti', 'icon' => 'bi-houses', 'label' => 'Data Rumah & Unit'],
    'transactions' => ['href' => '/admin/transaksi', 'icon' => 'bi-receipt-cutoff', 'label' => 'Transaksi Penjualan'],
    'visits' => ['href' => '/admin/survei', 'icon' => 'bi-calendar2-check', 'label' => 'Survei & Konsultasi'],
    'users' => ['href' => '/admin/pengguna', 'icon' => 'bi-people', 'label' => 'Agen & Pelanggan'],
    'reports' => ['href' => '/admin/laporan', 'icon' => 'bi-file-earmark-bar-graph', 'label' => 'Laporan Penjualan'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helpers::e($pageTitle ?? 'Panel Manajemen — Griya Jaya Realty') ?></title>
    <meta name="csrf-token" content="<?= Helpers::e(Auth::csrfToken()) ?>">
    <link rel="icon" type="image/svg+xml" href="/assets/images/logo-griya-jaya.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/griya-jaya.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>

<div class="admin-shell">
    <!-- Desktop Sidebar -->
    <aside class="admin-sidebar no-print">
        <div class="admin-sidebar-brand">
            <a href="/admin" class="gj-brand-mark text-white">
                <img src="/assets/images/logo-griya-jaya.svg" alt="Logo Griya Jaya" class="gj-brand-logo" width="38" height="38">
                <span class="gj-brand-text">
                    <span class="gj-brand-name text-white">Griya Jaya</span>
                    <span class="gj-brand-sub text-white-50">Executive Portal</span>
                </span>
            </a>
        </div>

        <div class="flex-grow-1 overflow-auto py-2">
            <div class="admin-nav-section">Manajemen Penjualan</div>
            <?php foreach ($navItems as $key => $item): ?>
                <a href="<?= $item['href'] ?>" class="admin-nav-link <?= $active === $key ? 'active' : '' ?>">
                    <i class="bi <?= $item['icon'] ?>"></i>
                    <span><?= Helpers::e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>

            <div class="admin-nav-section mt-3">Portal Publik</div>
            <a href="/" class="admin-nav-link" target="_blank">
                <i class="bi bi-globe2"></i>
                <span>Lihat Website Utama</span>
            </a>
            <a href="/properti" class="admin-nav-link" target="_blank">
                <i class="bi bi-grid"></i>
                <span>Katalog Properti</span>
            </a>
        </div>

        <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="avatar-circle" style="background:#A9844F; color:#fff;"><?= Helpers::e($currentUser['avatar_initials'] ?? 'AD') ?></div>
                <div class="overflow-hidden">
                    <div class="small fw-semibold text-white text-truncate"><?= Helpers::e($currentUser['name'] ?? '') ?></div>
                    <div class="text-white-50 text-truncate" style="font-size:0.72rem;"><?= Helpers::e(ucfirst($currentUser['role'] ?? 'staff')) ?></div>
                </div>
            </div>
            <form action="/logout" method="POST" class="m-0">
                <?= Auth::csrfField() ?>
                <button type="submit" class="btn btn-sm w-100 text-white-50 border border-secondary py-2">
                    <i class="bi bi-box-arrow-left me-1"></i> Keluar Sesi
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-bg-dark no-print" tabindex="-1" id="adminMobileNav" style="background-color:#0E2920 !important; width: 270px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <span class="font-serif fs-5 text-white">Griya Jaya Realty</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <?php foreach ($navItems as $key => $item): ?>
                <a href="<?= $item['href'] ?>" class="admin-nav-link <?= $active === $key ? 'active' : '' ?>">
                    <i class="bi <?= $item['icon'] ?>"></i>
                    <span><?= Helpers::e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
            <hr class="border-secondary my-2">
            <a href="/" class="admin-nav-link"><i class="bi bi-globe2"></i><span>Website Utama</span></a>
        </div>
    </div>

    <div class="admin-main">
        <header class="admin-topbar no-print gap-2">
            <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                <button class="btn btn-sm btn-outline-secondary d-lg-none flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileNav" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size:0.95rem;"><?= Helpers::e(explode(' — ', $pageTitle ?? 'Dashboard')[0]) ?></div>
                    <div class="text-muted text-truncate" style="font-size:0.72rem;"><?= Helpers::indoDate(date('Y-m-d')) ?><span class="d-none d-sm-inline"> &middot; Griya Jaya Realty Management</span></div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="/admin/properti/tambah" class="btn btn-gj-primary btn-sm px-2 px-sm-3 py-2 text-nowrap">
                    <i class="bi bi-plus-lg"></i><span class="ms-1 d-none d-sm-inline">Tambah Unit</span><span class="ms-1 d-sm-none">Unit</span>
                </a>
            </div>
        </header>

        <div class="admin-content">
            <?php if (!empty($flashes)): ?>
                <div class="no-print mb-3">
                    <?php foreach ($flashes as $flash): ?>
                        <div class="alert alert-<?= Helpers::e($flash['type']) ?> alert-dismissible fade show border-0 shadow-sm small" role="alert">
                            <?= Helpers::e($flash['message']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
