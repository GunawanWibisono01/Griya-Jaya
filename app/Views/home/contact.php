<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<section class="gj-page-header">
    <div class="container">
        <span class="eyebrow mb-2">Layanan Klien Privat</span>
        <h1 class="section-title mb-2">Konsultasi &amp; Private Advisory</h1>
        <p class="section-subtitle mb-0">
            Tim konsultan Griya Jaya siap membantu kebutuhan akuisisi rumah tinggal, investasi villa, maupun pendampingan pengajuan KPR bank rekanan.
        </p>
    </div>
</section>

<section class="py-4 py-md-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="gj-card p-3 p-sm-4 p-md-5 h-100">
                    <span class="eyebrow mb-2">Kontak Utama</span>
                    <h2 class="h4 font-serif mb-1"><?= Helpers::e($appConfig['company']['contact_person']) ?></h2>
                    <div class="small text-muted mb-3">Managing Director &amp; Principal Advisor &middot; <?= Helpers::e($appConfig['company']['legal_name']) ?></div>
                    <p class="text-muted small mb-4"><?= Helpers::e($appConfig['company']['address']) ?></p>

                    <div class="border-top pt-4 d-flex flex-column gap-3 small">
                        <div class="d-flex gap-3">
                            <i class="bi bi-whatsapp text-success fs-5"></i>
                            <div>
                                <div class="text-muted">WhatsApp &amp; Telepon Langsung</div>
                                <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">
                                    <?= Helpers::e($appConfig['company']['whatsapp']) ?>
                                </a>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-envelope text-success fs-5"></i>
                            <div>
                                <div class="text-muted">Email Resmi</div>
                                <a href="mailto:<?= Helpers::e($appConfig['company']['email']) ?>" class="fw-semibold text-dark text-decoration-none">
                                    <?= Helpers::e($appConfig['company']['email']) ?>
                                </a>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-clock text-success fs-5"></i>
                            <div>
                                <div class="text-muted">Jam Operasional Galeri</div>
                                <div class="fw-semibold">Senin – Minggu, 09:00 – 18:00 WIB</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>?text=Halo%20Pak%20Gunawan%2C%20saya%20ingin%20berkonsultasi%20mengenai%20properti%20Griya%20Jaya." target="_blank" rel="noopener" class="btn btn-gj-primary w-100 py-2">
                            <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="gj-card p-4 p-md-5">
                    <span class="eyebrow mb-2">Formulir Pesan</span>
                    <h2 class="h4 font-serif mb-4">Kirim Permintaan Konsultasi</h2>

                    <form action="/kontak" method="POST">
                        <?= Auth::csrfField() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="contactName">Nama Lengkap *</label>
                                <input type="text" id="contactName" name="name" class="form-control" required
                                       value="<?= Helpers::e($currentUser['name'] ?? '') ?>" placeholder="Nama lengkap Anda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contactEmail">Alamat Email *</label>
                                <input type="email" id="contactEmail" name="email" class="form-control" required
                                       value="<?= Helpers::e($currentUser['email'] ?? '') ?>" placeholder="nama@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contactPhone">Nomor WhatsApp / Telepon *</label>
                                <input type="text" id="contactPhone" name="phone" class="form-control" required
                                       value="<?= Helpers::e($currentUser['phone'] ?? '') ?>" placeholder="+62 812 ...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contactSubject">Topik Konsultasi</label>
                                <select id="contactSubject" name="subject" class="form-select">
                                    <option value="Pembelian Hunian Pribadi">Pembelian Hunian Pribadi</option>
                                    <option value="Konsultasi Pembiayaan KPR">Konsultasi Pembiayaan KPR</option>
                                    <option value="Permintaan Private Viewing">Permintaan Private Viewing</option>
                                    <option value="Titip Jual Properti Eksklusif">Titip Jual Properti Eksklusif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="contactMessage">Pesan &amp; Kriteria Hunian *</label>
                                <textarea id="contactMessage" name="message" rows="5" class="form-control" required
                                          placeholder="Ceritakan kawasan pilihan, perkiraan anggaran, atau pertanyaan spesifik Anda..."></textarea>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-gj-primary px-4 py-2">
                                    Kirim Pesan Konsultasi <i class="bi bi-send ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
