<?php
use App\Core\Helpers;
?>
<section class="gj-page-header">
    <div class="container">
        <span class="eyebrow mb-2">Perencanaan Finansial</span>
        <h1 class="section-title mb-2">Simulasi KPR &amp; Amortisasi Pinjaman</h1>
        <p class="section-subtitle mb-0">
            Hitung proyeksi cicilan bulanan, komposisi pokok vs bunga, serta estimasi pendapatan minimum yang direkomendasikan bank.
        </p>
    </div>
</section>

<section class="py-4 py-md-5">
    <div class="container">
        <div class="row g-3 g-md-4">
            <!-- Left: Interactive Controls -->
            <div class="col-lg-5">
                <div class="gj-card p-3 p-sm-4 p-md-5 h-100">
                    <h2 class="h5 font-serif mb-4">Parameter Pembiayaan</h2>

                    <div class="mb-3">
                        <label class="form-label" for="kprPreset">Pilih Unit Griya Jaya (Opsional)</label>
                        <select id="kprPreset" class="form-select">
                            <option value="">— Masukkan Harga Manual —</option>
                            <?php foreach ($properties as $p): ?>
                                <option value="<?= (int) $p['price'] ?>" <?= (int) $p['price'] === (int) $selectedPrice ? 'selected' : '' ?>>
                                    <?= Helpers::e($p['title']) ?> (<?= Helpers::shortRupiah($p['price']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="kprPrice">Harga Properti (Rp)</label>
                        <input type="number" id="kprPrice" class="form-control tabular-nums fw-semibold" value="<?= (int) $selectedPrice ?>" step="50000000" min="100000000">
                        <div id="kprPriceText" class="small text-muted mt-1"></div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between small mb-1">
                            <label class="form-label mb-0" for="kprDp">Uang Muka (DP)</label>
                            <span class="fw-bold text-success"><span id="kprDpLabel">20</span>% (<span id="kprDpAmount"></span>)</span>
                        </div>
                        <input type="range" id="kprDp" class="form-range" min="10" max="70" step="5" value="20">
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between small mb-1">
                            <label class="form-label mb-0" for="kprTenor">Jangka Waktu (Tenor)</label>
                            <span class="fw-bold text-dark"><span id="kprTenorLabel">15</span> Tahun (<span id="kprMonthsLabel">180</span> Bulan)</span>
                        </div>
                        <input type="range" id="kprTenor" class="form-range" min="5" max="30" step="1" value="15">
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between small mb-1">
                            <label class="form-label mb-0" for="kprRate">Suku Bunga Efektif (% / Tahun)</label>
                            <span class="fw-bold text-dark"><span id="kprRateLabel">6.75</span>%</span>
                        </div>
                        <input type="range" id="kprRate" class="form-range" min="3.5" max="13" step="0.25" value="6.75">
                    </div>

                    <div class="p-3 rounded small" style="background: var(--gj-surface-alt);">
                        <i class="bi bi-info-circle me-1 text-success"></i>
                        Perhitungan menggunakan metode <strong>Anuitas</strong> standar perbankan nasional (BCA, Mandiri, CIMB Niaga, Permata).
                    </div>
                </div>
            </div>

            <!-- Right: Results Summary + Breakdown Chart -->
            <div class="col-lg-7">
                <div class="gj-card p-4 p-md-5 mb-4" style="background: linear-gradient(135deg, #133A2E 0%, #0C251D 100%); color: #fff;">
                    <div class="row align-items-center g-4">
                        <div class="col-md-7">
                            <div class="small text-uppercase" style="letter-spacing: 0.16em; color: #E5C89B;">Estimasi Angsuran Bulanan</div>
                            <div id="kprMonthlyOut" class="font-serif fw-semibold tabular-nums mt-2 mb-2" style="font-size: clamp(2rem, 4vw, 2.85rem); color: #FFFFFF;">
                                Rp 0
                            </div>
                            <div class="small text-white-50">
                                Rekomendasi penghasilan rumah tangga minimal: <strong id="kprMinIncomeOut" class="text-white tabular-nums">Rp 0</strong> / bulan
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div style="max-width: 190px; margin: 0 auto;">
                                <canvas id="kprDonutChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-3 pt-3 border-top border-secondary">
                        <div class="col-sm-4">
                            <div class="text-white-50 small">Pokok Pinjaman</div>
                            <div id="kprPrincipalOut" class="fw-semibold tabular-nums">Rp 0</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-white-50 small">Estimasi Total Bunga</div>
                            <div id="kprInterestOut" class="fw-semibold tabular-nums" style="color: #E5C89B;">Rp 0</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-white-50 small">Total Pembayaran (DP + KPR)</div>
                            <div id="kprTotalOut" class="fw-semibold tabular-nums">Rp 0</div>
                        </div>
                    </div>
                </div>

                <!-- Yearly Amortization Table -->
                <div class="gj-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h6 fw-semibold mb-0">Jadwal Amortisasi Tahunan</h3>
                        <span class="small text-muted">Sisa Pokok per Akhir Tahun</span>
                    </div>
                    <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                        <table class="table gj-table table-sm mb-0">
                            <thead class="sticky-top">
                                <tr>
                                    <th>Tahun</th>
                                    <th class="text-end">Pokok Dibayar</th>
                                    <th class="text-end">Bunga Dibayar</th>
                                    <th class="text-end">Sisa Pinjaman</th>
                                </tr>
                            </thead>
                            <tbody id="amortizationBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const preset = document.getElementById('kprPreset');
    const priceInput = document.getElementById('kprPrice');
    const dpInput = document.getElementById('kprDp');
    const tenorInput = document.getElementById('kprTenor');
    const rateInput = document.getElementById('kprRate');

    const ctx = document.getElementById('kprDonutChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Uang Muka (DP)', 'Pokok KPR', 'Total Bunga'],
            datasets: [{
                data: [20, 80, 40],
                backgroundColor: ['#D4B27D', '#FFFFFF', '#4F8A76'],
                borderWidth: 0,
            }]
        },
        options: {
            cutout: '68%',
            plugins: { legend: { display: false } }
        }
    });

    function recalcAll() {
        const price = Math.max(100000000, parseFloat(priceInput.value || '0'));
        const dpPct = parseFloat(dpInput.value);
        const tenor = parseInt(tenorInput.value, 10);
        const rate = parseFloat(rateInput.value);
        const res = window.GriyaKpr.computeAnnuity(price, dpPct, rate, tenor);

        document.getElementById('kprPriceText').textContent = window.GriyaKpr.formatRupiah(price);
        document.getElementById('kprDpLabel').textContent = dpPct;
        document.getElementById('kprDpAmount').textContent = window.GriyaKpr.formatRupiah(res.downPayment);
        document.getElementById('kprTenorLabel').textContent = tenor;
        document.getElementById('kprMonthsLabel').textContent = tenor * 12;
        document.getElementById('kprRateLabel').textContent = rate.toFixed(2);

        document.getElementById('kprMonthlyOut').textContent = window.GriyaKpr.formatRupiah(res.monthly);
        document.getElementById('kprMinIncomeOut').textContent = window.GriyaKpr.formatRupiah(res.minIncome);
        document.getElementById('kprPrincipalOut').textContent = window.GriyaKpr.formatRupiah(res.principal);
        document.getElementById('kprInterestOut').textContent = window.GriyaKpr.formatRupiah(res.totalInterest);
        document.getElementById('kprTotalOut').textContent = window.GriyaKpr.formatRupiah(res.totalCost);

        chart.data.datasets[0].data = [res.downPayment, res.principal, res.totalInterest];
        chart.update();

        // Build yearly amortization schedule
        const r = rate / 100 / 12;
        let balance = res.principal;
        const tbody = document.getElementById('amortizationBody');
        tbody.innerHTML = '';
        for (let y = 1; y <= tenor; y++) {
            let yearPrincipal = 0;
            let yearInterest = 0;
            for (let m = 0; m < 12; m++) {
                const interest = balance * r;
                const principalPaid = Math.min(balance, res.monthly - interest);
                yearInterest += interest;
                yearPrincipal += principalPaid;
                balance = Math.max(0, balance - principalPaid);
            }
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="fw-medium">Tahun ke-${y}</td>
                <td class="text-end tabular-nums">${window.GriyaKpr.formatRupiah(yearPrincipal)}</td>
                <td class="text-end tabular-nums text-muted">${window.GriyaKpr.formatRupiah(yearInterest)}</td>
                <td class="text-end tabular-nums fw-semibold">${window.GriyaKpr.formatRupiah(balance)}</td>
            `;
            tbody.appendChild(tr);
        }
    }

    preset.addEventListener('change', () => {
        if (preset.value) {
            priceInput.value = preset.value;
            recalcAll();
        }
    });
    [priceInput, dpInput, tenorInput, rateInput].forEach((el) => el.addEventListener('input', recalcAll));
    recalcAll();
});
</script>
