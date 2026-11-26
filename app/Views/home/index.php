<?php
use App\Core\Helpers;
?>
<!-- Full-Bleed Architectural Hero -->
<section class="gj-hero">
    <img src="/assets/images/properties/hero-estate.jpg" alt="Kediaman Tropis Modern Griya Jaya Realty" class="gj-hero-bg">
    <div class="gj-hero-overlay"></div>

    <div class="container">
        <div class="gj-hero-content">
            <div class="gj-hero-kicker">Kurasi Hunian Eksklusif Indonesia</div>
            <h1 class="gj-hero-title">Arsitektur Abadi untuk Kehidupan yang Bermakna.</h1>
            <p class="gj-hero-lead">
                Temukan koleksi rumah mewah, villa tropis, dan hunian keluarga modern pilihan di kawasan terbaik Jakarta, BSD City, Bandung, hingga Bali — dilengkapi transparansi legalitas dan sistem pemesanan terintegrasi.
            </p>
            <div class="d-flex flex-wrap gap-2 gap-sm-3 gj-hero-actions">
                <a href="/properti" class="btn btn-gj-brass px-3 px-sm-4 py-2 py-sm-3">
                    Jelajahi Hunian <i class="bi bi-arrow-right ms-1 ms-sm-2"></i>
                </a>
                <a href="/kpr" class="btn btn-gj-outline-light px-3 px-sm-4 py-2 py-sm-3">
                    Simulasi KPR
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Floating Architectural Search Dock -->
<section class="gj-search-dock">
    <div class="container">
        <form action="/properti" method="GET" class="gj-search-card">
            <div class="row g-2 g-lg-3 align-items-center">
                <div class="col-12 col-lg-3 gj-search-field">
                    <label for="heroKeyword">Kata Kunci / Kawasan</label>
                    <input type="text" id="heroKeyword" name="q" class="form-control" placeholder="Menteng, Pondok Indah, Canggu...">
                </div>
                <div class="col-6 col-lg-2 gj-search-field gj-search-divider ps-lg-4">
                    <label for="heroCity">Kota</label>
                    <select id="heroCity" name="city" class="form-select">
                        <option value="">Semua Kota</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= Helpers::e($c) ?>"><?= Helpers::e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-lg-3 gj-search-field gj-search-divider ps-lg-4">
                    <label for="heroCategory">Tipe Hunian</label>
                    <select id="heroCategory" name="category" class="form-select">
                        <option value="">Semua Tipe</option>
                        <?php foreach ($appConfig['categories'] as $cat): ?>
                            <option value="<?= Helpers::e($cat) ?>"><?= Helpers::e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-7 col-lg-2 gj-search-field gj-search-divider ps-lg-4">
                    <label for="heroMaxPrice">Batas Harga</label>
                    <select id="heroMaxPrice" name="max_price" class="form-select">
                        <option value="">Semua Harga</option>
                        <option value="5000000000">&le; Rp 5 Miliar</option>
                        <option value="10000000000">&le; Rp 10 Miliar</option>
                        <option value="20000000000">&le; Rp 20 Miliar</option>
                        <option value="40000000000">&le; Rp 40 Miliar</option>
                    </select>
                </div>
                <div class="col-5 col-lg-2 d-grid pt-2 pt-lg-0">
                    <button type="submit" class="btn btn-gj-primary py-2 py-lg-3 d-inline-flex align-items-center justify-content-center gap-1 text-nowrap px-2">
                        <i class="bi bi-search"></i><span>Temukan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Curated Featured Properties -->
