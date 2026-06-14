<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Timbangan.php';
require_once __DIR__ . '/../../classes/Pengaturan.php';

$timbanganModel = new Timbangan();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$timbangan = $timbanganModel->getById($id);

if (!$timbangan) {
    $_SESSION['error'] = "Tiket timbangan tidak ditemukan.";
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

$pengaturanModel = new Pengaturan();
$settings = $pengaturanModel->get();
$harga_tbs = (float)$settings['harga_tbs'];
?>

<div class="row animated-fade-in">
    <div class="col-md-10 mx-auto">
        <!-- Main Details Card -->
        <div class="glass-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <i class="fa-solid fa-file-invoice text-success fs-3"></i>
                    <h4 class="m-0 fw-bold">Detail Tiket Timbangan</h4>
                </div>
                <div>
                    <span class="badge bg-secondary font-monospace fs-6 px-3 py-2"><?= $timbangan['no_tiket'] ?></span>
                </div>
            </div>

            <!-- Transaction Basic Info -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-secondary ps-0" style="width: 40%;">Status Tiket</td>
                            <td class="fw-bold">
                                <?php if ($timbangan['status'] === 'pending'): ?>
                                    <span class="badge-pending">PENDING (Baru Masuk)</span>
                                <?php else: ?>
                                    <span class="badge-completed">COMPLETED (Selesai)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">Tanggal Masuk</td>
                            <td class="text-light"><?= date("d M Y H:i:s", strtotime($timbangan['tanggal_masuk'])) ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">Tanggal Keluar</td>
                            <td class="text-light">
                                <?= $timbangan['tanggal_keluar'] ? date("d M Y H:i:s", strtotime($timbangan['tanggal_keluar'])) : '<span class="text-warning font-monospace">Belum Timbang Keluar</span>' ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-secondary ps-0" style="width: 40%;">Catatan</td>
                            <td class="text-light"><?= htmlspecialchars($timbangan['catatan'] ?: '-') ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <!-- Entity Info Details -->
            <div class="row g-4">
                <!-- Driver & Vehicle -->
                <div class="col-md-6">
                    <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-truck me-2"></i>Supir & Kendaraan</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-secondary ps-0" style="width: 40%;">Nama Supir</td>
                            <td class="fw-bold text-light"><?= htmlspecialchars($timbangan['nama_supir']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">KTP Supir</td>
                            <td class="font-monospace text-light"><?= htmlspecialchars($timbangan['ktp_supir']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">No. Polisi</td>
                            <td><span class="badge bg-secondary font-monospace fs-6"><?= htmlspecialchars($timbangan['no_polisi']) ?></span></td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">Jenis Kendaraan</td>
                            <td class="text-light"><?= htmlspecialchars($timbangan['jenis_kendaraan']) ?></td>
                        </tr>
                    </table>
                </div>

                <!-- Supplier -->
                <div class="col-md-6">
                    <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-users me-2"></i>Supplier / Petani</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-secondary ps-0" style="width: 40%;">Nama Supplier</td>
                            <td class="fw-bold text-light"><?= htmlspecialchars($timbangan['nama_supplier']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">Tipe Kemitraan</td>
                            <td>
                                <?php if ($timbangan['tipe_supplier'] === 'plasma'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-1 rounded-pill">PLASMA</span>
                                <?php else: ?>
                                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-1 rounded-pill">SWADAYA</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-secondary ps-0">Alamat Supplier</td>
                            <td class="text-light"><?= htmlspecialchars($timbangan['alamat_supplier'] ?: '-') ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <!-- Weight & Payment Calculations -->
            <div class="row g-4 align-items-center">
                <!-- Weigh weights details -->
                <div class="col-md-6">
                    <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-weight-scale me-2"></i>Hasil Timbangan</h5>
                    <div class="p-3 rounded-3 bg-dark bg-opacity-50 border border-secondary">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Berat Bruto (Kotor)</span>
                            <span class="fw-bold text-light"><?= number_format($timbangan['berat_bruto']) ?> Kg</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Berat Tara (Kosong)</span>
                            <span class="fw-bold text-light"><?= $timbangan['berat_tara'] !== null ? number_format($timbangan['berat_tara']) . ' Kg' : '-' ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top border-secondary mt-2">
                            <span class="text-success fw-bold">Berat Netto (Bersih)</span>
                            <span class="text-success fw-bold fs-5"><?= $timbangan['berat_netto'] !== null ? number_format($timbangan['berat_netto']) . ' Kg' : '-' ?></span>
                        </div>
                    </div>
                </div>

                <!-- Valuation -->
                <div class="col-md-6">
                    <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-calculator me-2"></i>Kalkulasi Pembayaran</h5>
                    <div class="p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Harga TBS (Per Kg)</span>
                            <span class="fw-bold text-success">Rp <?= number_format($harga_tbs, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Berat Netto</span>
                            <span class="fw-bold text-light"><?= $timbangan['berat_netto'] !== null ? number_format($timbangan['berat_netto']) . ' Kg' : '0 Kg' ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top border-success border-opacity-25 mt-2">
                            <span class="text-success fw-bold">Estimasi Total Bayar</span>
                            <span class="text-success fw-bold fs-4">
                                <?php if ($timbangan['berat_netto'] !== null): ?>
                                    Rp <?= number_format($timbangan['berat_netto'] * $harga_tbs, 2) ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <!-- Bottom Actions -->
            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-outline-secondary px-4">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                </a>
                
                <div class="d-flex gap-2">
                    <?php if ($timbangan['status'] === 'pending'): ?>
                        <a href="keluar.php?id=<?= $timbangan['id'] ?>" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-weight-scale me-2"></i>Lanjutkan Timbang Tara
                        </a>
                    <?php else: ?>
                        <a href="cetak.php?id=<?= $timbangan['id'] ?>" target="_blank" class="btn btn-success fw-bold text-dark px-4">
                            <i class="fa-solid fa-print me-2"></i>Cetak Tiket
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
