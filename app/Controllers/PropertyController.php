<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helpers;
use App\Core\View;
use App\Models\Favorite;
use App\Models\Property;
use App\Models\SiteVisit;
use App\Models\Transaction;

class PropertyController
{
    public function index(): void
    {
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'city' => trim($_GET['city'] ?? ''),
            'category' => trim($_GET['category'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
            'bedrooms' => trim($_GET['bedrooms'] ?? ''),
            'min_price' => trim($_GET['min_price'] ?? ''),
            'max_price' => trim($_GET['max_price'] ?? ''),
            'sort' => trim($_GET['sort'] ?? 'featured'),
        ];

        $properties = Property::all($filters);
        $cities = Property::distinctCities();
        $favIds = Auth::check() ? Favorite::idsForUser((int) Auth::user()['id']) : [];

        View::render('properties/index', [
            'pageTitle' => 'Katalog Properti Eksklusif — Griya Jaya Realty',
            'pageDescription' => 'Jelajahi portofolio rumah dijual, villa tropis, dan hunian modern terverifikasi SHM dari Griya Jaya Realty.',
            'properties' => $properties,
            'filters' => $filters,
            'cities' => $cities,
            'favIds' => $favIds,
            'solidHeader' => true,
        ]);
    }

    public function show(string $slug): void
    {
        $property = Property::findBySlug($slug);
        if (!$property) {
            http_response_code(404);
            View::render('home/not_found', [
                'pageTitle' => 'Properti Tidak Ditemukan — Griya Jaya Realty',
                'solidHeader' => true,
            ]);
            return;
        }

        Property::incrementViews((int) $property['id']);

        $related = array_values(array_filter(
            Property::all(['status' => 'available', 'limit' => 5]),
            fn(array $item) => (int) $item['id'] !== (int) $property['id']
        ));
        $related = array_slice($related, 0, 3);

        $favIds = Auth::check() ? Favorite::idsForUser((int) Auth::user()['id']) : [];
        $kprDefault = Helpers::calculateKpr((float) $property['price'], 20, 6.75, 15);

        View::render('properties/show', [
            'pageTitle' => $property['title'] . ' — Griya Jaya Realty',
            'pageDescription' => mb_substr($property['description'], 0, 155),
            'property' => $property,
            'related' => $related,
            'isFavorite' => in_array((int) $property['id'], $favIds, true),
            'kprDefault' => $kprDefault,
            'solidHeader' => true,
        ]);
    }

    public function book(string $id): void
    {
        Auth::verifyCsrf();

        $property = Property::find((int) $id);
        if (!$property) {
            View::flash('danger', 'Unit properti tidak ditemukan.');
            View::redirect('/properti');
        }

        if ($property['status'] === 'sold') {
            View::flash('warning', 'Maaf, unit properti ini telah terjual.');
            View::redirect('/properti/' . $property['slug']);
        }

        $buyerName = trim($_POST['buyer_name'] ?? '');
        $buyerEmail = trim($_POST['buyer_email'] ?? '');
        $buyerPhone = trim($_POST['buyer_phone'] ?? '');
        $buyerNik = trim($_POST['buyer_nik'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? 'kpr';
        $dpPercent = (float) ($_POST['dp_percent'] ?? 20);
        $tenorYears = (int) ($_POST['tenor_years'] ?? 15);
        $notes = trim($_POST['notes'] ?? '');

        if ($buyerName === '' || !filter_var($buyerEmail, FILTER_VALIDATE_EMAIL) || $buyerPhone === '') {
            View::flash('danger', 'Mohon lengkapi nama lengkap, email valid, dan nomor WhatsApp/telepon Anda.');
            View::redirect('/properti/' . $property['slug'] . '#booking-section');
        }

        if (!in_array($paymentMethod, ['kpr', 'cash_keras', 'cash_bertahap'], true)) {
            $paymentMethod = 'kpr';
        }

        $price = (float) $property['price'];
        $bookingFee = $price >= 10_000_000_000 ? 50_000_000 : 25_000_000;

        if ($paymentMethod === 'cash_keras') {
            $downPayment = $price;
            $tenorYears = 0;
            $monthlyEstimate = 0;
        } elseif ($paymentMethod === 'cash_bertahap') {
            $downPayment = round($price * 0.30);
            $tenorYears = 2;
            $monthlyEstimate = round(($price - $downPayment) / 24);
        } else {
            $kpr = Helpers::calculateKpr($price, $dpPercent, 6.75, $tenorYears);
            $downPayment = $kpr['down_payment'];
            $monthlyEstimate = $kpr['monthly_payment'];
        }

        $user = Auth::user();
        $trxId = Transaction::create([
            'property_id' => $property['id'],
            'buyer_id' => $user ? $user['id'] : null,
            'buyer_name' => $buyerName,
            'buyer_email' => $buyerEmail,
            'buyer_phone' => $buyerPhone,
            'buyer_nik' => $buyerNik,
            'payment_method' => $paymentMethod,
            'property_price' => (int) $price,
            'booking_fee' => (int) $bookingFee,
            'down_payment' => (int) $downPayment,
            'tenor_years' => $tenorYears,
            'monthly_estimate' => (int) $monthlyEstimate,
            'status' => 'pending',
            'notes' => $notes,
        ]);

        // Mark unit as booked while verification is underway if still available
        if ($property['status'] === 'available') {
            Property::updateStatus((int) $property['id'], 'booked');
        }

        View::flash('success', 'Pemesanan unit berhasil diajukan! Surat Pemesanan Rumah (SPR) Anda telah diterbitkan.');
        if ($user) {
            View::redirect('/transaksi/' . $trxId . '/invoice');
        } else {
            View::redirect('/transaksi/' . $trxId . '/invoice?token=' . md5($buyerEmail . '|' . $trxId));
        }
    }

    public function scheduleVisit(string $id): void
    {
        Auth::verifyCsrf();

        $property = Property::find((int) $id);
        if (!$property) {
            View::flash('danger', 'Unit properti tidak ditemukan.');
            View::redirect('/properti');
        }

        $name = trim($_POST['visitor_name'] ?? '');
        $email = trim($_POST['visitor_email'] ?? '');
        $phone = trim($_POST['visitor_phone'] ?? '');
        $date = trim($_POST['visit_date'] ?? '');
        $time = trim($_POST['visit_time'] ?? '10:00 WIB');
        $notes = trim($_POST['notes'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $date === '') {
            View::flash('danger', 'Mohon lengkapi seluruh informasi jadwal survei lokasi.');
            View::redirect('/properti/' . $property['slug'] . '#visit-section');
        }

        $user = Auth::user();
        SiteVisit::create([
            'property_id' => $property['id'],
            'user_id' => $user ? $user['id'] : null,
            'visitor_name' => $name,
            'visitor_email' => $email,
            'visitor_phone' => $phone,
            'visit_date' => $date,
            'visit_time' => $time,
            'notes' => $notes,
        ]);

        View::flash('success', 'Jadwal Private Viewing berhasil diajukan untuk tanggal ' . Helpers::indoDate($date) . ' pukul ' . $time . '. Advisor kami akan segera mengonfirmasi.');
        View::redirect('/properti/' . $property['slug']);
    }

    public function toggleFavorite(string $id): void
    {
        if (!Auth::check()) {
            View::json(['ok' => false, 'auth_required' => true, 'message' => 'Silakan masuk terlebih dahulu untuk menyimpan properti favorit.'], 401);
        }

        Auth::verifyCsrf();
        $saved = Favorite::toggle((int) Auth::user()['id'], (int) $id);
        View::json(['ok' => true, 'saved' => $saved]);
    }
}
