<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<div class="gj-card overflow-hidden mb-5">
    <div class="p-4 border-bottom">
        <h2 class="h5 font-serif mb-0">Permintaan Jadwal Survei Lokasi (Private Viewing)</h2>
    </div>
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Tamu / Calon Pembeli</th>
                    <th>Unit Properti</th>
                    <th>Jadwal Kunjungan</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($visits)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada permintaan jadwal survei.</td></tr>
                <?php else: ?>
                    <?php foreach ($visits as $v): ?>
                        <?php $vs = Helpers::statusMeta('visit_statuses', $v['status']); ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= Helpers::e($v['visitor_name']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($v['visitor_phone']) ?> &middot; <?= Helpers::e($v['visitor_email']) ?></div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= Helpers::e($v['property_title']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($v['location_district']) ?>, <?= Helpers::e($v['location_city']) ?></div>
                            </td>
                            <td class="text-nowrap">
                                <div class="fw-semibold"><?= Helpers::indoDate($v['visit_date']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($v['visit_time']) ?></div>
                            </td>
                            <td class="small text-muted" style="max-width: 240px;"><?= Helpers::e($v['notes'] ?: '-') ?></td>
                            <td><span class="gj-status <?= Helpers::e($vs['badge']) ?>"><?= Helpers::e($vs['label']) ?></span></td>
                            <td class="text-end">
                                <form action="/admin/survei/<?= (int) $v['id'] ?>/status" method="POST" class="d-inline-flex gap-1">
                                    <?= Auth::csrfField() ?>
                                    <select name="status" class="form-select form-select-sm" style="width: 135px;">
                                        <option value="pending" <?= $v['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="confirmed" <?= $v['status'] === 'confirmed' ? 'selected' : '' ?>>Konfirmasi</option>
                                        <option value="completed" <?= $v['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="cancelled" <?= $v['status'] === 'cancelled' ? 'selected' : '' ?>>Batalkan</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-gj-primary">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Client Inquiries -->
<div id="inquiries" class="gj-card overflow-hidden">
    <div class="p-4 border-bottom">
        <h2 class="h5 font-serif mb-0">Pesan Konsultasi Klien Masuk</h2>
    </div>
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Topik &amp; Pesan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inquiries)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pesan konsultasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($inquiries as $inq): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= Helpers::e($inq['name']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($inq['email']) ?><br><?= Helpers::e($inq['phone']) ?></div>
                            </td>
                            <td style="max-width: 380px;">
                                <div class="fw-semibold small mb-1"><?= Helpers::e($inq['subject']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($inq['message']) ?></div>
                            </td>
                            <td class="small text-muted text-nowrap"><?= Helpers::indoDate($inq['created_at'], true) ?></td>
                            <td>
                                <span class="gj-status <?= $inq['status'] === 'replied' ? 'status-available' : 'status-booked' ?>">
                                    <?= $inq['status'] === 'replied' ? 'Ditindaklanjuti' : 'Baru' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($inq['status'] !== 'replied'): ?>
                                    <form action="/admin/konsultasi/<?= (int) $inq['id'] ?>/balas" method="POST">
                                        <?= Auth::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-gj-outline">Tandai Selesai</button>
                                    </form>
                                <?php else: ?>
                                    <span class="small text-muted"><i class="bi bi-check-all"></i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
