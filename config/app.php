<?php
declare(strict_types=1);

if (!function_exists('loadEnvFile')) {
    /**
     * Lightweight zero-dependency .env loader
     */
    function loadEnvFile(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            if (
                (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))
            ) {
                $val = substr($val, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv("$key=$val");
                $_ENV[$key] = $val;
            }
        }
    }
}

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
    define('PUBLIC_PATH', BASE_PATH . '/public');
    define('STORAGE_PATH', BASE_PATH . '/storage');
    define('VIEW_PATH', BASE_PATH . '/app/Views');
    loadEnvFile(BASE_PATH . '/.env');
    date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Jakarta');
}

return [
    'name' => getenv('APP_NAME') ?: 'Griya Jaya Realty',
    'tagline' => 'Private Residences & Luxury Real Estate Advisory',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'company' => [
        'legal_name' => 'PT Griya Jaya Properti Nusantara',
        'contact_person' => 'Gunawan Wibisono',
        'address' => 'Pacific Century Place, Lantai 28, Jl. Jend. Sudirman Kav. 52–53, SCBD, Jakarta Selatan 12190',
        'phone' => '0814-7712-0376',
        'phone_raw' => '081477120376',
        'whatsapp' => '0814-7712-0376',
        'whatsapp_url' => 'https://wa.me/6281477120376',
        'email' => 'pakgunz01@gmail.com',
        'bank_name' => 'Bank Central Asia (BCA)',
        'bank_account' => '5270-8891-2026',
        'bank_holder' => 'PT Griya Jaya Properti Nusantara',
    ],
    'categories' => [
        'Rumah Mewah',
        'Villa Tropis',
        'Rumah Minimalis',
        'Cluster Modern',
        'Townhouse',
    ],
    'cities' => [
        'Jakarta Pusat',
        'Jakarta Selatan',
        'Jakarta Utara',
        'Tangerang Selatan',
        'Tangerang',
        'Bandung',
        'Bali',
    ],
    'certificates' => [
        'SHM' => 'SHM (Sertifikat Hak Milik)',
        'HGB' => 'HGB (Hak Guna Bangunan)',
    ],
    'property_statuses' => [
        'available' => ['label' => 'Tersedia', 'badge' => 'status-available'],
        'booked' => ['label' => 'Dipesan', 'badge' => 'status-booked'],
        'sold' => ['label' => 'Terjual', 'badge' => 'status-sold'],
    ],
    'transaction_statuses' => [
        'pending' => ['label' => 'Menunggu Verifikasi', 'badge' => 'status-pending'],
        'dp_verified' => ['label' => 'DP Terverifikasi', 'badge' => 'status-booked'],
        'kpr_process' => ['label' => 'Proses KPR / Akad', 'badge' => 'status-info'],
        'completed' => ['label' => 'Lunas / Selesai', 'badge' => 'status-available'],
        'cancelled' => ['label' => 'Dibatalkan', 'badge' => 'status-sold'],
    ],
    'payment_methods' => [
        'kpr' => 'KPR Bank (Kredit Pemilikan Rumah)',
        'cash_keras' => 'Cash Keras (Tunai Penuh)',
        'cash_bertahap' => 'Cash Bertahap (Cicilan Developer)',
    ],
    'visit_statuses' => [
        'pending' => ['label' => 'Menunggu Konfirmasi', 'badge' => 'status-pending'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'badge' => 'status-info'],
        'completed' => ['label' => 'Selesai Survei', 'badge' => 'status-available'],
        'cancelled' => ['label' => 'Dibatalkan', 'badge' => 'status-sold'],
    ],
];
