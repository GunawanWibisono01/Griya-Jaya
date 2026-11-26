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
                            <input type="email" id="loginEmail" name="email" class="form-control" required placeholder="nama@griyajaya.co.id">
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

                    <!-- Quick Demo Accounts for Easy Evaluation -->
                    <div class="p-3 rounded border" style="background: var(--gj-surface-alt);">
                        <div class="small fw-semibold mb-2"><i class="bi bi-key me-1 text-success"></i>Akun Demo Siap Pakai (Klik untuk Isi Otomatis)</div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-sm btn-white bg-white border text-start d-flex justify-content-between align-items-center js-demo-fill"
                                    data-email="admin@griyajaya.co.id" data-pass="admin123">
                                <span class="small"><strong>Admin Panel</strong> &middot; admin@griyajaya.co.id</span>
                                <span class="badge bg-dark">admin123</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-white bg-white border text-start d-flex justify-content-between align-items-center js-demo-fill"
                                    data-email="clarissa@griyajaya.co.id" data-pass="agen123">
                                <span class="small"><strong>Agen Properti</strong> &middot; clarissa@griyajaya.co.id</span>
                                <span class="badge bg-secondary">agen123</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-white bg-white border text-start d-flex justify-content-between align-items-center js-demo-fill"
                                    data-email="pembeli@griyajaya.co.id" data-pass="pembeli123">
                                <span class="small"><strong>Pembeli / Klien</strong> &middot; pembeli@griyajaya.co.id</span>
                                <span class="badge bg-success">pembeli123</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.js-demo-fill').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById('loginEmail').value = btn.dataset.email;
        document.getElementById('loginPassword').value = btn.dataset.pass;
    });
});
</script>
