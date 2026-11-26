<?php
use App\Core\Auth;
use App\Core\Helpers;
?>
<section style="padding-top: 112px; padding-bottom: 80px;">
    <div class="container">
        <div class="gj-card overflow-hidden mx-auto" style="max-width: 980px;">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block position-relative">
                    <img src="/assets/images/properties/menteng-pavilion.jpg" alt="Griya Jaya Private Portal" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute inset-0 d-flex flex-column justify-content-end p-4" style="inset:0; background: linear-gradient(180deg, rgba(14,22,26,0.15) 0%, rgba(14,22,26,0.88) 100%);">
                        <span class="eyebrow mb-2" style="color:#E7CCA0;">Portal Terpadu</span>
                        <h2 class="h3 font-serif text-white mb-2">Akses Eksklusif Klien &amp; Manajemen</h2>
                        <p class="small text-white-50 mb-0">Kelola pemesanan unit, unggah bukti booking fee, pantau proses KPR, hingga dashboard penjualan real-time.</p>
                    </div>
                </div>

                <div class="col-lg-7 p-4 p-md-5">
                    <span class="eyebrow mb-1">Autentikasi Akun</span>
                    <h1 class="h3 font-serif mb-4">Masuk ke Griya Jaya</h1>

                    <form action="/login" method="POST">
                        <?= Auth::csrfField() ?>
                        <input type="hidden" name="redirect" value="<?= Helpers::e($redirect ?? '') ?>">

                        <div class="mb-3">
                            <label class="form-label" for="loginEmail">Alamat Email</label>
                            <input type="email" id="loginEmail" name="email" class="form-control" required placeholder="nama@email.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="loginPassword">Kata Sandi</label>
                            <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="••••••••">
                        </div>

                        <button type="submit" class="btn btn-gj-primary w-100 py-3 mb-3">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center small text-muted mb-4">
                        Belum memiliki akun klien? <a href="/register" class="fw-semibold text-decoration-none" style="color:var(--gj-forest);">Daftar di sini</a>
                    </div>

                    <div class="pt-3 border-top text-center small text-muted">
                        Butuh bantuan akses atau konsultasi properti? Hubungi
                        <a href="<?= Helpers::e($appConfig['company']['whatsapp_url']) ?>" target="_blank" rel="noopener" class="fw-semibold text-decoration-none" style="color:var(--gj-forest);"><?= Helpers::e($appConfig['company']['contact_person']) ?></a>
                        di <?= Helpers::e($appConfig['company']['whatsapp']) ?>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
