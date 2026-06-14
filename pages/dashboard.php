<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../classes/Timbangan.php';

$timbanganModel = new Timbangan();
$stats = $timbanganModel->getDashboardStats();
$pendingList = $timbanganModel->getPending();
?>

<!-- Include Chart.js only on Dashboard page -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row g-4 mb-4 animated-fade-in">
    <!-- Stat 1: Kendaraan Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">Kendaraan Masuk</span>
                <h2 class="mt-2 mb-0 fw-bold"><?= number_format($stats['kendaraan_hari_ini']) ?></h2>
                <small class="text-success mt-1 d-block"><i class="fa-solid fa-clock me-1"></i>Hari Ini</small>
            </div>
            <div class="bg-success bg-opacity-25 p-3 rounded-circle border border-success border-opacity-25">
                <i class="fa-solid fa-truck-arrow-right text-success fs-3"></i>
            </div>
        </div>
    </div>
    
    <!-- Stat 2: Tonase Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">Total Tonase</span>
                <h2 class="mt-2 mb-0 fw-bold"><?= number_format($stats['tonase_hari_ini'] / 1000, 2) ?> <span style="font-size: 1rem; font-weight: normal;">Ton</span></h2>
                <small class="text-success mt-1 d-block"><?= number_format($stats['tonase_hari_ini']) ?> Kg Netto</small>
            </div>
            <div class="bg-info bg-opacity-25 p-3 rounded-circle border border-info border-opacity-25">
                <i class="fa-solid fa-weight-hanging text-info fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Stat 3: Sedang Antri -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">Sedang Proses</span>
                <h2 class="mt-2 mb-0 fw-bold text-warning"><?= number_format($stats['pending_count']) ?></h2>
                <small class="text-warning mt-1 d-block"><i class="fa-solid fa-spinner fa-spin me-1"></i>Belum Timbang Tara</small>
            </div>
            <div class="bg-warning bg-opacity-25 p-3 rounded-circle border border-warning border-opacity-25">
                <i class="fa-solid fa-hourglass-half text-warning fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Stat 4: Selesai Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">Timbangan Selesai</span>
                <h2 class="mt-2 mb-0 fw-bold text-success"><?= number_format($stats['selesai_hari_ini']) ?></h2>
                <small class="text-success mt-1 d-block"><i class="fa-solid fa-circle-check me-1"></i>Hari Ini</small>
            </div>
            <div class="bg-success bg-opacity-25 p-3 rounded-circle border border-success border-opacity-25">
                <i class="fa-solid fa-circle-check text-success fs-3"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4 animated-fade-in">
    <!-- Chart Section -->
    <div class="col-lg-7">
        <div class="glass-card h-100">
            <h5 class="fw-bold mb-4"><i class="fa-solid fa-chart-column text-success me-2"></i>Statistik Tonase (7 Hari Terakhir)</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-5">
        <div class="glass-card h-100">
            <h5 class="fw-bold mb-4"><i class="fa-solid fa-rocket text-success me-2"></i>Aksi Cepat</h5>
            <div class="d-grid gap-3">
                <a href="<?= BASE_URL ?>/pages/timbangan/masuk.php" class="btn btn-primary btn-lg d-flex align-items-center justify-content-center gap-3 py-3">
                    <i class="fa-solid fa-truck-ramp-box fs-4"></i>
                    <div class="text-start">
                        <div class="fw-bold text-dark">Timbang Masuk (Bruto)</div>
                        <div class="small text-dark text-opacity-75" style="font-size: 0.75rem;">Catat berat kotor truk sawit</div>
                    </div>
                </a>
                
                <a href="<?= BASE_URL ?>/pages/timbangan/keluar.php" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-center gap-3 py-3">
                    <i class="fa-solid fa-truck-moving fs-4"></i>
                    <div class="text-start">
                        <div class="fw-bold">Timbang Keluar (Tara)</div>
                        <div class="small text-secondary" style="font-size: 0.75rem;">Input berat kosong truk & hitung netto</div>
                    </div>
                </a>
            </div>
            
            <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success border-opacity-10 rounded-3 text-center">
                <div class="text-secondary small">Harga Pembelian TBS Saat Ini:</div>
                <h3 class="fw-bold text-success mt-1 mb-0">Rp <?= number_format($app_settings['harga_tbs'], 2) ?> <span style="font-size: 1rem; font-weight: normal;">/ Kg</span></h3>
            </div>
        </div>
    </div>
</div>

<!-- Pending Weighing Table Section -->
<div class="glass-card animated-fade-in mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>Kendaraan Sedang Antri (Belum Timbang Keluar)</h5>
        <span class="badge bg-warning text-dark fw-bold"><?= count($pendingList) ?> Kendaraan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Jam Masuk</th>
                    <th>No. Polisi</th>
                    <th>Nama Supir</th>
                    <th>Supplier / Petani</th>
                    <th>Berat Bruto</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingList)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            <i class="fa-solid fa-check-double text-success d-block fs-3 mb-2"></i>
                            Tidak ada antrian kendaraan saat ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pendingList as $row): ?>
                        <tr>
                            <td><span class="font-monospace fw-bold text-info"><?= $row['no_tiket'] ?></span></td>
                            <td><?= date("H:i", strtotime($row['tanggal_masuk'])) ?></td>
                            <td><span class="badge bg-secondary py-2"><?= $row['no_polisi'] ?></span></td>
                            <td><?= htmlspecialchars($row['nama_supir']) ?></td>
                            <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                            <td><span class="fw-bold"><?= number_format($row['berat_bruto']) ?> Kg</span></td>
                            <td class="text-center">
                                <a href="<?= BASE_URL ?>/pages/timbangan/keluar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm fw-bold px-3">
                                    <i class="fa-solid fa-weight-scale me-1"></i>Timbang Tara
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($stats['chart_labels']) ?>,
            datasets: [{
                label: 'Tonase Bersih (Kg)',
                data: <?= json_encode($stats['chart_data']) ?>,
                backgroundColor: 'rgba(46, 204, 113, 0.4)',
                borderColor: '#2ecc71',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(46, 204, 113, 0.7)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    grid: {
                        color: 'rgba(46, 204, 113, 0.05)'
                    },
                    ticks: {
                        color: '#a4b0be'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#a4b0be'
                    }
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
