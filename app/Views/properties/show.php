<?php
use App\Core\Auth;
use App\Core\Helpers;

$statusMeta = Helpers::statusMeta('property_statuses', $property['status']);
$gallery = $property['gallery'];
$bookingFee = ((float) $property['price'] >= 10_000_000_000) ? 50_000_000 : 25_000_000;
?>
<section class="gj-detail-section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item"><a href="/properti" class="text-decoration-none text-muted">Koleksi Hunian</a></li>
                <li class="breadcrumb-item active text-dark" aria-current="page"><?= Helpers::e($property['title']) ?></li>
            </ol>
        </nav>

        <!-- Editorial Title & Price Header -->
        <div class="row align-items-end justify-content-between g-3 mb-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="gj-status <?= Helpers::e($statusMeta['badge']) ?>"><?= Helpers::e($statusMeta['label']) ?></span>
                    <span class="gj-tag-dark"><?= Helpers::e($property['category']) ?></span>
                    <span class="text-muted small">Kode Unit: <strong><?= Helpers::e($property['code']) ?></strong></span>
                </div>
                <h1 class="display-heading mb-1" style="font-size: clamp(1.9rem, 3.6vw, 2.85rem);">
                    <?= Helpers::e($property['title']) ?>
                </h1>
                <div class="text-muted">
                    <i class="bi bi-geo-alt me-1 text-success"></i><?= Helpers::e($property['address']) ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="text-muted small text-uppercase" style="letter-spacing:0.12em;">Harga Penawaran</div>
                <div class="font-serif fw-semibold tabular-nums" style="font-size: clamp(1.75rem, 2.8vw, 2.3rem); color: var(--gj-forest);">
                    <?= Helpers::rupiah($property['price']) ?>
                </div>
                <div class="d-flex justify-content-lg-end align-items-center gap-2 mt-2">
                    <button type="button"
                            class="btn btn-gj-outline btn-sm js-fav-toggle <?= $isFavorite ? 'is-saved' : '' ?>"
                            data-property-id="<?= (int) $property['id'] ?>">
                        <i class="bi <?= $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart' ?> me-1"></i>
                        Simpan Favorit
                    </button>
                    <a href="/kpr?price=<?= (int) $property['price'] ?>" class="btn btn-gj-outline btn-sm">
                        <i class="bi bi-calculator me-1"></i> Simulasi Penuh
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Gallery, Specs, Narrative, Inline KPR -->
            <div class="col-lg-8">
                <!-- Interactive Architectural Gallery -->
                <div class="detail-gallery-main mb-3" data-bs-toggle="modal" data-bs-target="#galleryLightboxModal">
                    <img id="detailMainImage" src="<?= Helpers::e($gallery[0]) ?>" alt="<?= Helpers::e($property['title']) ?>">
                    <span class="position-absolute bottom-0 end-0 m-3 gj-tag-dark">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar Galeri (<?= count($gallery) ?> Foto)
                    </span>
                </div>

                <?php if (count($gallery) > 1): ?>
                    <div class="row g-2 mb-5">
                        <?php foreach ($gallery as $idx => $imgUrl): ?>
                            <div class="col-3">
                                <div class="detail-thumb <?= $idx === 0 ? 'active' : '' ?>" data-src="<?= Helpers::e($imgUrl) ?>">
                                    <img src="<?= Helpers::e($imgUrl) ?>" alt="Foto <?= $idx + 1 ?> <?= Helpers::e($property['title']) ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Key Architectural Specs Grid -->
                <div class="mb-5">
                    <span class="eyebrow mb-2">Spesifikasi Teknis</span>
                    <h2 class="h4 font-serif mb-3">Ringkasan Arsitektur &amp; Legalitas</h2>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Luas Tanah</div>
                                <div class="spec-box-val tabular-nums"><?= (int) $property['land_area'] ?> m&sup2;</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Luas Bangunan</div>
                                <div class="spec-box-val tabular-nums"><?= (int) $property['building_area'] ?> m&sup2;</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Kamar Tidur</div>
                                <div class="spec-box-val"><?= (int) $property['bedrooms'] ?> Kamar</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Kamar Mandi</div>
                                <div class="spec-box-val"><?= (int) $property['bathrooms'] ?> Kamar</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Garasi / Carport</div>
                                <div class="spec-box-val"><?= (int) $property['carports'] ?> Mobil</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Legalitas</div>
                                <div class="spec-box-val"><?= Helpers::e($property['certificate']) ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Daya Listrik</div>
                                <div class="spec-box-val tabular-nums"><?= number_format((int) $property['electricity_watt'], 0, ',', '.') ?> VA</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="spec-box">
                                <div class="spec-box-label">Lantai &amp; Hadap</div>
                                <div class="spec-box-val"><?= (int) $property['floors'] ?> Lt &middot; <?= Helpers::e($property['facing']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Architectural Narrative -->
                <div class="gj-card p-4 p-md-5 mb-4">
                    <span class="eyebrow mb-2">Deskripsi Hunian</span>
                    <h2 class="h4 font-serif mb-3">Tentang Properti Ini</h2>
                    <div class="text-dark" style="line-height: 1.8;">
                        <?= nl2br(Helpers::e($property['description'])) ?>
                    </div>

                    <?php if (!empty($property['features'])): ?>
                        <hr class="my-4">
                        <h3 class="h6 fw-semibold mb-3">Fasilitas &amp; Keunggulan Utama</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($property['features'] as $feat): ?>
                                <span class="feature-chip"><i class="bi bi-check2-circle"></i><?= Helpers::e($feat) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Inline KPR Estimator Widget -->
                <div id="inlineKprBox" class="gj-card p-4 p-md-5" data-price="<?= (int) $property['price'] ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                        <div>
                            <span class="eyebrow">Estimasi Cicilan</span>
                            <h2 class="h4 font-serif mb-0">Kalkulator KPR Cepat</h2>
                        </div>
                        <a href="/kpr?price=<?= (int) $property['price'] ?>" class="small text-decoration-none fw-semibold" style="color:var(--gj-forest);">
                            Lihat Tabel Amortisasi Lengkap <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <label for="inlineDpSlider" class="fw-semibold">Uang Muka (DP)</label>
                                    <span id="inlineDpPct" class="fw-bold text-success">20%</span>
                                </div>
                                <input type="range" id="inlineDpSlider" class="form-range" min="10" max="60" step="5" value="20">
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="inlineTenorSelect" class="form-label">Tenor Pinjaman</label>
                                    <select id="inlineTenorSelect" class="form-select">
                                        <option value="5">5 Tahun</option>
                                        <option value="10">10 Tahun</option>
                                        <option value="15" selected>15 Tahun</option>
                                        <option value="20">20 Tahun</option>
                                        <option value="25">25 Tahun</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label for="inlineRateInput" class="form-label">Bunga (% / thn)</label>
                                    <input type="number" id="inlineRateInput" class="form-control" value="6.75" step="0.25" min="3" max="15">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-4 rounded" style="background: var(--gj-forest); color: #fff;">
                                <div class="small text-white-50 text-uppercase" style="letter-spacing: 0.12em;">Estimasi Angsuran / Bulan</div>
                                <div id="inlineMonthly" class="font-serif fw-semibold tabular-nums mt-1 mb-3" style="font-size: 1.9rem; color: #E8CC9F;">
                                    <?= Helpers::rupiah($kprDefault['monthly_payment']) ?>
                                </div>
                                <div class="d-flex justify-content-between small border-top border-secondary pt-2 mb-1">
                                    <span class="text-white-50">Uang Muka (DP)</span>
                                    <span id="inlineDpAmt" class="tabular-nums"><?= Helpers::rupiah($kprDefault['down_payment']) ?></span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span class="text-white-50">Pokok Pinjaman KPR</span>
                                    <span id="inlinePrincipal" class="tabular-nums"><?= Helpers::rupiah($kprDefault['principal']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Column: Booking Form + Site Visit + Advisor -->
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 96px;">
                    <div class="gj-card overflow-hidden mb-4">
                        <ul class="nav nav-tabs nav-fill border-bottom bg-light" id="actionTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold small py-3 border-0 rounded-0" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking-section" type="button" role="tab">
                                    <i class="bi bi-file-earmark-check me-1"></i> Pesan Unit (SPR)
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold small py-3 border-0 rounded-0" id="visit-tab" data-bs-toggle="tab" data-bs-target="#visit-section" type="button" role="tab">
                                    <i class="bi bi-calendar-event me-1"></i> Jadwal Survei
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content p-4">
                            <!-- Booking / Purchase Tab -->
                            <div class="tab-pane fade show active" id="booking-section" role="tabpanel">
                                <?php if ($property['status'] === 'sold'): ?>
                                    <div class="text-center py-4">
                                        <span class="gj-status status-sold mb-3">Unit Telah Terjual</span>
                                        <p class="small text-muted mb-3">Hunian ini sudah terjual. Silakan hubungi advisor kami untuk unit serupa di kawasan yang sama.</p>
                                        <a href="/properti" class="btn btn-gj-primary w-100">Lihat Unit Tersedia Lainnya</a>
                                    </div>
                                <?php else: ?>
                                    <div class="p-3 rounded mb-3 small" style="background: var(--gj-brass-soft);">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Tanda Jadi (Booking Fee)</span>
                                            <strong class="tabular-nums"><?= Helpers::rupiah($bookingFee) ?></strong>
                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 0.76rem;">Mengunci unit eksklusif &amp; menerbitkan Surat Pemesanan Rumah (SPR) resmi.</div>
                                    </div>

                                    <form action="/properti/<?= (int) $property['id'] ?>/booking" method="POST">
                                        <?= Auth::csrfField() ?>
                                        <div class="mb-3">
                                            <label class="form-label" for="bookName">Nama Lengkap Pembeli *</label>
                                            <input type="text" id="bookName" name="buyer_name" class="form-control" required
                                                   value="<?= Helpers::e($currentUser['name'] ?? '') ?>" placeholder="Sesuai KTP">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="bookEmail">Email *</label>
                                            <input type="email" id="bookEmail" name="buyer_email" class="form-control" required
                                                   value="<?= Helpers::e($currentUser['email'] ?? '') ?>" placeholder="email@anda.com">
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label" for="bookPhone">No. WhatsApp *</label>
                                                <input type="text" id="bookPhone" name="buyer_phone" class="form-control" required
                                                       value="<?= Helpers::e($currentUser['phone'] ?? '') ?>" placeholder="0812...">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label" for="bookNik">NIK (Opsional)</label>
                                                <input type="text" id="bookNik" name="buyer_nik" class="form-control" placeholder="16 digit KTP">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="bookMethod">Metode Pembayaran *</label>
                                            <select id="bookMethod" name="payment_method" class="form-select">
                                                <option value="kpr">KPR Bank (Cicilan Bulanan)</option>
                                                <option value="cash_keras">Cash Keras (Tunai Penuh)</option>
                                                <option value="cash_bertahap">Cash Bertahap 24x (DP 30%)</option>
                                            </select>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label" for="bookDp">Rencana DP (%)</label>
                                                <select id="bookDp" name="dp_percent" class="form-select">
                                                    <option value="15">15%</option>
                                                    <option value="20" selected>20%</option>
                                                    <option value="30">30%</option>
                                                    <option value="50">50%</option>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label" for="bookTenor">Tenor KPR</label>
                                                <select id="bookTenor" name="tenor_years" class="form-select">
                                                    <option value="10">10 Tahun</option>
                                                    <option value="15" selected>15 Tahun</option>
                                                    <option value="20">20 Tahun</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="bookNotes">Catatan Tambahan</label>
                                            <textarea id="bookNotes" name="notes" rows="2" class="form-control" placeholder="Preferensi bank KPR atau jadwal akad..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-gj-primary w-100 py-3">
                                            Ajukan Pemesanan Unit <i class="bi bi-arrow-right ms-1"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <!-- Private Viewing Tab -->
                            <div class="tab-pane fade" id="visit-section" role="tabpanel">
                                <p class="small text-muted mb-3">Jadwalkan kunjungan privat langsung ke lokasi unit bersama Senior Property Advisor kami.</p>
                                <form action="/properti/<?= (int) $property['id'] ?>/survei" method="POST">
                                    <?= Auth::csrfField() ?>
                                    <div class="mb-3">
                                        <label class="form-label" for="visitName">Nama Lengkap *</label>
                                        <input type="text" id="visitName" name="visitor_name" class="form-control" required
                                               value="<?= Helpers::e($currentUser['name'] ?? '') ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="visitEmail">Email *</label>
                                        <input type="email" id="visitEmail" name="visitor_email" class="form-control" required
                                               value="<?= Helpers::e($currentUser['email'] ?? '') ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="visitPhone">Nomor WhatsApp *</label>
                                        <input type="text" id="visitPhone" name="visitor_phone" class="form-control" required
                                               value="<?= Helpers::e($currentUser['phone'] ?? '') ?>" placeholder="+62 812...">
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label class="form-label" for="visitDate">Tanggal *</label>
                                            <input type="date" id="visitDate" name="visit_date" class="form-control" required
                                                   min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" for="visitTime">Waktu</label>
                                            <select id="visitTime" name="visit_time" class="form-select">
                                                <option value="10:00 WIB">10:00 WIB</option>
                                                <option value="13:00 WIB">13:00 WIB</option>
                                                <option value="15:30 WIB">15:30 WIB</option>
                                                <option value="17:00 WIB">17:00 WIB</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="visitNotes">Catatan Kunjungan</label>
                                        <textarea id="visitNotes" name="notes" rows="2" class="form-control" placeholder="Jumlah tamu atau fokus peninjauan..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-gj-brass w-100 py-3">
                                        Konfirmasi Jadwal Survei
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned Property Advisor -->
                    <div class="gj-card p-4">
                        <div class="eyebrow mb-2">Private Advisor Unit Ini</div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar-circle" style="width: 52px; height: 52px; font-size: 1rem;">
                                <?= Helpers::e($property['agent_initials'] ?: 'GJ') ?>
                            </div>
                            <div>
                                <div class="fw-semibold"><?= Helpers::e($property['agent_name'] ?: $appConfig['company']['contact_person']) ?></div>
                                <div class="small text-muted"><?= Helpers::e($property['agent_title'] ?: 'Senior Property Consultant') ?></div>
                                <div class="small text-dark mt-1"><i class="bi bi-whatsapp text-success me-1"></i><?= Helpers::e($appConfig['company']['whatsapp']) ?></div>
                            </div>
                        </div>
                        <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>?text=<?= urlencode('Halo Pak Gunawan, saya tertarik dengan properti ' . $property['title'] . ' (' . $property['code'] . ').') ?>"
                           target="_blank" rel="noopener" class="btn btn-gj-outline btn-sm w-100 py-2">
                            <i class="bi bi-whatsapp text-success me-1"></i> Tanya via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Residences -->
        <?php if (!empty($related)): ?>
            <div class="mt-4 mt-md-5 pt-4 pt-md-5 border-top">
                <span class="eyebrow mb-1 mb-md-2">Rekomendasi Serupa</span>
                <h2 class="section-title mb-3 mb-md-4">Hunian Pilihan Lainnya</h2>
                <div class="row g-3 g-md-4">
                    <?php foreach ($related as $item): ?>
                        <div class="col-md-6 col-lg-4">
                            <?php require VIEW_PATH . '/properties/_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Mobile Sticky Quick Action Bar (< 992px only) -->
<div class="gj-mobile-cta-bar d-lg-none no-print">
    <div class="container d-flex align-items-center justify-content-between gap-2">
        <div class="min-w-0">
            <div class="text-muted" style="font-size:0.65rem; letter-spacing:0.08em; text-transform:uppercase;">Harga Unit</div>
            <div class="fw-bold tabular-nums text-truncate" style="font-size:0.98rem; color:var(--gj-forest);"><?= Helpers::shortRupiah($property['price']) ?></div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>?text=<?= urlencode('Halo Pak Gunawan, saya tertarik dengan properti ' . $property['title'] . ' (' . $property['code'] . ').') ?>"
               target="_blank" rel="noopener" class="btn btn-gj-outline btn-sm px-3 py-2">
                <i class="bi bi-whatsapp text-success"></i>
            </a>
            <a href="#booking-section" class="btn btn-gj-primary btn-sm px-3 py-2">
                Pesan Unit
            </a>
        </div>
    </div>
</div>

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 py-2 px-3">
                <span id="lightboxCounter" class="text-white-50 small">1 / <?= count($gallery) ?></span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 position-relative text-center">
                <img id="lightboxImage" src="<?= Helpers::e($gallery[0]) ?>" alt="<?= Helpers::e($property['title']) ?>" class="img-fluid" style="max-height: 82vh;">
                <?php if (count($gallery) > 1): ?>
                    <button type="button" id="lightboxPrev" class="btn btn-dark bg-opacity-75 position-absolute top-50 start-0 translate-middle-y ms-3 rounded-circle" style="width:44px;height:44px;">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" id="lightboxNext" class="btn btn-dark bg-opacity-75 position-absolute top-50 end-0 translate-middle-y me-3 rounded-circle" style="width:44px;height:44px;">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
