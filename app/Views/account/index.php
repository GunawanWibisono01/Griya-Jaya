<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<section class="gj-page-header">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-circle" style="width:56px;height:56px;font-size:1.15rem;"><?= Helpers::e($user['avatar_initials']) ?></div>
                <div>
                    <span class="eyebrow">Portal Klien</span>
                    <h1 class="h3 font-serif mb-0"><?= Helpers::e($user['name']) ?></h1>
                    <div class="small text-muted"><?= Helpers::e($user['email']) ?> &middot; <?= Helpers::e($user['phone']) ?></div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <?php if (in_array($user['role'], ['admin', 'agent'], true)): ?>
                    <a href="/admin" class="btn btn-gj-brass btn-sm px-3">Buka Panel Manajemen</a>
                <?php endif; ?>
                <a href="/properti" class="btn btn-gj-primary btn-sm px-3">Jelajahi Unit Baru</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- 1. Pesanan & Transaksi -->
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 font-serif mb-0">Riwayat Pemesanan &amp; Transaksi Properti</h2>
                <span class="small text-muted"><?= count($transactions) ?> transaksi</span>
            </div>

            <?php if (empty($transactions)): ?>
                <div class="gj-card p-4 text-center">
                    <p class="text-muted small mb-3">Anda belum memiliki pengajuan pemesanan rumah.</p>
                    <a href="/properti" class="btn btn-gj-outline btn-sm">Mulai Cari Hunian</a>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($transactions as $t): ?>
                        <?php $st = Helpers::statusMeta('transaction_statuses', $t['status']); ?>
                        <div class="gj-card p-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-2">
                                    <img src="<?= Helpers::e($t['property_image']) ?>" alt="<?= Helpers::e($t['property_title']) ?>" class="w-100 rounded object-fit-cover" style="aspect-ratio: 4/3;">
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="small fw-semibold text-muted"><?= Helpers::e($t['invoice_code']) ?></span>
                                        <span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span>
                                    </div>
                                    <h3 class="h5 font-serif mb-1">
                                        <a href="/properti/<?= Helpers::e($t['property_slug']) ?>" class="text-decoration-none text-dark"><?= Helpers::e($t['property_title']) ?></a>
                                    </h3>
                                    <div class="small text-muted mb-2">
                                        <?= Helpers::e($t['location_district']) ?>, <?= Helpers::e($t['location_city']) ?> &middot; Tanggal: <?= Helpers::indoDate($t['transaction_date']) ?>
                                    </div>
                                    <div class="small">
                                        Metode: <strong><?= Helpers::e($appConfig['payment_methods'][$t['payment_method']] ?? $t['payment_method']) ?></strong> &middot;
                                        Booking Fee: <strong class="tabular-nums"><?= Helpers::rupiah($t['booking_fee']) ?></strong>
                                    </div>
                                    <?php if (!empty($t['notes'])): ?>
                                        <div class="small text-muted mt-1"><i class="bi bi-chat-left-text me-1"></i><?= Helpers::e($t['notes']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="small text-muted">Harga Unit</div>
                                    <div class="h5 fw-bold tabular-nums mb-3" style="color:var(--gj-forest);"><?= Helpers::rupiah($t['property_price']) ?></div>

                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                        <a href="/transaksi/<?= (int) $t['id'] ?>/invoice" target="_blank" class="btn btn-gj-outline btn-sm">
                                            <i class="bi bi-printer me-1"></i> Cetak SPR / Invoice
                                        </a>
                                        <?php if ($t['status'] === 'pending'): ?>
                                            <button type="button" class="btn btn-gj-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proofModal<?= (int) $t['id'] ?>">
                                                <i class="bi bi-upload me-1"></i> <?= !empty($t['payment_proof']) ? 'Perbarui Bukti' : 'Unggah Bukti Bayar' ?>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($t['payment_proof'])): ?>
                                        <div class="mt-2">
                                            <a href="<?= Helpers::e($t['payment_proof']) ?>" target="_blank" class="small text-success text-decoration-none">
                                                <i class="bi bi-check-circle me-1"></i>Lihat Bukti Transfer Terunggah
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Proof Modal -->
                        <div class="modal fade" id="proofModal<?= (int) $t['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title font-serif">Unggah Bukti Pembayaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="/akun/transaksi/<?= (int) $t['id'] ?>/bukti" method="POST" enctype="multipart/form-data">
                                        <?= Auth::csrfField() ?>
                                        <div class="modal-body">
                                            <div class="p-3 rounded mb-3 small" style="background: var(--gj-surface-alt);">
                                                <div class="fw-semibold mb-1">Rekening Resmi <?= Helpers::e($appConfig['company']['bank_name']) ?></div>
                                                <div>No. Rek: <strong><?= Helpers::e($appConfig['company']['bank_account']) ?></strong></div>
                                                <div>a.n. <?= Helpers::e($appConfig['company']['bank_holder']) ?></div>
                                                <div class="mt-1">Nominal Booking Fee: <strong class="text-success"><?= Helpers::rupiah($t['booking_fee']) ?></strong></div>
                                            </div>
                                            <label class="form-label">Pilih File Bukti Transfer (JPG / PNG / WEBP)</label>
                                            <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-gj-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-gj-primary btn-sm">Unggah Bukti</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- 2. Jadwal Survei -->
        <div class="mb-5">
            <h2 class="h4 font-serif mb-3">Jadwal Private Viewing / Survei Lokasi</h2>
            <?php if (empty($visits)): ?>
                <div class="gj-card p-4 text-muted small">Belum ada jadwal survei lokasi yang tercatat.</div>
            <?php else: ?>
                <div class="gj-card overflow-hidden">
                    <div class="table-responsive">
                        <table class="table gj-table mb-0">
                            <thead>
                                <tr>
                                    <th>Properti</th>
                                    <th>Tanggal &amp; Jam</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visits as $v): ?>
                                    <?php $vs = Helpers::statusMeta('visit_statuses', $v['status']); ?>
                                    <tr>
                                        <td>
                                            <a href="/properti/<?= Helpers::e($v['property_slug']) ?>" class="fw-semibold text-dark text-decoration-none"><?= Helpers::e($v['property_title']) ?></a>
                                            <div class="small text-muted"><?= Helpers::e($v['location_district']) ?>, <?= Helpers::e($v['location_city']) ?></div>
                                        </td>
                                        <td><?= Helpers::indoDate($v['visit_date']) ?> &middot; <strong><?= Helpers::e($v['visit_time']) ?></strong></td>
                                        <td class="small text-muted"><?= Helpers::e($v['notes'] ?: '-') ?></td>
                                        <td><span class="gj-status <?= Helpers::e($vs['badge']) ?>"><?= Helpers::e($vs['label']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- 3. Koleksi Favorit -->
        <div>
            <h2 class="h4 font-serif mb-3">Hunian Tersimpan (Favorit)</h2>
            <?php if (empty($favorites)): ?>
                <div class="gj-card p-4 text-muted small">Belum ada properti yang disimpan ke daftar favorit.</div>
            <?php else: ?>
                <?php $favIds = array_map('intval', array_column($favorites, 'id')); ?>
                <div class="row g-4">
                    <?php foreach ($favorites as $item): ?>
                        <div class="col-md-6 col-lg-4">
                            <?php require VIEW_PATH . '/properties/_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
