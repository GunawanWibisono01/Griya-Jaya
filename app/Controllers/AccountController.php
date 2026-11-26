<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helpers;
use App\Core\View;
use App\Models\Favorite;
use App\Models\SiteVisit;
use App\Models\Transaction;

class AccountController
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $transactions = Transaction::all(['buyer_id' => $user['id']]);
        $visits = SiteVisit::all(['user_id' => $user['id']]);
        $favorites = Favorite::listForUser((int) $user['id']);

        View::render('account/index', [
            'pageTitle' => 'Portal Klien Saya — Griya Jaya Realty',
            'user' => $user,
            'transactions' => $transactions,
            'visits' => $visits,
            'favorites' => $favorites,
            'solidHeader' => true,
        ]);
    }

    public function uploadProof(string $id): void
    {
        Auth::requireLogin();
        Auth::verifyCsrf();

        $trx = Transaction::find((int) $id);
        $user = Auth::user();
        if (!$trx || ((int) $trx['buyer_id'] !== (int) $user['id'] && !Auth::isStaff())) {
            View::flash('danger', 'Transaksi tidak ditemukan atau akses ditolak.');
            View::redirect('/akun');
        }

        $uploaded = Helpers::handleImageUpload($_FILES['payment_proof'] ?? [], 'payments');
        if (!$uploaded) {
            View::flash('danger', 'Gagal mengunggah bukti pembayaran. Pastikan file berformat JPG, PNG, atau WEBP maksimal 8MB.');
            View::redirect('/akun');
        }

        Transaction::updateProof((int) $trx['id'], $uploaded);
        View::flash('success', 'Bukti transfer berhasil diunggah! Tim keuangan Griya Jaya akan segera memverifikasi pembayaran Anda.');
        View::redirect('/akun');
    }

    public function invoice(string $id): void
    {
        $trx = Transaction::find((int) $id);
        if (!$trx) {
            http_response_code(404);
            View::render('home/not_found', ['pageTitle' => 'Invoice Tidak Ditemukan', 'solidHeader' => true]);
            return;
        }

        $user = Auth::user();
        $token = $_GET['token'] ?? '';
        $validGuestToken = $token !== '' && hash_equals(md5($trx['buyer_email'] . '|' . $trx['id']), $token);

        if (!$validGuestToken) {
            if (!$user || (!Auth::isStaff() && (int) $trx['buyer_id'] !== (int) $user['id'])) {
                View::flash('warning', 'Silakan masuk untuk melihat Surat Pemesanan Rumah (SPR) Anda.');
                View::redirect('/login?redirect=' . urlencode('/transaksi/' . $trx['id'] . '/invoice'));
            }
        }

        View::render('account/invoice', [
            'pageTitle' => 'Surat Pemesanan Rumah ' . $trx['invoice_code'] . ' — Griya Jaya Realty',
            'trx' => $trx,
        ], 'layouts/print');
    }
}
