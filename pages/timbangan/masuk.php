<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Timbangan.php';

$timbanganModel = new Timbangan();
$next_ticket = $timbanganModel->generateTicketNumber();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $timbanganModel->timbangMasuk([
        'supir_id' => $_POST['supir_id'],
        'kendaraan_id' => $_POST['kendaraan_id'],
        'supplier_id' => $_POST['supplier_id'],
        'berat_bruto' => $_POST['berat_bruto'],
        'catatan' => $_POST['catatan']
    ]);

    if ($success) {
        $_SESSION['success'] = "Timbang masuk berhasil disimpan. Tiket: " . $next_ticket;
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal menyimpan data timbang masuk.";
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-truck-ramp-box text-success fs-4"></i>
                    <h4 class="m-0 fw-bold">Timbang Masuk (Bruto / Berat Kotor)</h4>
                </div>
                <div class="text-end">
                    <span class="text-secondary small">No. Tiket Baru:</span>
                    <h5 class="font-monospace text-info fw-bold m-0"><?= $next_ticket ?></h5>
                </div>
            </div>

            <form action="masuk.php" method="POST" autocomplete="off">
                <!-- Hidden inputs for foreign keys -->
                <input type="hidden" name="supir_id" id="supir_id" required>
                <input type="hidden" name="kendaraan_id" id="kendaraan_id" required>
                <input type="hidden" name="supplier_id" id="supplier_id" required>

                <!-- Step 1: Vehicle selection -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kendaraan_search" class="form-label">Nomor Polisi (Cari/Ketik)</label>
                        <input type="text" class="form-control font-monospace text-uppercase" id="kendaraan_search" placeholder="Ketik plat nomor..." required>
                        <div class="form-text text-secondary">Ketik plat nomor kendaraan master untuk mencari.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="supir_search" class="form-label">Nama Supir (Cari/Ketik)</label>
                        <input type="text" class="form-control" id="supir_search" placeholder="Ketik nama supir..." required>
                        <div class="form-text text-secondary">Ketik nama supir master untuk mencari.</div>
                    </div>
                </div>

                <!-- Step 2: Supplier selection -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="supplier_search" class="form-label">Supplier / Petani Asal (Cari/Ketik)</label>
                        <input type="text" class="form-control" id="supplier_search" placeholder="Ketik nama supplier..." required>
                        <div class="form-text text-secondary">Ketik nama supplier master untuk mencari.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="berat_bruto" class="form-label">Berat Bruto (Berat Kotor Truk)</label>
                        <div class="input-group">
                            <input type="number" step="1" class="form-control fw-bold fs-5 text-success" id="berat_bruto" name="berat_bruto" required min="1" placeholder="0">
                            <span class="input-group-text bg-success border-success text-dark fw-bold">Kg</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label">Catatan Tambahan</label>
                    <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Kondisi buah, tumpukan, dll... (opsional)"></textarea>
                </div>

                <hr class="border-secondary my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-outline-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-circle-down me-2"></i>Simpan Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
