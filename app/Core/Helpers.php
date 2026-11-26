<?php
declare(strict_types=1);

namespace App\Core;

class Helpers
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function rupiah(float|int|string $amount): string
    {
        $val = (float) $amount;
        return 'Rp ' . number_format($val, 0, ',', '.');
    }

    public static function shortRupiah(float|int|string $amount): string
    {
        $val = (float) $amount;
        if ($val >= 1_000_000_000) {
            $m = $val / 1_000_000_000;
            $formatted = rtrim(rtrim(number_format($m, 2, ',', '.'), '0'), ',');
            return 'Rp ' . $formatted . ' M';
        }
        if ($val >= 1_000_000) {
            $jt = $val / 1_000_000;
            $formatted = rtrim(rtrim(number_format($jt, 1, ',', '.'), '0'), ',');
            return 'Rp ' . $formatted . ' Jt';
        }
        return self::rupiah($val);
    }

    public static function indoDate(?string $dateStr, bool $withTime = false): string
    {
        if (empty($dateStr)) {
            return '-';
        }
        $ts = strtotime($dateStr);
        if ($ts === false) {
            return $dateStr;
        }
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $day = (int) date('j', $ts);
        $month = $months[(int) date('n', $ts)] ?? date('M', $ts);
        $year = date('Y', $ts);
        $res = "$day $month $year";
        if ($withTime) {
            $res .= ', ' . date('H:i', $ts) . ' WIB';
        }
        return $res;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        return trim($text, '-') ?: 'properti-' . time();
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $init = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $init .= strtoupper(mb_substr($p, 0, 1));
        }
        return $init ?: 'GJ';
    }

    /**
     * Standard KPR annuity calculation (Cicilan Anuitas)
     */
    public static function calculateKpr(float $price, float $dpPercent, float $annualRatePercent, int $tenorYears): array
    {
        $dpPercent = max(5, min(80, $dpPercent));
        $annualRatePercent = max(1, min(25, $annualRatePercent));
        $tenorYears = max(1, min(30, $tenorYears));

        $downPayment = round($price * ($dpPercent / 100));
        $principal = max(0, $price - $downPayment);
        $months = $tenorYears * 12;
        $monthlyRate = ($annualRatePercent / 100) / 12;

        if ($monthlyRate <= 0 || $principal <= 0) {
            $monthlyPayment = $months > 0 ? $principal / $months : 0;
        } else {
            $factor = pow(1 + $monthlyRate, $months);
            $monthlyPayment = $principal * ($monthlyRate * $factor) / ($factor - 1);
        }

        $totalPayment = $monthlyPayment * $months;
        $totalInterest = max(0, $totalPayment - $principal);

        return [
            'price' => $price,
            'dp_percent' => $dpPercent,
            'down_payment' => $downPayment,
            'principal' => $principal,
            'annual_rate' => $annualRatePercent,
            'tenor_years' => $tenorYears,
            'months' => $months,
            'monthly_payment' => round($monthlyPayment),
            'total_interest' => round($totalInterest),
            'total_payment' => round($totalPayment + $downPayment),
            'min_income_recommended' => round($monthlyPayment * 3),
        ];
    }

    /**
     * Safe image upload helper returning public relative URL or null
     */
    public static function handleImageUpload(array $file, string $subFolder = 'properties'): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (($file['size'] ?? 0) > 8 * 1024 * 1024) {
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            return null;
        }

        $targetDir = PUBLIC_PATH . '/uploads/' . trim($subFolder, '/');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $allowed[$mime];
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return null;
        }

        return '/uploads/' . trim($subFolder, '/') . '/' . $filename;
    }

    public static function statusMeta(string $group, string $key): array
    {
        $cfg = require BASE_PATH . '/config/app.php';
        return $cfg[$group][$key] ?? ['label' => ucfirst($key), 'badge' => 'status-pending'];
    }
}
