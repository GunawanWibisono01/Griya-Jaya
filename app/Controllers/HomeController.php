<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;
use App\Models\Favorite;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;

class HomeController
{
    public function index(): void
    {
        $featured = Property::all(['featured' => true, 'limit' => 6]);
        $latest = Property::all(['status' => 'available', 'sort' => 'newest', 'limit' => 4]);
        $cities = Property::distinctCities();
        $stats = Property::stats();
        $trxSummary = Transaction::summary();
        $agents = User::agents();

        $favIds = Auth::check() ? Favorite::idsForUser((int) Auth::user()['id']) : [];

        View::render('home/index', [
            'pageTitle' => 'Griya Jaya Realty — Hunian Eksklusif & Sistem Penjualan Properti Terpercaya',
            'pageDescription' => 'Temukan koleksi rumah mewah, villa tropis, dan hunian modern pilihan di Jakarta, BSD, Bandung, dan Bali bersama Griya Jaya Realty.',
            'featured' => $featured,
            'latest' => $latest,
            'cities' => $cities,
            'stats' => $stats,
            'trxSummary' => $trxSummary,
            'agents' => $agents,
            'favIds' => $favIds,
            'transparentHeader' => true,
        ]);
    }

    public function contact(): void
    {
        View::render('home/contact', [
            'pageTitle' => 'Layanan Konsultasi Privat — Griya Jaya Realty',
            'pageDescription' => 'Hubungi Private Property Advisor Griya Jaya Realty untuk konsultasi pembelian rumah, legalitas SHM, dan pembiayaan KPR.',
            'agents' => User::agents(),
            'solidHeader' => true,
        ]);
    }

    public function submitContact(): void
    {
        Auth::verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? 'Konsultasi Properti');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            View::flash('danger', 'Mohon lengkapi nama, email valid, dan pesan konsultasi Anda.');
            View::redirect('/kontak');
        }

        Inquiry::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
        ]);

        View::flash('success', 'Terima kasih! Pesan konsultasi Anda telah kami terima. Property Advisor kami akan menghubungi Anda maksimal dalam 1×24 jam.');
        View::redirect('/kontak');
    }

    public function health(): void
    {
        try {
            $count = (int) Database::fetchColumn('SELECT COUNT(*) FROM properties');
            View::json([
                'status' => 'ok',
                'app' => 'Griya Jaya Realty',
                'database_driver' => Database::driver(),
                'properties_count' => $count,
                'timestamp' => date(DATE_ATOM),
            ]);
        } catch (\Throwable $e) {
            View::json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
