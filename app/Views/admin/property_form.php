<?php
use App\Core\Auth;
use App\Core\Helpers;

$isEdit = !empty($property);
$action = $isEdit ? '/admin/properti/' . (int) $property['id'] . '/edit' : '/admin/properti/tambah';
$p = $property ?: [];
$featuresText = !empty($p['features']) ? implode(', ', $p['features']) : 'Smart Home System, Kolam Renang, Keamanan 24 Jam, Taman Asri';

$presetPhotos = [
    '/assets/images/properties/menteng-pavilion.jpg' => 'Arsitektur Neo-Klasik Travertine (Menteng)',
    '/assets/images/properties/pondok-indah-villa.jpg' => 'Villa Modern Kantilever & Kolam (Pondok Indah)',
    '/assets/images/properties/bsd-japandi.jpg' => 'Rumah Minimalis Japandi 2 Lantai (BSD)',
    '/assets/images/properties/kemang-courtyard.jpg' => 'Hunian Tropis Courtyard Roster (Kemang)',
    '/assets/images/properties/canggu-sanctuary.jpg' => 'Villa Tropis Sunken Pool (Canggu Bali)',
    '/assets/images/properties/dago-hillside.jpg' => 'Hunian Kaca & Batu Basal Lereng (Dago)',
    '/assets/images/properties/pik-waterfront.jpg' => 'Townhouse 3 Lantai Waterfront (PIK 2)',
    '/assets/images/properties/alam-sutera-residence.jpg' => 'Hunian Sandstone Hook Modern (Alam Sutera)',
];
?>
<div class="mb-3">
    <a href="/admin/properti" class="btn btn-gj-outline btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Inventaris</a>
</div>

