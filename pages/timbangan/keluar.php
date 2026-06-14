<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Timbangan.php';

$timbanganModel = new Timbangan();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$timbangan = null;
if ($id > 0) {
    $timbangan = $timbanganModel->getById($id);
    if (!$timbangan || $timbangan['status'] !== 'pending') {
        $_SESSION['error'] = "Data timbangan tidak ditemukan atau sudah selesai timbang.";
        echo "<script>window.location.href = 'keluar.php';</script>";
        exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_id = (int)$_POST['id'];
    $berat_tara = (float)$_POST['berat_tara'];
    
    $success = $timbanganModel->timbangKeluar($target_id, $berat_tara);
    
    if ($success) {
        $_SESSION['success'] = "Timbang keluar berhasil disimpan. Silakan cetak tiket.";
        echo "<script>window.open('cetak.php?id=" . $target_id . "', '_blank'); window.location.href = 'index.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal memproses timbang keluar.";
    }
}

// Fetch all pending list for quick selection dropdown
$pendingList = $timbanganModel->getPending();
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-truck-moving text-success fs-4"></i>
                <h4 class="m-0 fw-bold">Timbang Keluar (Tara / Berat Kosong)</h4>
            </div>

            <?php if (!$timbangan): ?>
                <!-- Dropdown selection if no ID is selected -->
                <div class="mb-4">
                    <label for="select_timbangan" class="form-label fw-bold">Pilih Kendaraan Antri</label>
                    <select class="form-select fs-5 py-3" id="select_timbangan" onchange="if(this.value) window.location.href='keluar.php?id='+this.value">
                        <option value="">-- Silakan Pilih Antrian Tiket / Kendaraan --</option>
                        <?php foreach ($pendingList as $row): ?>
                            <option value="<?= $row['id'] ?>">
                                <?= $row['no_tiket'] ?> - <?= htmlspecialchars($row['no_polisi']) ?> [<?= htmlspecialchars($row['nama_supir']) ?>] - Bruto: <?= number_format($row['berat_bruto']) ?> Kg
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if (empty($pendingList)): ?>
                    <div class="alert alert-info border-info text-center py-4 bg-info bg-opacity-10 text-info">
                        <i class="fa-solid fa-square-poll-horizontal fs-3 d-block mb-2"></i>
                        Tidak ada antrian kendaraan timbang masuk saat ini.
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Weigh-out details and entry form -->
                <div class="p-3 mb-4 rounded-3 border border-secondary bg-dark bg-opacity-25">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <span class="text-secondary small">No. Tiket:</span>
                            <div class="fw-bold font-monospace text-info"><?= $timbangan['no_tiket'] ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="text-secondary small">No. Polisi:</span>
                            <div class="fw-bold"><span class="badge bg-secondary font-monospace"><?= htmlspecialchars($timbangan['no_polisi']) ?></span></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="text-secondary small">Nama Supir:</span>
                            <div class="fw-bold text-light"><?= htmlspecialchars($timbangan['nama_supir']) ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="text-secondary small">Supplier / Petani:</span>
                            <div class="fw-bold text-light"><?= htmlspecialchars($timbangan['nama_supplier']) ?></div>
                        </div>
                    </div>
                </div>

                <form action="keluar.php" method="POST">
                    <input type="hidden" name="id" value="<?= $timbangan['id'] ?>">

                    <div class="row">
                        <!-- Berat Bruto (Read only) -->
                        <div class="col-md-6 mb-3">
                            <label for="berat_bruto" class="form-label text-secondary">Berat Bruto (Berat Kotor Masuk)</label>
                            <div class="input-group">
                                <input type="number" class="form-control bg-secondary bg-opacity-10 border-secondary fw-bold text-secondary fs-5" id="berat_bruto" value="<?= $timbangan['berat_bruto'] ?>" readonly>
                                <span class="input-group-text bg-secondary border-secondary text-light">Kg</span>
                            </div>
                        </div>
                        
                        <!-- Berat Tara (Input) -->
                        <div class="col-md-6 mb-3">
                            <label for="berat_tara" class="form-label text-warning fw-bold">Berat Tara (Berat Kosong Truk)</label>
                            <div class="input-group">
                                <input type="number" step="1" class="form-control fw-bold fs-5 text-warning border-warning" id="berat_tara" name="berat_tara" required min="1" placeholder="Masukkan berat kosong...">
                                <span class="input-group-text bg-warning border-warning text-dark fw-bold">Kg</span>
                            </div>
                            <div class="form-text text-secondary">Masukkan berat kosong truk timbang keluar.</div>
                        </div>
                    </div>

                    <!-- Netto (Autocalculated) -->
                    <div class="p-3 my-4 rounded-3 text-center" style="background-color: rgba(46, 204, 113, 0.1); border: 1px solid rgba(46, 204, 113, 0.3);">
                        <span class="text-secondary small">Berat Bersih (Netto):</span>
                        <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                            <input type="text" id="berat_netto" class="text-center bg-transparent border-0 fw-bold fs-1 text-success w-50" value="0.00" readonly>
                            <span class="fs-4 text-success fw-bold">Kg</span>
                        </div>
                        <small class="text-secondary">Formula: Netto = Bruto - Tara</small>
                    </div>

                    <hr class="border-secondary my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="keluar.php" class="btn btn-outline-secondary px-4">Pilih Kendaraan Lain</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-circle-check me-2"></i>Simpan & Cetak Tiket
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
