<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Timbangan.php';
require_once __DIR__ . '/../../classes/Pengaturan.php';

$timbanganModel = new Timbangan();
$pengaturanModel = new Pengaturan();
$settings = $pengaturanModel->get();
$harga_tbs = (float)$settings['harga_tbs'];

$start = $_GET['tanggal_mulai'] ?? date("Y-m-01");
$end = $_GET['tanggal_selesai'] ?? date("Y-m-d");

$data_laporan = $timbanganModel->getLaporanPeriodik($start, $end);

// Totals
$total_bruto = 0;
$total_tara = 0;
$total_netto = 0;
$total_bayar = 0;
foreach ($data_laporan as $row) {
    $total_bruto += (float)$row['berat_bruto'];
    $total_tara += (float)($row['berat_tara'] ?? 0);
    $total_netto += (float)($row['berat_netto'] ?? 0);
}
$total_bayar = $total_netto * $harga_tbs;
?>

<div class="glass-card animated-fade-in mb-4 no-print">
    <div class="d-flex align-items-center gap-2 mb-4">
        <i class="fa-solid fa-file-prescription text-success fs-4"></i>
        <h4 class="m-0 fw-bold">Laporan Periodik Timbangan</h4>
    </div>
    
    <form action="periodik.php" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?= htmlspecialchars($start) ?>" required>
        </div>
        <div class="col-md-3">
            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?= htmlspecialchars($end) ?>" required>
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fa-solid fa-magnifying-glass me-2"></i>Tampilkan Laporan
            </button>
            <?php if (!empty($data_laporan)): ?>
                <a href="export_csv.php?type=periodik&start=<?= $start ?>&end=<?= $end ?>" class="btn btn-outline-success px-3">
                    <i class="fa-solid fa-file-csv me-2"></i>Export CSV
                </a>
                <button onclick="window.print()" class="btn btn-outline-primary px-3">
                    <i class="fa-solid fa-print me-2"></i>Cetak Laporan
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Report Summary cards -->
<?php if (!empty($data_laporan)): ?>
<div class="row g-4 mb-4 animated-fade-in">
    <div class="col-md-3">
        <div class="glass-card text-center py-3">
            <span class="text-secondary small text-uppercase">Total Transaksi</span>
            <h3 class="fw-bold mt-2 text-info"><?= count($data_laporan) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center py-3">
            <span class="text-secondary small text-uppercase">Total Netto</span>
            <h3 class="fw-bold mt-2 text-success"><?= number_format($total_netto) ?> Kg</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center py-3">
            <span class="text-secondary small text-uppercase">Harga Rata-Rata</span>
            <h3 class="fw-bold mt-2 text-light">Rp <?= number_format($harga_tbs) ?>/Kg</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center py-3">
            <span class="text-secondary small text-uppercase">Total Nilai Pembayaran</span>
            <h3 class="fw-bold mt-2 text-success">Rp <?= number_format($total_bayar, 2) ?></h3>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Printable Report Header -->
<div class="d-none d-print-block mb-4 text-center">
    <h3 class="fw-bold text-uppercase m-0"><?= htmlspecialchars($settings['nama_perusahaan']) ?></h3>
    <p class="m-0" style="font-size: 0.9rem;"><?= htmlspecialchars($settings['alamat']) ?> | Telp: <?= htmlspecialchars($settings['telepon']) ?></p>
    <hr style="border-top: 2px solid #000; margin: 10px 0;">
    <h4 class="fw-bold text-uppercase">Laporan Periodik Transaksi Timbangan</h4>
    <h5>Periode: <?= date("d/m/Y", strtotime($start)) ?> s/d <?= date("d/m/Y", strtotime($end)) ?></h5>
</div>

<!-- Main Table Card -->
<div class="glass-card animated-fade-in mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Keluar</th>
                    <th>No. Polisi</th>
                    <th>Nama Supir</th>
                    <th>Supplier / Petani</th>
                    <th>Bruto (Kg)</th>
                    <th>Tara (Kg)</th>
                    <th>Netto (Kg)</th>
                    <th>Total Nilai (Rp)</th>
                    <th class="no-print">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data_laporan)): ?>
                    <tr>
                        <td colspan="11" class="text-center py-4 text-secondary">Tidak ada data transaksi timbangan pada periode ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data_laporan as $row): ?>
                        <?php 
                        $nilai = $row['berat_netto'] !== null ? $row['berat_netto'] * $harga_tbs : 0;
                        ?>
                        <tr>
                            <td><span class="font-monospace fw-bold text-info"><?= $row['no_tiket'] ?></span></td>
                            <td><?= date("d/m/Y H:i", strtotime($row['tanggal_masuk'])) ?></td>
                            <td><?= $row['tanggal_keluar'] ? date("d/m/Y H:i", strtotime($row['tanggal_keluar'])) : '-' ?></td>
                            <td><span class="badge bg-secondary font-monospace"><?= htmlspecialchars($row['no_polisi']) ?></span></td>
                            <td><?= htmlspecialchars($row['nama_supir']) ?></td>
                            <td><?= htmlspecialchars($row['nama_supplier']) ?> (<?= htmlspecialchars(strtoupper($row['tipe_supplier'])) ?>)</td>
                            <td><?= number_format($row['berat_bruto']) ?></td>
                            <td><?= $row['berat_tara'] !== null ? number_format($row['berat_tara']) : '-' ?></td>
                            <td class="fw-bold text-success"><?= $row['berat_netto'] !== null ? number_format($row['berat_netto']) : '-' ?></td>
                            <td class="fw-bold"><?= $row['berat_netto'] !== null ? number_format($nilai) : '-' ?></td>
                            <td class="no-print">
                                <?php if ($row['status'] === 'pending'): ?>
                                    <span class="badge-pending">PENDING</span>
                                <?php else: ?>
                                    <span class="badge-completed">COMPLETED</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Totals row -->
                    <tr class="fw-bold border-top border-secondary">
                        <td colspan="6" class="text-end">TOTAL REKAPITULASI:</td>
                        <td><?= number_format($total_bruto) ?></td>
                        <td><?= number_format($total_tara) ?></td>
                        <td class="text-success"><?= number_format($total_netto) ?></td>
                        <td class="text-success">Rp <?= number_format($total_bayar) ?></td>
                        <td class="no-print"></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
