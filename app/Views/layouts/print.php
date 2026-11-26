<?php
use App\Core\Helpers;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helpers::e($pageTitle ?? 'Dokumen Resmi — Griya Jaya Realty') ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/images/logo-griya-jaya.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/griya-jaya.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
    <div class="container" style="max-width: 880px;">
        <?php if (!empty($flashes)): ?>
            <div class="no-print mb-3">
                <?php foreach ($flashes as $flash): ?>
                    <div class="alert alert-<?= Helpers::e($flash['type']) ?> border-0 shadow-sm small">
                        <?= Helpers::e($flash['message']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</body>
</html>
