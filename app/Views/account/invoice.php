<?php
use App\Core\Helpers;

$st = Helpers::statusMeta('transaction_statuses', $trx['status']);
?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="<?= $currentUser ? (in_array($currentUser['role'], ['admin', 'agent'], true) ? '/admin/transaksi' : '/akun') : '/properti/' . Helpers::e($trx['property_slug']) ?>" class="btn btn-gj-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <button type="button" onclick="window.print()" class="btn btn-gj-primary btn-sm px-4">
        <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<div class="gj-card p-4 p-md-5 bg-white">
    <!-- Official Letterhead -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start border-bottom pb-4 mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="/assets/images/logo-griya-jaya.svg" alt="Logo Griya Jaya" width="40" height="40">
                <div>
                    <div class="font-serif fs-4 fw-semibold lh-1">Griya Jaya Realty</div>
                    <div class="text-muted text-uppercase" style="font-size:0.65rem; letter-spacing:0.2em;"><?= Helpers::e($appConfig['company']['legal_name']) ?></div>
                </div>
            </div>
            <div class="small text-muted" style="max-width: 390px;">
                <?= Helpers::e($appConfig['company']['address']) ?><br>
                Kontak: <?= Helpers::e($appConfig['company']['contact_person']) ?> &middot; <?= Helpers::e($appConfig['company']['phone']) ?> &middot; <?= Helpers::e($appConfig['company']['email']) ?>
            </div>
        </div>
        <div class="text-md-end">
            <div class="eyebrow mb-1">Dokumen Resmi</div>
            <h1 class="h4 font-serif mb-1">Surat Pemesanan Rumah (SPR)</h1>
            <div class="fw-semibold tabular-nums"><?= Helpers::e($trx['invoice_code']) ?></div>
            <div class="small text-muted mb-2">Tanggal: <?= Helpers::indoDate($trx['transaction_date']) ?></div>
            <span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span>
        </div>
    </div>

    <!-- Buyer & Unit Info -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="p-3 rounded border h-100">
                <div class="eyebrow mb-2">Data Pemesan / Pembeli</div>
                <div class="fw-semibold"><?= Helpers::e($trx['buyer_name']) ?></div>
                <div class="small text-muted">Email: <?= Helpers::e($trx['buyer_email']) ?></div>
                <div class="small text-muted">Telepon: <?= Helpers::e($trx['buyer_phone']) ?></div>
                <?php if (!empty($trx['buyer_nik'])): ?>
                    <div class="small text-muted">NIK: <?= Helpers::e($trx['buyer_nik']) ?></div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 rounded border h-100">
                <div class="eyebrow mb-2">Detail Unit Properti</div>
                <div class="fw-semibold"><?= Helpers::e($trx['property_title']) ?> (<?= Helpers::e($trx['property_code']) ?>)</div>
                <div class="small text-muted"><?= Helpers::e($trx['property_address']) ?></div>
                <div class="small text-muted mt-1">
                    LT <?= (int) $trx['land_area'] ?> m&sup2; &middot; LB <?= (int) $trx['building_area'] ?> m&sup2; &middot; Legalitas: <strong><?= Helpers::e($trx['certificate']) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Breakdown -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase">
                    <th>Uraian Transaksi</th>
                    <th class="text-end" style="width: 240px;">Nominal (IDR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Harga Kesepakatan Unit Properti</strong>
                        <div class="small text-muted">Skema Pembayaran: <?= Helpers::e($appConfig['payment_methods'][$trx['payment_method']] ?? $trx['payment_method']) ?></div>
                    </td>
                    <td class="text-end fw-semibold tabular-nums"><?= Helpers::rupiah($trx['property_price']) ?></td>
                </tr>
                <tr>
                    <td>
                        <strong>Tanda Jadi (Booking Fee)</strong>
                        <div class="small text-muted">Mengunci unit eksklusif selama masa verifikasi berkas &amp; DP.</div>
                    </td>
                    <td class="text-end fw-semibold tabular-nums text-success"><?= Helpers::rupiah($trx['booking_fee']) ?></td>
                </tr>
                <tr>
                    <td>
                        <strong>Rencana Uang Muka (DP) / Pelunasan Awal</strong>
                    </td>
                    <td class="text-end tabular-nums"><?= Helpers::rupiah($trx['down_payment']) ?></td>
                </tr>
                <?php if ((int) $trx['tenor_years'] > 0 && (int) $trx['monthly_estimate'] > 0): ?>
                    <tr>
                        <td>
                            <strong>Estimasi Angsuran (Tenor <?= (int) $trx['tenor_years'] ?> Tahun)</strong>
                        </td>
                        <td class="text-end tabular-nums"><?= Helpers::rupiah($trx['monthly_estimate']) ?> / bulan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bank Transfer Instruction -->
    <div class="p-3 rounded mb-4 small" style="background: var(--gj-brass-soft); border: 1px solid rgba(169,132,79,0.25);">
        <div class="fw-semibold mb-1"><i class="bi bi-bank me-1"></i>Instruksi Pembayaran Resmi</div>
        Pembayaran Tanda Jadi (Booking Fee) dan Uang Muka hanya dianggap sah apabila ditransfer ke rekening resmi perusahaan:<br>
        <strong><?= Helpers::e($appConfig['company']['bank_name']) ?> &mdash; No. Rekening <?= Helpers::e($appConfig['company']['bank_account']) ?></strong> a.n. <strong><?= Helpers::e($appConfig['company']['bank_holder']) ?></strong> dengan mencantumkan kode <strong><?= Helpers::e($trx['invoice_code']) ?></strong> pada berita transfer.
    </div>

    <?php if (!empty($trx['notes'])): ?>
        <div class="small text-muted mb-4">
            <strong>Catatan Transaksi:</strong> <?= Helpers::e($trx['notes']) ?>
        </div>
    <?php endif; ?>

    <!-- Signatures -->
    <div class="row pt-4 text-center small">
        <div class="col-6">
            <div class="text-muted mb-5">Pemesan / Pembeli,</div>
            <div class="fw-semibold text-decoration-underline"><?= Helpers::e($trx['buyer_name']) ?></div>
        </div>
        <div class="col-6">
            <div class="text-muted mb-5">Disetujui oleh Griya Jaya Realty,</div>
            <div class="fw-semibold text-decoration-underline"><?= Helpers::e($trx['agent_name'] ?: 'Manajemen Penjualan') ?></div>
        </div>
    </div>
</div>
