<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<div class="gj-card p-3 mb-4">
    <form action="/admin/properti" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control form-control-sm" value="<?= Helpers::e($filters['q']) ?>" placeholder="Cari judul, kode unit, kota...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-sm">
                <option value="">Semua Tipe Properti</option>
                <?php foreach ($appConfig['categories'] as $cat): ?>
                    <option value="<?= Helpers::e($cat) ?>" <?= $filters['category'] === $cat ? 'selected' : '' ?>><?= Helpers::e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="available" <?= $filters['status'] === 'available' ? 'selected' : '' ?>>Tersedia</option>
                <option value="booked" <?= $filters['status'] === 'booked' ? 'selected' : '' ?>>Dipesan</option>
                <option value="sold" <?= $filters['status'] === 'sold' ? 'selected' : '' ?>>Terjual</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gj-primary btn-sm px-3">Filter</button>
            <a href="/admin/properti" class="btn btn-gj-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="gj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table gj-table mb-0">
            <thead>
                <tr>
                    <th>Unit Properti</th>
                    <th>Lokasi &amp; Tipe</th>
                    <th>Spesifikasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($properties)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data properti yang sesuai filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($properties as $p): ?>
                        <?php $st = Helpers::statusMeta('property_statuses', $p['status']); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= Helpers::e($p['main_image']) ?>" alt="" class="rounded object-fit-cover flex-shrink-0" style="width:68px; height:50px;">
                                    <div>
                                        <div class="fw-semibold">
                                            <?= Helpers::e($p['title']) ?>
                                            <?php if (!empty($p['is_featured'])): ?>
                                                <i class="bi bi-star-fill text-warning ms-1" title="Unggulan"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted"><?= Helpers::e($p['code']) ?> &middot; <?= Helpers::e($p['certificate']) ?> &middot; <?= (int) $p['views_count'] ?> views</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= Helpers::e($p['location_district']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($p['location_city']) ?> &middot; <?= Helpers::e($p['category']) ?></div>
                            </td>
                            <td class="small">
                                LT <?= (int) $p['land_area'] ?>m&sup2; / LB <?= (int) $p['building_area'] ?>m&sup2;<br>
                                <span class="text-muted"><?= (int) $p['bedrooms'] ?> KT &middot; <?= (int) $p['bathrooms'] ?> KM &middot; <?= (int) $p['carports'] ?> Carport</span>
                            </td>
                            <td class="fw-semibold tabular-nums" style="color:var(--gj-forest);"><?= Helpers::rupiah($p['price']) ?></td>
                            <td><span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="/properti/<?= Helpers::e($p['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat Publik"><i class="bi bi-eye"></i></a>
                                <a href="/admin/properti/<?= (int) $p['id'] ?>/edit" class="btn btn-sm btn-outline-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="/admin/properti/<?= (int) $p['id'] ?>/hapus" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit properti ini beserta data terkait?');">
                                    <?= Auth::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
