<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h5 font-serif mb-0">Direktori Tim Advisory &amp; Pelanggan</h2>
        <div class="small text-muted">Total <?= count($users) ?> akun terdaftar dalam sistem.</div>
    </div>
    <button type="button" class="btn btn-gj-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus me-1"></i> Tambah Agen / Staff
    </button>
</div>

<div class="gj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Kontak</th>
                    <th>Peran</th>
                    <th>Aktivitas</th>
                    <th>Bergabung</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <?php
                    $roleBadge = match ($u['role']) {
                        'admin' => 'status-sold',
                        'agent' => 'status-booked',
                        default => 'status-available',
                    };
                    $roleLabel = match ($u['role']) {
                        'admin' => 'Administrator',
                        'agent' => 'Property Advisor',
                        default => 'Pembeli / Klien',
                    };
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle"><?= Helpers::e($u['avatar_initials']) ?></div>
                                <div>
                                    <div class="fw-semibold"><?= Helpers::e($u['name']) ?></div>
                                    <div class="small text-muted"><?= Helpers::e($u['title']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div><?= Helpers::e($u['email']) ?></div>
                            <div class="text-muted"><?= Helpers::e($u['phone'] ?: '-') ?></div>
                        </td>
                        <td><span class="gj-status <?= $roleBadge ?>"><?= $roleLabel ?></span></td>
                        <td class="small text-muted">
                            <?php if ($u['role'] === 'customer'): ?>
                                <?= (int) $u['total_orders'] ?> transaksi pembelian
                            <?php else: ?>
                                <?= (int) $u['total_listings'] ?> unit dikelola
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted"><?= Helpers::indoDate($u['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title font-serif">Tambah Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/pengguna/tambah" method="POST">
                <?= Auth::csrfField() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="+62 812...">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Peran Sistem</label>
                            <select name="role" class="form-select">
                                <option value="agent">Property Advisor (Agen)</option>
                                <option value="admin">Administrator</option>
                                <option value="customer">Pembeli / Klien</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan / Gelar</label>
                        <input type="text" name="title" class="form-control" placeholder="Senior Property Consultant">
                    </div>
                    <div>
                        <label class="form-label">Kata Sandi *</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gj-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gj-primary btn-sm px-4">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
