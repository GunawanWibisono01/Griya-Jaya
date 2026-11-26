<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<div class="gj-card p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-lg-9">
            <form action="/admin/transaksi" method="GET" class="row g-2">
                <div class="col-12 col-sm-5">
                    <input type="text" name="q" class="form-control form-control-sm" value="<?= Helpers::e($filters['q']) ?>" placeholder="Cari invoice, pembeli, unit...">
                </div>
                <div class="col-7 col-sm-4">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <?php foreach ($appConfig['transaction_statuses'] as $k => $v): ?>
                            <option value="<?= Helpers::e($k) ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= Helpers::e($v['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-5 col-sm-3 d-flex gap-1">
                    <button type="submit" class="btn btn-gj-primary btn-sm flex-grow-1">Filter</button>
                    <a href="/admin/transaksi" class="btn btn-gj-outline btn-sm">Reset</a>
                </div>
            </form>
        </div>
        <div class="col-lg-3 d-grid d-lg-flex justify-content-lg-end">
            <button type="button" class="btn btn-gj-brass btn-sm px-3 text-nowrap" data-bs-toggle="modal" data-bs-target="#addManualTrxModal">
                <i class="bi bi-plus-circle me-1"></i> Catat Penjualan Manual
            </button>
        </div>
    </div>
</div>

<div class="gj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Invoice &amp; Tgl</th>
                    <th>Pembeli</th>
                    <th>Unit Properti</th>
                    <th>Metode &amp; Nilai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data transaksi penjualan.</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $t): ?>
                        <?php $st = Helpers::statusMeta('transaction_statuses', $t['status']); ?>
                        <tr>
                            <td class="small">
                                <div class="fw-semibold tabular-nums"><?= Helpers::e($t['invoice_code']) ?></div>
                                <div class="text-muted"><?= Helpers::indoDate($t['transaction_date']) ?></div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= Helpers::e($t['buyer_name']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($t['buyer_phone']) ?></div>
                                <?php if (!empty($t['payment_proof'])): ?>
                                    <a href="<?= Helpers::e($t['payment_proof']) ?>" target="_blank" class="small text-success text-decoration-none"><i class="bi bi-image me-1"></i>Lihat Bukti Transfer</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= Helpers::e($t['property_title']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($t['property_code']) ?> &middot; <?= Helpers::e($t['location_city']) ?></div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold tabular-nums" style="color:var(--gj-forest);"><?= Helpers::rupiah($t['property_price']) ?></div>
                                <div class="text-muted">
                                    <?= Helpers::e(strtoupper(str_replace('_', ' ', $t['payment_method']))) ?> &middot; Booking <?= Helpers::shortRupiah($t['booking_fee']) ?>
                                </div>
                            </td>
                            <td><span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="/transaksi/<?= (int) $t['id'] ?>/invoice" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak SPR / Invoice"><i class="bi bi-printer"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#statusModal<?= (int) $t['id'] ?>">
                                    Perbarui Status
                                </button>
                            </td>
                        </tr>

                        <!-- Update Status Modal -->
                        <div class="modal fade" id="statusModal<?= (int) $t['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title font-serif">Update Status: <?= Helpers::e($t['invoice_code']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="/admin/transaksi/<?= (int) $t['id'] ?>/status" method="POST">
                                        <?= Auth::csrfField() ?>
                                        <div class="modal-body">
                                            <div class="small text-muted mb-3">
                                                Unit: <strong><?= Helpers::e($t['property_title']) ?></strong><br>
                                                Status unit akan disinkronkan otomatis (<em>DP/KPR &rarr; Dipesan, Lunas &rarr; Terjual, Batal &rarr; Tersedia</em>).
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status Transaksi Baru</label>
                                                <select name="status" class="form-select">
                                                    <?php foreach ($appConfig['transaction_statuses'] as $sk => $sv): ?>
                                                        <option value="<?= Helpers::e($sk) ?>" <?= $t['status'] === $sk ? 'selected' : '' ?>><?= Helpers::e($sv['label']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label">Catatan Verifikasi / Progres</label>
                                                <textarea name="notes" rows="3" class="form-control"><?= Helpers::e($t['notes'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-gj-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-gj-primary btn-sm">Simpan Status</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Manual Offline Sale Modal -->
<div class="modal fade" id="addManualTrxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title font-serif">Catat Transaksi Penjualan Manual (Walk-In / Galeri)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/transaksi/tambah" method="POST">
                <?= Auth::csrfField() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Pilih Unit Properti Tersedia *</label>
                            <select name="property_id" class="form-select" required>
                                <?php foreach ($availableProperties as $ap): ?>
                                    <option value="<?= (int) $ap['id'] ?>"><?= Helpers::e($ap['code']) ?> — <?= Helpers::e($ap['title']) ?> (<?= Helpers::shortRupiah($ap['price']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap Pembeli *</label>
                            <input type="text" name="buyer_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Pembeli *</label>
                            <input type="email" name="buyer_email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon / WhatsApp *</label>
                            <input type="text" name="buyer_phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK KTP</label>
                            <input type="text" name="buyer_nik" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="kpr">KPR Bank</option>
                                <option value="cash_keras">Cash Keras</option>
                                <option value="cash_bertahap">Cash Bertahap</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Booking Fee (Rp)</label>
                            <input type="number" name="booking_fee" class="form-control" value="25000000">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Awal</label>
                            <select name="status" class="form-select">
                                <option value="dp_verified">DP Terverifikasi</option>
                                <option value="kpr_process">Proses KPR / Akad</option>
                                <option value="completed">Lunas / Selesai</option>
                                <option value="pending">Menunggu Verifikasi</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="notes" class="form-control" placeholder="Transaksi langsung di Marketing Gallery...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gj-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gj-primary btn-sm px-4">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
