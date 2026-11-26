<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Property;

class KprController
{
    public function index(): void
    {
        $properties = Property::all(['status' => 'available']);
        $selectedPrice = (int) ($_GET['price'] ?? 4_850_000_000);
        if ($selectedPrice < 100_000_000) {
            $selectedPrice = 4_850_000_000;
        }

        View::render('kpr/index', [
            'pageTitle' => 'Simulasi KPR & Pembiayaan Properti — Griya Jaya Realty',
            'pageDescription' => 'Hitung estimasi cicilan KPR bulanan, uang muka (DP), bunga anuitas, dan tabel amortisasi properti impian Anda.',
            'properties' => $properties,
            'selectedPrice' => $selectedPrice,
            'solidHeader' => true,
        ]);
    }
}
