<?php
use App\Core\Helpers;

$hasActiveFilters = !empty($filters['q']) || !empty($filters['city']) || !empty($filters['category'])
    || !empty($filters['status']) || !empty($filters['bedrooms']) || !empty($filters['min_price']) || !empty($filters['max_price']);
?>
<section class="gj-page-header">
    <div class="container">
        <span class="eyebrow mb-2">Katalog Properti</span>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <h1 class="section-title mb-1">Koleksi Hunian Griya Jaya</h1>
                <p class="section-subtitle mb-0">
                    Menampilkan <strong class="text-dark"><?= count($properties) ?> unit</strong> properti pilihan di kawasan prestisius.
                </p>
            </div>
            <?php if ($hasActiveFilters): ?>
                <a href="/properti" class="btn btn-gj-outline btn-sm"><i class="bi bi-x-lg me-1"></i> Reset Filter</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Refined Filter Bar -->
        <form action="/properti" method="GET" class="gj-card p-4 mb-5">
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <label class="form-label" for="filterQ">Pencarian</label>
                    <input type="text" id="filterQ" name="q" class="form-control" value="<?= Helpers::e($filters['q']) ?>" placeholder="Nama rumah, distrik, kode...">
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="form-label" for="filterCity">Kota</label>
                    <select id="filterCity" name="city" class="form-select">
                        <option value="">Semua Kota</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= Helpers::e($c) ?>" <?= $filters['city'] === $c ? 'selected' : '' ?>><?= Helpers::e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="form-label" for="filterCategory">Tipe Properti</label>
                    <select id="filterCategory" name="category" class="form-select">
                        <option value="">Semua Tipe</option>
                        <?php foreach ($appConfig['categories'] as $cat): ?>
                            <option value="<?= Helpers::e($cat) ?>" <?= $filters['category'] === $cat ? 'selected' : '' ?>><?= Helpers::e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="form-label" for="filterMaxPrice">Maksimal Harga</label>
                    <select id="filterMaxPrice" name="max_price" class="form-select">
                        <option value="">Semua Harga</option>
                        <option value="5000000000" <?= $filters['max_price'] === '5000000000' ? 'selected' : '' ?>>&le; Rp 5 Miliar</option>
                        <option value="10000000000" <?= $filters['max_price'] === '10000000000' ? 'selected' : '' ?>>&le; Rp 10 Miliar</option>
                        <option value="15000000000" <?= $filters['max_price'] === '15000000000' ? 'selected' : '' ?>>&le; Rp 15 Miliar</option>
                        <option value="30000000000" <?= $filters['max_price'] === '30000000000' ? 'selected' : '' ?>>&le; Rp 30 Miliar</option>
                        <option value="50000000000" <?= $filters['max_price'] === '50000000000' ? 'selected' : '' ?>>&le; Rp 50 Miliar</option>
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <label class="form-label" for="filterBed">Kamar</label>
                    <select id="filterBed" name="bedrooms" class="form-select">
                        <option value="">All</option>
                        <option value="3" <?= $filters['bedrooms'] === '3' ? 'selected' : '' ?>>3+</option>
                        <option value="4" <?= $filters['bedrooms'] === '4' ? 'selected' : '' ?>>4+</option>
                        <option value="5" <?= $filters['bedrooms'] === '5' ? 'selected' : '' ?>>5+</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="filterSort">Urutkan</label>
                    <select id="filterSort" name="sort" class="form-select">
                        <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Kurasi Pilihan</option>
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="area_desc" <?= $filters['sort'] === 'area_desc' ? 'selected' : '' ?>>Tanah Terluas</option>
                    </select>
                </div>
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center pt-2 gap-2">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" name="status" value="" class="btn btn-sm <?= $filters['status'] === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua Status</button>
                        <button type="submit" name="status" value="available" class="btn btn-sm <?= $filters['status'] === 'available' ? 'btn-dark' : 'btn-outline-secondary' ?>">Tersedia</button>
                        <button type="submit" name="status" value="booked" class="btn btn-sm <?= $filters['status'] === 'booked' ? 'btn-dark' : 'btn-outline-secondary' ?>">Dipesan</button>
                        <button type="submit" name="status" value="sold" class="btn btn-sm <?= $filters['status'] === 'sold' ? 'btn-dark' : 'btn-outline-secondary' ?>">Terjual</button>
                    </div>
                    <button type="submit" class="btn btn-gj-primary px-4">
                        <i class="bi bi-sliders2 me-1"></i> Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        <?php if (empty($properties)): ?>
            <div class="gj-card p-5 text-center">
                <i class="bi bi-house-slash fs-1 text-muted d-block mb-3"></i>
                <h2 class="h4 font-serif mb-2">Belum Ada Unit yang Sesuai Kriteria</h2>
                <p class="text-muted small mb-4">Coba perluas jangkauan harga atau hapus sebagian filter pencarian Anda.</p>
                <a href="/properti" class="btn btn-gj-primary">Tampilkan Seluruh Properti</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($properties as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php require VIEW_PATH . '/properties/_card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
