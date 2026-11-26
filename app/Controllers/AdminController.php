<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Helpers;
use App\Core\View;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\SiteVisit;
use App\Models\Transaction;
use App\Models\User;

class AdminController
{
    public function dashboard(): void
    {
        Auth::requireStaff();

        $propStats = Property::stats();
        $trxSummary = Transaction::summary();
        $monthly = Transaction::monthlyAnalytics();
        $categories = Property::categoryBreakdown();
        $recentTrx = Transaction::all(['limit' => 5]);
        $upcomingVisits = SiteVisit::all(['limit' => 5]);
        $pendingVisits = SiteVisit::pendingCount();

        View::render('admin/dashboard', [
            'pageTitle' => 'Dashboard Eksekutif — Griya Jaya Management',
            'adminMenu' => 'dashboard',
            'propStats' => $propStats,
            'trxSummary' => $trxSummary,
            'monthly' => $monthly,
            'categories' => $categories,
            'recentTrx' => $recentTrx,
            'upcomingVisits' => $upcomingVisits,
            'pendingVisits' => $pendingVisits,
            'dbDriver' => Database::driver(),
        ], 'layouts/admin');
    }

    public function properties(): void
    {
        Auth::requireStaff();

        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
            'category' => trim($_GET['category'] ?? ''),
            'sort' => 'newest',
        ];
        $properties = Property::all($filters);

        View::render('admin/properties', [
            'pageTitle' => 'Manajemen Inventaris Rumah — Griya Jaya Management',
            'adminMenu' => 'properties',
            'properties' => $properties,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    public function createPropertyForm(): void
    {
        Auth::requireStaff();
        View::render('admin/property_form', [
            'pageTitle' => 'Tambah Unit Properti Baru — Griya Jaya Management',
            'adminMenu' => 'properties',
            'property' => null,
            'agents' => User::agents(),
        ], 'layouts/admin');
    }

    public function storeProperty(): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $data = $this->extractPropertyInput();
        if ($data['title'] === '' || $data['price'] <= 0 || $data['location_city'] === '') {
            View::flash('danger', 'Nama properti, harga valid, dan kota wajib diisi.');
            View::redirect('/admin/properti/tambah');
        }

        $uploadedMain = Helpers::handleImageUpload($_FILES['main_image_file'] ?? [], 'properties');
        $mainImage = $uploadedMain ?: trim($_POST['main_image_preset'] ?? '/assets/images/properties/bsd-japandi.jpg');

        $gallery = [$mainImage, '/assets/images/properties/interior-living.jpg', '/assets/images/properties/interior-kitchen.jpg'];
        $data['main_image'] = $mainImage;
        $data['gallery'] = array_values(array_unique($gallery));

        Property::create($data);
        View::flash('success', 'Unit rumah "' . $data['title'] . '" berhasil ditambahkan ke katalog.');
        View::redirect('/admin/properti');
    }

    public function editPropertyForm(string $id): void
    {
        Auth::requireStaff();
        $property = Property::find((int) $id);
        if (!$property) {
            View::flash('danger', 'Properti tidak ditemukan.');
            View::redirect('/admin/properti');
        }

        View::render('admin/property_form', [
            'pageTitle' => 'Edit Unit: ' . $property['title'] . ' — Griya Jaya Management',
            'adminMenu' => 'properties',
            'property' => $property,
            'agents' => User::agents(),
        ], 'layouts/admin');
    }

    public function updateProperty(string $id): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $existing = Property::find((int) $id);
        if (!$existing) {
            View::flash('danger', 'Properti tidak ditemukan.');
            View::redirect('/admin/properti');
        }

        $data = $this->extractPropertyInput();
        $uploadedMain = Helpers::handleImageUpload($_FILES['main_image_file'] ?? [], 'properties');
        $preset = trim($_POST['main_image_preset'] ?? '');
        $mainImage = $uploadedMain ?: ($preset !== '' ? $preset : $existing['main_image']);

        $gallery = $existing['gallery'] ?? [$mainImage];
        if ($mainImage !== $existing['main_image']) {
            array_unshift($gallery, $mainImage);
        }
        $data['main_image'] = $mainImage;
        $data['gallery'] = array_values(array_unique($gallery));

        Property::update((int) $id, $data);
        View::flash('success', 'Perubahan pada unit "' . $data['title'] . '" berhasil disimpan.');
        View::redirect('/admin/properti');
    }

