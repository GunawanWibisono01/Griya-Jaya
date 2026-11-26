<?php
use App\Core\Helpers;

$exportQuery = http_build_query(array_filter($filters));
?>
<!-- Filter & Export Bar -->
<div class="gj-card p-3 mb-4 no-print">
    <form action="/admin/laporan" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small mb-1">Dari Tanggal</label>
            <input type="date" name="from" class="form-control form-control-sm" value="<?= Helpers::e($filters['from']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Sampai Tanggal</label>
            <input type="date" name="to" class="form-control form-control-sm" value="<?= Helpers::e($filters['to']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Metode Bayar</label>
            <select name="payment_method" class="form-select form-select-sm">
                <option value="">Semua Metode</option>
                <option value="kpr" <?= $filters['payment_method'] === 'kpr' ? 'selected' : '' ?>>KPR Bank</option>
                <option value="cash_keras" <?= $filters['payment_method'] === 'cash_keras' ? 'selected' : '' ?>>Cash Keras</option>
                <option value="cash_bertahap" <?= $filters['payment_method'] === 'cash_bertahap' ? 'selected' : '' ?>>Cash Bertahap</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach ($appConfig['transaction_statuses'] as $k => $v): ?>
                    <option value="<?= Helpers::e($k) ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= Helpers::e($v['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex flex-wrap gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gj-primary btn-sm px-3">Tampilkan</button>
            <a href="/admin/laporan/export<?= $exportQuery ? '?' . $exportQuery : '' ?>" class="btn btn-gj-brass btn-sm px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
            </a>
            <button type="button" onclick="window.print()" class="btn btn-gj-outline btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
        </div>
    </form>
</div>

<!-- Print Header -->
<div class="d-none d-print-block mb-4 border-bottom pb-3">
    <h1 class="h4 font-serif mb-1">Laporan Penjualan Properti — Griya Jaya Realty</h1>
    <div class="small text-muted">Periode: <?= Helpers::indoDate($filters['from']) ?> s.d. <?= Helpers::indoDate($filters['to']) ?> &middot; Dicetak pada <?= Helpers::indoDate(date('Y-m-d'), true) ?></div>
</div>

<!-- Report KPI Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-label">Total Nilai Penjualan (Aktif + Lunas)</div>
            <div class="kpi-value"><?= Helpers::rupiah($totalValue) ?></div>
            <div class="small text-muted"><?= count($transactions) ?> transaksi tercatat pada periode ini</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-label">Realisasi Penjualan Lunas</div>
            <div class="kpi-value" style="color:var(--gj-forest);"><?= Helpers::rupiah($completedValue) ?></div>
            <div class="small text-muted">Transaksi berstatus Lunas / Selesai</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-label">Total Tanda Jadi (Booking Fee)</div>
            <div class="kpi-value"><?= Helpers::rupiah($totalBookingFees) ?></div>
            <div class="small text-muted">Akumulasi dana booking masuk</div>
        </div>
    </div>
</div>

<!-- Report Data Table -->
<div class="gj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Invoice</th>
                    <th>Properti</th>
                    <th>Pembeli</th>
                    <th>Metode</th>
                    <th class="text-end">Harga Unit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi pada rentang periode yang dipilih.</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $t): ?>
                        <?php $st = Helpers::statusMeta('transaction_statuses', $t['status']); ?>
                        <tr>
                            <td class="small text-nowrap"><?= Helpers::indoDate($t['transaction_date']) ?></td>
                            <td class="small fw-semibold tabular-nums"><?= Helpers::e($t['invoice_code']) ?></td>
                            <td class="small">
                                <div class="fw-medium"><?= Helpers::e($t['property_title']) ?></div>
                                <div class="text-muted"><?= Helpers::e($t['location_city']) ?></div>
                            </td>
                            <td class="small"><?= Helpers::e($t['buyer_name']) ?></td>
                            <td class="small text-uppercase"><?= Helpers::e(str_replace('_', ' ', $t['payment_method'])) ?></td>
                            <td class="text-end fw-semibold tabular-nums"><?= Helpers::rupiah($t['property_price']) ?></td>
                            <td><span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
