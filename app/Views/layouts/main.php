<?php
use App\Core\Auth;
use App\Core\Helpers;

$isTransparent = !empty($transparentHeader);
$navClass = $isTransparent ? 'navbar-transparent' : 'navbar-solid';
$metaDesc = $pageDescription ?? 'Griya Jaya Realty — Koleksi Hunian Eksklusif & Properti Pilihan di Indonesia.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helpers::e($pageTitle ?? 'Griya Jaya Realty') ?></title>
    <meta name="description" content="<?= Helpers::e($metaDesc) ?>">
    <meta name="csrf-token" content="<?= Helpers::e(Auth::csrfToken()) ?>">
    <link rel="icon" type="image/svg+xml" href="/assets/images/logo-griya-jaya.svg">

    <!-- Fonts: Playfair Display (Editorial Serif) + Plus Jakarta Sans (Clean Modern UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Core Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Griya Jaya Luxury Architectural Theme -->
    <link href="/assets/css/griya-jaya.css" rel="stylesheet">
</head>
<body>

<nav id="mainNavbar" class="navbar navbar-expand-lg fixed-top gj-navbar <?= $navClass ?>">
    <div class="container">
        <a class="navbar-brand gj-brand-mark" href="/">
            <img src="/assets/images/logo-griya-jaya.svg" alt="Logo Griya Jaya" class="gj-brand-logo" width="38" height="38">
            <span class="gj-brand-text">
                <span class="gj-brand-name">Griya Jaya</span>
                <span class="gj-brand-sub">Private Realty</span>
            </span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#gjNavContent" aria-controls="gjNavContent" aria-expanded="false" aria-label="Buka navigasi">
            <i class="bi bi-list fs-2 <?= $isTransparent ? 'text-white' : 'text-dark' ?>"></i>
        </button>

        <div class="collapse navbar-collapse" id="gjNavContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentPath, '/properti') ? 'active' : '' ?>" href="/properti">Koleksi Hunian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentPath, '/kpr') ? 'active' : '' ?>" href="/kpr">Simulasi KPR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentPath, '/kontak') ? 'active' : '' ?>" href="/kontak">Konsultasi Privat</a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0 pt-3 pt-lg-0 border-top border-lg-0 gj-nav-actions">
                <?php if ($currentUser): ?>
                    <?php if (in_array($currentUser['role'], ['admin', 'agent'], true)): ?>
                        <a href="/admin" class="btn btn-gj-brass btn-sm px-3 py-2 text-center">
                            <i class="bi bi-grid-1x2 me-1"></i> Panel Manajemen
                        </a>
                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="btn btn-gj-outline btn-sm px-3 py-2 w-100 w-lg-auto dropdown-toggle d-inline-flex align-items-center justify-content-center gap-2 <?= $isTransparent ? 'btn-gj-outline-light' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white" style="width:22px;height:22px;font-size:0.65rem;"><?= Helpers::e($currentUser['avatar_initials']) ?></span>
                            <span><?= Helpers::e(explode(' ', $currentUser['name'])[0]) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small"><?= Helpers::e($currentUser['name']) ?></div>
                                <div class="text-muted" style="font-size:0.75rem;"><?= Helpers::e($currentUser['email']) ?></div>
                            </li>
                            <li><a class="dropdown-item py-2 small" href="/akun"><i class="bi bi-person me-2"></i>Portal Klien &amp; Pesanan</a></li>
                            <?php if (in_array($currentUser['role'], ['admin', 'agent'], true)): ?>
                                <li><a class="dropdown-item py-2 small" href="/admin"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="/logout" method="POST" class="m-0">
                                    <?= Auth::csrfField() ?>
                                    <button type="submit" class="dropdown-item py-2 small text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/login" class="btn btn-sm px-3 py-2 text-center <?= $isTransparent ? 'btn-gj-outline-light' : 'btn-gj-outline' ?>">Masuk</a>
                    <a href="/properti" class="btn btn-gj-primary btn-sm px-3 py-2 text-center">Cari Hunian</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if (!empty($flashes)): ?>
    <div class="position-fixed top-0 end-0 p-3 no-print" style="z-index: 1090; margin-top: 68px; max-width: min(440px, 100vw);">
        <?php foreach ($flashes as $flash): ?>
            <?php
            $alertClass = match ($flash['type']) {
                'success' => 'alert-success',
                'danger' => 'alert-danger',
                'warning' => 'alert-warning',
                default => 'alert-dark',
            };
            ?>
            <div class="alert <?= $alertClass ?> alert-dismissible fade show shadow-md border-0 small" role="alert">
                <?= Helpers::e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main>
    <?= $content ?>
