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

$data_laporan = $timbanganModel->getLaporanPerSupplier($start, $end);

// Totals rekap
$grand_total_transaksi = 0;
$grand_total_bruto = 0;
$grand_total_tara = 0;
$grand_total_netto = 0;
$grand_total_bayar = 0;

foreach ($data_laporan as $row) {
    $grand_total_transaksi += (int)$row['total_transaksi'];
    $grand_total_bruto += (float)$row['total_bruto'];
    $grand_total_tara += (float)$row['total_tara'];
    $grand_total_netto += (float)$row['total_netto'];
}
$grand_total_bayar = $grand_total_netto * $harga_tbs;
?>

<div class="glass-card animated-fade-in mb-4 no-print">
    <div class="d-flex align-items-center gap-2 mb-4">
        <i class="fa-solid fa-file-user text-success fs-4"></i>
        <h4 class="m-0 fw-bold">Laporan Rekap Tonase Per Supplier</h4>
    </div>
    
    <form action="per_supplier.php" method="GET" class="row g-3 align-items-end">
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
                <i class="fa-solid fa-magnifying-glass me-2"></i>Tampilkan Rekap
            </button>
            <?php if (!empty($data_laporan)): ?>
                <a href="export_csv.php?type=supplier&start=<?= $start ?>&end=<?= $end ?>" class="btn btn-outline-success px-3">
                    <i class="fa-solid fa-file-csv me-2"></i>Export CSV
                </a>
                <button onclick="window.print()" class="btn btn-outline-primary px-3">
                    <i class="fa-solid fa-print me-2"></i>Cetak Laporan
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Printable Report Header -->
<div class="d-none d-print-block mb-4 text-center">
    <h3 class="fw-bold text-uppercase m-0"><?= htmlspecialchars($settings['nama_perusahaan']) ?></h3>
    <p class="m-0" style="font-size: 0.9rem;"><?= htmlspecialchars($settings['alamat']) ?> | Telp: <?= htmlspecialchars($settings['telepon']) ?></p>
    <hr style="border-top: 2px solid #000; margin: 10px 0;">
    <h4 class="fw-bold text-uppercase">Laporan Rekapitulasi Tonase TBS Per Supplier</h4>
    <h5>Periode: <?= date("d/m/Y", strtotime($start)) ?> s/d <?= date("d/m/Y", strtotime($end)) ?></h5>
</div>

<!-- Main Table Card -->
<div class="glass-card animated-fade-in mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Supplier / Petani</th>
                    <th style="width: 15%;">Tipe</th>
                    <th style="width: 15%;">Jumlah Rit (Tiket)</th>
                    <th style="width: 15%;">Total Bruto (Kg)</th>
                    <th style="width: 15%;">Total Tara (Kg)</th>
                    <th style="width: 15%;">Total Netto (Kg)</th>
                    <th style="width: 20%;">Total Estimasi Bayar (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data_laporan)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-secondary">Tidak ada data rekap supplier pada periode ini.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($data_laporan as $row): ?>
                        <?php 
                        $nilai = (float)$row['total_netto'] * $harga_tbs;
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold text-light"><?= htmlspecialchars($row['nama_supplier']) ?></td>
                            <td>
                                <?php if ($row['tipe_supplier'] === 'plasma'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-1 rounded-pill">PLASMA</span>
                                <?php else: ?>
                                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-1 rounded-pill">SWADAYA</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($row['total_transaksi']) ?> Rit</td>
                            <td><?= number_format($row['total_bruto']) ?></td>
                            <td><?= number_format($row['total_tara']) ?></td>
                            <td class="fw-bold text-success"><?= number_format($row['total_netto']) ?></td>
                            <td class="fw-bold text-success">Rp <?= number_format($nilai) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Totals row -->
                    <tr class="fw-bold border-top border-secondary">
                        <td colspan="3" class="text-end">TOTAL REKAPITULASI:</td>
                        <td><?= number_format($grand_total_transaksi) ?> Rit</td>
                        <td><?= number_format($grand_total_bruto) ?></td>
                        <td><?= number_format($grand_total_tara) ?></td>
                        <td class="text-success"><?= number_format($grand_total_netto) ?></td>
                        <td class="text-success">Rp <?= number_format($grand_total_bayar) ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