<section class="py-4 py-md-5 my-2 my-md-4">
    <div class="container">
        <div class="row align-items-end justify-content-between mb-4 mb-md-5 g-3">
            <div class="col-lg-7">
                <span class="eyebrow mb-1 mb-md-2">Portofolio Pilihan</span>
                <h2 class="section-title mb-2">Koleksi Hunian Unggulan</h2>
                <p class="section-subtitle mb-0">
                    Setiap kediaman dalam katalog Griya Jaya melalui kurasi ketat atas kualitas struktur bangunan, lokasi prestisius, serta kelengkapan legalitas sertifikat.
                </p>
            </div>
            <div class="col-lg-auto">
                <a href="/properti" class="btn btn-gj-outline btn-sm px-3 px-md-4 py-2">
                    Lihat Seluruh Katalog <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-3 g-md-4">
            <?php foreach ($featured as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <?php require VIEW_PATH . '/properties/_card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Architectural Philosophy & Buying Experience -->
<section class="py-4 py-md-5 bg-white border-top border-bottom">
    <div class="container py-2 py-md-4">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 fade-up">
                <div class="gj-editorial-frame" style="aspect-ratio: 4 / 3;">
                    <img src="/assets/images/properties/interior-living.jpg" alt="Interior Ruang Keluarga Griya Jaya">
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <span class="eyebrow mb-2">Standar Griya Jaya</span>
                <h2 class="section-title mb-3">Pengalaman Membeli Rumah yang Jernih, Terstruktur &amp; Personal.</h2>
                <p class="text-muted mb-4">
                    Menghubungkan calon pemilik hunian dengan penasihat properti berpengalaman melalui proses kurasi arsitektur, verifikasi legalitas, dan transaksi yang sepenuhnya transparan.
                </p>

                <div class="gj-pillar-item d-flex gap-3">
                    <span class="gj-pillar-num">01</span>
                    <div>
                        <h3 class="h6 fw-semibold mb-1">Verifikasi Legalitas &amp; Sertifikat SHM</h3>
                        <p class="small text-muted mb-0">Seluruh dokumen kepemilikan (SHM/HGB, IMB/PBG, dan PBB) diaudit menyeluruh sebelum unit dipublikasikan.</p>
                    </div>
                </div>
                <div class="gj-pillar-item d-flex gap-3">
                    <span class="gj-pillar-num">02</span>
                    <div>
                        <h3 class="h6 fw-semibold mb-1">Pemesanan Unit &amp; Penerbitan SPR Digital</h3>
                        <p class="small text-muted mb-0">Ajukan pemesanan unit secara langsung dengan pilihan Cash Keras, Cash Bertahap, atau KPR lengkap dengan Surat Pemesanan Rumah siap cetak.</p>
                    </div>
                </div>
                <div class="gj-pillar-item d-flex gap-3">
                    <span class="gj-pillar-num">03</span>
                    <div>
                        <h3 class="h6 fw-semibold mb-1">Pendampingan KPR &amp; Private Viewing</h3>
                        <p class="small text-muted mb-0">Jadwalkan kunjungan privat ke lokasi bersama Property Advisor dan kalkulasikan angsuran KPR secara akurat sebelum bertransaksi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Trust Band -->
<section class="gj-trust-band py-5">
    <div class="container py-3">
        <div class="row g-4 text-center text-md-start">
            <div class="col-6 col-md-3">
                <div class="gj-trust-stat-num tabular-nums"><?= Helpers::shortRupiah((float) $stats['inventory_value'] + (float) $trxSummary['total_gmv']) ?>+</div>
                <div class="gj-trust-stat-label">Total Nilai Portofolio Dikelola</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gj-trust-stat-num tabular-nums"><?= (int) $stats['available'] ?> Unit</div>
                <div class="gj-trust-stat-label">Hunian Eksklusif Tersedia</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gj-trust-stat-num tabular-nums"><?= count($cities) ?> Kota</div>
                <div class="gj-trust-stat-label">Kawasan Prestisius Indonesia</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gj-trust-stat-num tabular-nums">100%</div>
                <div class="gj-trust-stat-label">Legalitas &amp; Dokumen Terverifikasi</div>
            </div>
        </div>
    </div>
</section>

<!-- KPR & Private Advisory Editorial Banner -->
<section class="py-5 my-4">
    <div class="container">
        <div class="gj-card overflow-hidden">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
                    <span class="eyebrow mb-2">Perencanaan Finansial</span>
                    <h2 class="section-title mb-3">Rencanakan Pembiayaan KPR dengan Presisi.</h2>
                    <p class="text-muted mb-4">
                        Gunakan kalkulator simulasi KPR interaktif kami untuk membandingkan uang muka, suku bunga tetap, dan jangka waktu cicilan hingga 30 tahun lengkap dengan rincian bunga &amp; pokok tahunan.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/kpr" class="btn btn-gj-primary px-4">
                            Buka Kalkulator KPR <i class="bi bi-calculator ms-2"></i>
                        </a>
                        <a href="/kontak" class="btn btn-gj-outline px-4">
                            Bicara dengan Advisor
                        </a>
                    </div>
                </div>
                <div class="col-lg-6" style="min-height: 320px;">
                    <img src="/assets/images/properties/interior-kitchen.jpg" alt="Interior Dapur Mewah Griya Jaya" class="w-100 h-100 object-fit-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Senior Advisory Team -->
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="eyebrow mb-2">Tim Penasihat Properti</span>
            <h2 class="section-title">Pendampingan Dedikasi Penuh</h2>
            <p class="text-muted mb-0">Setiap transaksi didampingi langsung oleh konsultan properti berpengalaman dari survei perdana hingga serah terima kunci.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($agents as $ag): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="gj-card p-4 text-center h-100">
                        <div class="avatar-circle mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.25rem; font-family: var(--gj-font-serif);">
                            <?= Helpers::e($ag['avatar_initials']) ?>
                        </div>
                        <h3 class="h5 font-serif mb-1"><?= Helpers::e($ag['name']) ?></h3>
                        <div class="small text-muted mb-3"><?= Helpers::e($ag['title']) ?></div>
                        <div class="small text-dark mb-1"><i class="bi bi-telephone me-1 text-muted"></i><?= Helpers::e($ag['phone']) ?></div>
                        <div class="small text-muted"><?= Helpers::e($ag['email']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