</main>

<footer class="gj-footer">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a class="gj-brand-mark text-white mb-2 mb-md-3" href="/">
                    <img src="/assets/images/logo-griya-jaya.svg" alt="Logo Griya Jaya" class="gj-brand-logo" width="36" height="36">
                    <span class="gj-brand-text">
                        <span class="gj-brand-name text-white">Griya Jaya</span>
                        <span class="gj-brand-sub text-white-50">Private Realty</span>
                    </span>
                </a>
                <p class="small mt-2 mt-md-3 mb-3 mb-md-4" style="color: rgba(255,255,255,0.68); max-width: 340px;">
                    Kurator hunian eksklusif Indonesia dengan transparansi legalitas SHM, konsultasi KPR terpercaya, serta layanan private viewing berstandar internasional.
                </p>
                <div class="d-flex gap-3">
                    <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp fs-5"></i></a>
                    <a href="mailto:<?= Helpers::e($appConfig['company']['email']) ?>" aria-label="Email"><i class="bi bi-envelope fs-5"></i></a>
                    <a href="tel:<?= Helpers::e($appConfig['company']['phone_raw']) ?>" aria-label="Telepon"><i class="bi bi-telephone fs-5"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Portofolio</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="/properti?category=Rumah+Mewah">Rumah Mewah</a></li>
                    <li><a href="/properti?category=Villa+Tropis">Villa Tropis</a></li>
                    <li><a href="/properti?category=Rumah+Minimalis">Rumah Minimalis</a></li>
                    <li><a href="/properti?category=Cluster+Modern">Cluster Modern</a></li>
                    <li><a href="/properti?category=Townhouse">Townhouse</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Layanan</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="/properti">Katalog Hunian</a></li>
                    <li><a href="/kpr">Simulasi KPR</a></li>
                    <li><a href="/kontak">Private Viewing</a></li>
                    <li><a href="/akun">Portal Klien</a></li>
                    <li><a href="/admin">Portal Manajemen</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h6>Kontak Resmi</h6>
                <p class="small mb-2 text-white fw-semibold">
                    <?= Helpers::e($appConfig['company']['contact_person']) ?>
                    <span class="d-block fw-normal" style="color: rgba(255,255,255,0.6);">Principal Advisor &middot; <?= Helpers::e($appConfig['company']['legal_name']) ?></span>
                </p>
                <p class="small mb-2" style="color: rgba(255,255,255,0.68);">
                    <?= Helpers::e($appConfig['company']['address']) ?>
                </p>
                <p class="small mb-1">
                    <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-2 text-warning"></i><?= Helpers::e($appConfig['company']['whatsapp']) ?>
                    </a>
                </p>
                <p class="small mb-0">
                    <a href="mailto:<?= Helpers::e($appConfig['company']['email']) ?>">
                        <i class="bi bi-envelope me-2 text-warning"></i><?= Helpers::e($appConfig['company']['email']) ?>
                    </a>
                </p>
            </div>
        </div>

        <div class="gj-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2">
            <div>&copy; <?= date('Y') ?> <?= Helpers::e($appConfig['company']['legal_name']) ?>. Seluruh hak cipta dilindungi.</div>
            <div class="text-white-50">Private Residences &amp; Luxury Real Estate Advisory</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/griya-jaya.js"></script>
</body>
</html>
