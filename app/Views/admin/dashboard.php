<?php
use App\Core\Helpers;

$monthLabels = [];
$monthValues = [];
foreach ($monthly as $m) {
    $ts = strtotime($m['ym'] . '-01');
    $monthLabels[] = $ts ? date('M Y', $ts) : $m['ym'];
    $monthValues[] = round(((float) $m['total_value']) / 1_000_000_000, 2); // in Miliar Rp
}

$catLabels = array_column($categories, 'category');
$catCounts = array_map('intval', array_column($categories, 'total'));
?>

<!-- Top Executive KPI Cards (2x2 compact grid on mobile) -->
<div class="row g-2 g-sm-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="kpi-label">Nilai Transaksi</div>
                <span class="gj-status status-available d-none d-sm-inline-flex"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
            <div class="kpi-value"><?= Helpers::shortRupiah($trxSummary['total_gmv']) ?></div>
            <div class="kpi-sub text-muted">Lunas: <strong class="text-dark"><?= Helpers::shortRupiah($trxSummary['realized_sales']) ?></strong></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="kpi-label">Unit Tersedia</div>
                <span class="gj-status status-info d-none d-sm-inline-flex"><i class="bi bi-houses"></i></span>
            </div>
            <div class="kpi-value"><?= (int) $propStats['available'] ?> <span class="fs-6 fw-normal text-muted">/ <?= (int) $propStats['total'] ?></span></div>
            <div class="kpi-sub text-muted">Dipesan: <?= (int) $propStats['booked'] ?> &middot; Terjual: <?= (int) $propStats['sold'] ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="kpi-label">Booking / KPR</div>
                <span class="gj-status status-booked d-none d-sm-inline-flex"><i class="bi bi-receipt"></i></span>
            </div>
            <div class="kpi-value"><?= (int) $trxSummary['active_bookings'] ?> <span class="fs-6 fw-normal text-muted">order</span></div>
            <div class="kpi-sub text-muted">Selesai: <?= (int) $trxSummary['completed_count'] ?> unit</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="kpi-label">Jadwal Survei</div>
                <span class="gj-status status-pending d-none d-sm-inline-flex"><i class="bi bi-calendar2-check"></i></span>
            </div>
            <div class="kpi-value"><?= (int) $pendingVisits ?> <span class="fs-6 fw-normal text-muted">jadwal</span></div>
            <div class="kpi-sub text-muted">Aktif &amp; terkonfirmasi</div>
        </div>
    </div>
</div>

<!-- Analytics Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="gj-card p-3 p-sm-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-semibold mb-0">Tren Nilai Penjualan Properti</h2>
                    <div class="small text-muted">Akumulasi nilai transaksi per bulan (dalam Miliar Rupiah)</div>
                </div>
                <a href="/admin/laporan" class="small text-decoration-none fw-semibold text-nowrap" style="color:var(--gj-forest);">Laporan Lengkap &rarr;</a>
            </div>
            <div style="height: 270px;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="gj-card p-4 h-100">
            <h2 class="h6 fw-semibold mb-1">Komposisi Tipe Properti</h2>
            <div class="small text-muted mb-3">Distribusi seluruh unit dalam katalog</div>
            <div style="height: 230px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions & Upcoming Site Visits -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="gj-card overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-semibold mb-0">Transaksi Penjualan Terbaru</h2>
                <a href="/admin/transaksi" class="btn btn-gj-outline btn-sm">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table gj-table mb-0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pembeli &amp; Unit</th>
                            <th>Nilai Unit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTrx as $t): ?>
                            <?php $st = Helpers::statusMeta('transaction_statuses', $t['status']); ?>
                            <tr>
                                <td class="small fw-semibold tabular-nums">
                                    <a href="/transaksi/<?= (int) $t['id'] ?>/invoice" target="_blank" class="text-decoration-none text-dark"><?= Helpers::e($t['invoice_code']) ?></a>
                                    <div class="text-muted fw-normal" style="font-size:0.75rem;"><?= Helpers::indoDate($t['transaction_date']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-medium"><?= Helpers::e($t['buyer_name']) ?></div>
                                    <div class="small text-muted"><?= Helpers::e($t['property_title']) ?></div>
                                </td>
                                <td class="fw-semibold tabular-nums"><?= Helpers::shortRupiah($t['property_price']) ?></td>
                                <td><span class="gj-status <?= Helpers::e($st['badge']) ?>"><?= Helpers::e($st['label']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="gj-card overflow-hidden h-100">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-semibold mb-0">Jadwal Private Viewing</h2>
                <a href="/admin/survei" class="small text-decoration-none fw-semibold" style="color:var(--gj-forest);">Semua</a>
            </div>
            <div class="p-3 d-flex flex-column gap-3">
                <?php if (empty($upcomingVisits)): ?>
                    <div class="text-muted small p-2">Belum ada jadwal survei mendatang.</div>
                <?php else: ?>
                    <?php foreach ($upcomingVisits as $v): ?>
                        <?php $vs = Helpers::statusMeta('visit_statuses', $v['status']); ?>
                        <div class="p-3 rounded border">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <strong class="small"><?= Helpers::e($v['visitor_name']) ?></strong>
                                <span class="gj-status <?= Helpers::e($vs['badge']) ?>" style="font-size:0.65rem;"><?= Helpers::e($vs['label']) ?></span>
                            </div>
                            <div class="small text-muted text-truncate"><?= Helpers::e($v['property_title']) ?></div>
                            <div class="small mt-1 text-dark"><i class="bi bi-calendar3 me-1 text-success"></i><?= Helpers::indoDate($v['visit_date']) ?> &middot; <?= Helpers::e($v['visit_time']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const salesCtx = document.getElementById('salesTrendChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($monthLabels) ?>,
                datasets: [{
                    label: 'Nilai Penjualan (Miliar Rp)',
                    data: <?= json_encode($monthValues) ?>,
                    backgroundColor: '#133A2E',
                    hoverBackgroundColor: '#A9844F',
                    borderRadius: 4,
                    maxBarThickness: 44
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: (v) => 'Rp ' + v + ' M' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($catLabels) ?>,
                datasets: [{
                    data: <?= json_encode($catCounts) ?>,
                    backgroundColor: ['#133A2E', '#A9844F', '#2E5E4E', '#C9B084', '#5A6D68'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 11 } } }
                }
            }
        });
    }
});
</script>