<form action="<?= $action ?>" method="POST" enctype="multipart/form-data" class="gj-card p-4 p-md-5">
    <?= Auth::csrfField() ?>
    <div class="row g-4">
        <div class="col-12">
            <h2 class="h4 font-serif mb-1"><?= $isEdit ? 'Edit Data Unit Properti' : 'Tambah Unit Rumah Baru' ?></h2>
            <p class="small text-muted mb-0">Lengkapi spesifikasi arsitektur, harga penawaran, dan dokumentasi visual unit.</p>
        </div>

        <div class="col-md-8">
            <label class="form-label">Nama / Judul Properti *</label>
            <input type="text" name="title" class="form-control" required value="<?= Helpers::e($p['title'] ?? '') ?>" placeholder="Contoh: Senopati Private Courtyard Residence">
        </div>
        <div class="col-md-4">
            <label class="form-label">Kode Unit (Otomatis jika kosong)</label>
            <input type="text" name="code" class="form-control" value="<?= Helpers::e($p['code'] ?? '') ?>" <?= $isEdit ? 'readonly' : '' ?> placeholder="GJ-2026-009">
        </div>

        <div class="col-md-4">
            <label class="form-label">Kategori *</label>
            <select name="category" class="form-select" required>
                <?php foreach ($appConfig['categories'] as $cat): ?>
                    <option value="<?= Helpers::e($cat) ?>" <?= ($p['category'] ?? '') === $cat ? 'selected' : '' ?>><?= Helpers::e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga Penawaran (Rp) *</label>
            <input type="number" name="price" class="form-control tabular-nums" required min="100000000" step="50000000" value="<?= Helpers::e($p['price'] ?? 4500000000) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status Ketersediaan</label>
            <select name="status" class="form-select">
                <option value="available" <?= ($p['status'] ?? 'available') === 'available' ? 'selected' : '' ?>>Tersedia</option>
                <option value="booked" <?= ($p['status'] ?? '') === 'booked' ? 'selected' : '' ?>>Dipesan</option>
                <option value="sold" <?= ($p['status'] ?? '') === 'sold' ? 'selected' : '' ?>>Terjual</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Kota / Provinsi *</label>
            <input type="text" name="location_city" class="form-control" required value="<?= Helpers::e($p['location_city'] ?? 'Jakarta Selatan') ?>" placeholder="Jakarta Selatan">
        </div>
        <div class="col-md-4">
            <label class="form-label">Kecamatan / Kawasan *</label>
            <input type="text" name="location_district" class="form-control" required value="<?= Helpers::e($p['location_district'] ?? '') ?>" placeholder="Senopati / Pondok Indah">
        </div>
        <div class="col-md-4">
            <label class="form-label">Advisor Penanggung Jawab</label>
            <select name="agent_id" class="form-select">
                <?php foreach ($agents as $ag): ?>
                    <option value="<?= (int) $ag['id'] ?>" <?= (int) ($p['agent_id'] ?? 0) === (int) $ag['id'] ? 'selected' : '' ?>>
                        <?= Helpers::e($ag['name']) ?> (<?= Helpers::e(ucfirst($ag['role'])) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Alamat Lengkap *</label>
            <input type="text" name="address" class="form-control" required value="<?= Helpers::e($p['address'] ?? '') ?>" placeholder="Jl. ...">
        </div>

        <!-- Specs Row -->
        <div class="col-6 col-md-2">
            <label class="form-label">Luas Tanah (m&sup2;)</label>
            <input type="number" name="land_area" class="form-control" required value="<?= (int) ($p['land_area'] ?? 240) ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Luas Bangunan (m&sup2;)</label>
            <input type="number" name="building_area" class="form-control" required value="<?= (int) ($p['building_area'] ?? 300) ?>">
        </div>
        <div class="col-4 col-md-2">
            <label class="form-label">Kamar Tidur</label>
            <input type="number" name="bedrooms" class="form-control" value="<?= (int) ($p['bedrooms'] ?? 4) ?>">
        </div>
        <div class="col-4 col-md-2">
            <label class="form-label">Kamar Mandi</label>
            <input type="number" name="bathrooms" class="form-control" value="<?= (int) ($p['bathrooms'] ?? 3) ?>">
        </div>
        <div class="col-4 col-md-2">
            <label class="form-label">Carport</label>
            <input type="number" name="carports" class="form-control" value="<?= (int) ($p['carports'] ?? 2) ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label">Lantai</label>
            <input type="number" name="floors" class="form-control" value="<?= (int) ($p['floors'] ?? 2) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Sertifikat</label>
            <select name="certificate" class="form-select">
                <option value="SHM" <?= ($p['certificate'] ?? 'SHM') === 'SHM' ? 'selected' : '' ?>>SHM (Hak Milik)</option>
                <option value="HGB" <?= ($p['certificate'] ?? '') === 'HGB' ? 'selected' : '' ?>>HGB</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Listrik (VA)</label>
            <input type="number" name="electricity_watt" class="form-control" value="<?= (int) ($p['electricity_watt'] ?? 7700) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tahun Bangun</label>
            <input type="number" name="year_built" class="form-control" value="<?= (int) ($p['year_built'] ?? date('Y')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Arah Hadap</label>
            <input type="text" name="facing" class="form-control" value="<?= Helpers::e($p['facing'] ?? 'Utara') ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi Arsitektur &amp; Keunggulan *</label>
            <textarea name="description" rows="4" class="form-control" required><?= Helpers::e($p['description'] ?? '') ?></textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Fasilitas Utama (Pisahkan dengan koma)</label>
            <input type="text" name="features_text" class="form-control" value="<?= Helpers::e($featuresText) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Unggah Foto Utama Baru (JPG/PNG/WEBP)</label>
            <input type="file" name="main_image_file" class="form-control" accept="image/*">
            <?php if ($isEdit && !empty($p['main_image'])): ?>
                <div class="mt-2 d-flex align-items-center gap-2">
                    <img src="<?= Helpers::e($p['main_image']) ?>" alt="" class="rounded" style="width:72px;height:52px;object-fit:cover;">
                    <span class="small text-muted">Foto saat ini</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <label class="form-label">Atau Pilih Foto Arsitektur Kurasi Griya Jaya</label>
            <select name="main_image_preset" class="form-select">
                <?php if ($isEdit): ?>
                    <option value="">— Pertahankan Foto Saat Ini —</option>
                <?php endif; ?>
                <?php foreach ($presetPhotos as $url => $label): ?>
                    <option value="<?= Helpers::e($url) ?>" <?= (!$isEdit && $url === '/assets/images/properties/bsd-japandi.jpg') ? 'selected' : '' ?>><?= Helpers::e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="checkFeatured" <?= !empty($p['is_featured']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="checkFeatured">
                    Tampilkan di Koleksi Hunian Unggulan (Beranda Utama)
                </label>
            </div>
        </div>

        <div class="col-12 pt-2 d-flex gap-2">
            <button type="submit" class="btn btn-gj-primary px-4 py-2">
                <i class="bi bi-check2-circle me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Publikasikan Properti' ?>
            </button>
            <a href="/admin/properti" class="btn btn-gj-outline px-4 py-2">Batal</a>
        </div>
    </div>
</form>
