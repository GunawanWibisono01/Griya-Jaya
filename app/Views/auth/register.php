<?php
use App\Core\Auth;
?>
<section style="padding-top: 112px; padding-bottom: 80px;">
    <div class="container">
        <div class="gj-card overflow-hidden mx-auto" style="max-width: 980px;">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block position-relative">
                    <img src="/assets/images/properties/canggu-sanctuary.jpg" alt="Daftar Klien Griya Jaya" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute d-flex flex-column justify-content-end p-4" style="inset:0; background: linear-gradient(180deg, rgba(14,22,26,0.12) 0%, rgba(14,22,26,0.88) 100%);">
                        <span class="eyebrow mb-2" style="color:#E7CCA0;">Keanggotaan Klien</span>
                        <h2 class="h3 font-serif text-white mb-2">Mulai Perjalanan Hunian Impian Anda</h2>
                        <p class="small text-white-50 mb-0">Simpan unit favorit, cetak Surat Pemesanan Rumah (SPR), dan pantau verifikasi pembayaran secara transparan.</p>
                    </div>
                </div>

                <div class="col-lg-7 p-4 p-md-5">
                    <span class="eyebrow mb-1">Registrasi Baru</span>
                    <h1 class="h3 font-serif mb-4">Buat Akun Klien Griya Jaya</h1>

                    <form action="/register" method="POST">
                        <?= Auth::csrfField() ?>
                        <div class="mb-3">
                            <label class="form-label" for="regName">Nama Lengkap *</label>
                            <input type="text" id="regName" name="name" class="form-control" required placeholder="Nama sesuai KTP">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="regEmail">Email *</label>
                                <input type="email" id="regEmail" name="email" class="form-control" required placeholder="nama@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="regPhone">No. WhatsApp *</label>
                                <input type="text" id="regPhone" name="phone" class="form-control" required placeholder="+62 812...">
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="regPass">Kata Sandi *</label>
                                <input type="password" id="regPass" name="password" class="form-control" required minlength="6" placeholder="Min. 6 karakter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="regConfirm">Ulangi Kata Sandi *</label>
                                <input type="password" id="regConfirm" name="password_confirm" class="form-control" required minlength="6" placeholder="Konfirmasi kata sandi">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gj-primary w-100 py-3 mb-3">
                            Daftar Akun Klien
                        </button>
                    </form>

                    <div class="text-center small text-muted">
                        Sudah terdaftar? <a href="/login" class="fw-semibold text-decoration-none" style="color:var(--gj-forest);">Masuk ke akun Anda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