    public function deleteProperty(string $id): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $existing = Property::find((int) $id);
        if ($existing) {
            Property::delete((int) $id);
            View::flash('success', 'Unit properti "' . $existing['title'] . '" telah dihapus.');
        }
        View::redirect('/admin/properti');
    }

    public function transactions(): void
    {
        Auth::requireStaff();
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];
        $transactions = Transaction::all($filters);
        $availableProperties = Property::all(['status' => 'available']);

        View::render('admin/transactions', [
            'pageTitle' => 'Transaksi Penjualan — Griya Jaya Management',
            'adminMenu' => 'transactions',
            'transactions' => $transactions,
            'availableProperties' => $availableProperties,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    public function storeManualTransaction(): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $property = Property::find((int) ($_POST['property_id'] ?? 0));
        if (!$property) {
            View::flash('danger', 'Silakan pilih unit properti yang valid.');
            View::redirect('/admin/transaksi');
        }

        $price = (float) $property['price'];
        $method = $_POST['payment_method'] ?? 'kpr';
        $bookingFee = (int) preg_replace('/[^0-9]/', '', (string) ($_POST['booking_fee'] ?? '25000000'));
        $dpPercent = (float) ($_POST['dp_percent'] ?? 20);
        $tenor = (int) ($_POST['tenor_years'] ?? 15);
        $status = $_POST['status'] ?? 'dp_verified';

        if ($method === 'cash_keras') {
            $dp = (int) $price;
            $monthly = 0;
            $tenor = 0;
        } elseif ($method === 'cash_bertahap') {
            $dp = (int) round($price * 0.30);
            $tenor = 2;
            $monthly = (int) round(($price - $dp) / 24);
        } else {
            $kpr = Helpers::calculateKpr($price, $dpPercent, 6.75, $tenor);
            $dp = (int) $kpr['down_payment'];
            $monthly = (int) $kpr['monthly_payment'];
        }

        Transaction::create([
            'property_id' => $property['id'],
            'buyer_name' => trim($_POST['buyer_name'] ?? 'Klien Walk-In'),
            'buyer_email' => trim($_POST['buyer_email'] ?? 'klien@griyajaya.co.id'),
            'buyer_phone' => trim($_POST['buyer_phone'] ?? '-'),
            'buyer_nik' => trim($_POST['buyer_nik'] ?? ''),
            'payment_method' => $method,
            'property_price' => (int) $price,
            'booking_fee' => $bookingFee > 0 ? $bookingFee : 25_000_000,
            'down_payment' => $dp,
            'tenor_years' => $tenor,
            'monthly_estimate' => $monthly,
            'status' => $status,
            'notes' => trim($_POST['notes'] ?? 'Diinput manual melalui panel manajemen.'),
            'transaction_date' => $_POST['transaction_date'] ?: date('Y-m-d'),
        ]);

        View::flash('success', 'Transaksi penjualan baru berhasil dicatat dan status unit disinkronkan otomatis.');
        View::redirect('/admin/transaksi');
    }

    public function updateTransactionStatus(string $id): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $status = $_POST['status'] ?? '';
        $notes = $_POST['notes'] ?? null;
        if (!in_array($status, ['pending', 'dp_verified', 'kpr_process', 'completed', 'cancelled'], true)) {
            View::flash('danger', 'Status transaksi tidak valid.');
            View::redirect('/admin/transaksi');
        }

        Transaction::updateStatus((int) $id, $status, $notes);
        View::flash('success', 'Status transaksi diperbarui dan status ketersediaan unit telah disinkronkan otomatis.');
        View::redirect('/admin/transaksi');
    }

    public function visits(): void
    {
        Auth::requireStaff();
        $visits = SiteVisit::all();
        $inquiries = Inquiry::all();

        View::render('admin/visits', [
            'pageTitle' => 'Jadwal Survei & Konsultasi Klien — Griya Jaya Management',
            'adminMenu' => 'visits',
            'visits' => $visits,
            'inquiries' => $inquiries,
        ], 'layouts/admin');
    }

    public function updateVisitStatus(string $id): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();
        $status = $_POST['status'] ?? 'confirmed';
        if (in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            SiteVisit::updateStatus((int) $id, $status);
            View::flash('success', 'Status jadwal survei lokasi berhasil diperbarui.');
        }
        View::redirect('/admin/survei');
    }

    public function markInquiryReplied(string $id): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();
        Inquiry::markReplied((int) $id);
        View::flash('success', 'Pesan konsultasi ditandai telah ditindaklanjuti.');
        View::redirect('/admin/survei#inquiries');
    }

    public function users(): void
    {
        Auth::requireStaff();
        $users = User::all();

        View::render('admin/users', [
            'pageTitle' => 'Agen & Pelanggan — Griya Jaya Management',
            'adminMenu' => 'users',
            'users' => $users,
        ], 'layouts/admin');
    }

    public function storeUser(): void
    {
        Auth::requireStaff();
        Auth::verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'agent';
        $title = trim($_POST['title'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            View::flash('danger', 'Nama, email valid, dan password minimal 6 karakter wajib diisi.');
            View::redirect('/admin/pengguna');
        }
        if (User::findByEmail($email)) {
            View::flash('danger', 'Email tersebut sudah terdaftar dalam sistem.');
            View::redirect('/admin/pengguna');
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'role' => $role,
            'title' => $title,
        ]);

        View::flash('success', 'Akun pengguna baru (' . $name . ') berhasil ditambahkan.');
        View::redirect('/admin/pengguna');
    }

    public function reports(): void
    {
        Auth::requireStaff();
        $filters = [
            'from' => trim($_GET['from'] ?? date('Y-01-01')),
            'to' => trim($_GET['to'] ?? date('Y-m-d')),
            'status' => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];
        $transactions = Transaction::all($filters);

        $totalValue = 0;
        $completedValue = 0;
        $totalBookingFees = 0;
        foreach ($transactions as $t) {
            if ($t['status'] !== 'cancelled') {
                $totalValue += (int) $t['property_price'];
                $totalBookingFees += (int) $t['booking_fee'];
            }
            if ($t['status'] === 'completed') {
                $completedValue += (int) $t['property_price'];
            }
        }

        View::render('admin/reports', [
            'pageTitle' => 'Laporan Penjualan Properti — Griya Jaya Management',
            'adminMenu' => 'reports',
            'transactions' => $transactions,
            'filters' => $filters,
            'totalValue' => $totalValue,
            'completedValue' => $completedValue,
            'totalBookingFees' => $totalBookingFees,
        ], 'layouts/admin');
    }

    public function exportReportsCsv(): void
    {
        Auth::requireStaff();
        $filters = [
            'from' => trim($_GET['from'] ?? ''),
            'to' => trim($_GET['to'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];
        $rows = Transaction::all($filters);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Laporan_Penjualan_Griya_Jaya_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel Indonesia
        fputcsv($out, [
            'Kode Invoice', 'Tanggal', 'Kode Unit', 'Nama Properti', 'Kota',
            'Pembeli', 'Email', 'Telepon', 'Metode Bayar', 'Harga Properti (Rp)',
            'Booking Fee (Rp)', 'Uang Muka / DP (Rp)', 'Tenor (Thn)', 'Status',
        ]);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['invoice_code'],
                $r['transaction_date'],
                $r['property_code'],
                $r['property_title'],
                $r['location_city'],
                $r['buyer_name'],
                $r['buyer_email'],
                $r['buyer_phone'],
                $r['payment_method'],
                $r['property_price'],
                $r['booking_fee'],
                $r['down_payment'],
                $r['tenor_years'],
                $r['status'],
            ]);
        }
        fclose($out);
        exit;
    }

    private function extractPropertyInput(): array
    {
        $featuresRaw = trim($_POST['features_text'] ?? '');
        $features = array_values(array_filter(array_map('trim', preg_split('/[,\r\n]+/', $featuresRaw) ?: [])));
        $price = (int) preg_replace('/[^0-9]/', '', (string) ($_POST['price'] ?? '0'));

        return [
            'code' => trim($_POST['code'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'category' => trim($_POST['category'] ?? 'Rumah Mewah'),
            'status' => $_POST['status'] ?? 'available',
            'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'price' => $price,
            'location_city' => trim($_POST['location_city'] ?? ''),
            'location_district' => trim($_POST['location_district'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'land_area' => (int) ($_POST['land_area'] ?? 0),
            'building_area' => (int) ($_POST['building_area'] ?? 0),
            'bedrooms' => (int) ($_POST['bedrooms'] ?? 3),
            'bathrooms' => (int) ($_POST['bathrooms'] ?? 2),
            'carports' => (int) ($_POST['carports'] ?? 2),
            'floors' => (int) ($_POST['floors'] ?? 2),
            'certificate' => $_POST['certificate'] ?? 'SHM',
            'electricity_watt' => (int) ($_POST['electricity_watt'] ?? 4400),
            'year_built' => (int) ($_POST['year_built'] ?? date('Y')),
            'facing' => trim($_POST['facing'] ?? 'Utara'),
            'description' => trim($_POST['description'] ?? ''),
            'features' => $features,
            'agent_id' => !empty($_POST['agent_id']) ? (int) $_POST['agent_id'] : (int) Auth::user()['id'],
        ];
    }
}
