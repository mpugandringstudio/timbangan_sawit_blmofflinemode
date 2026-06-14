<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Kendaraan.php';

$kendaraanModel = new Kendaraan();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kendaraan = $kendaraanModel->getById($id);

if (!$kendaraan) {
    $_SESSION['error'] = "Data kendaraan tidak ditemukan.";
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_polisi = strtoupper(trim($_POST['no_polisi']));
    
    // Check if plate belongs to another vehicle
    $exists = $kendaraanModel->getByNoPolisi($no_polisi);
    if ($exists && (int)$exists['id'] !== $id) {
        $_SESSION['error'] = "Kendaraan dengan nomor polisi $no_polisi sudah terdaftar pada data lain.";
    } else {
        $success = $kendaraanModel->update($id, [
            'no_polisi' => $no_polisi,
            'jenis' => $_POST['jenis'],
            'kapasitas' => $_POST['kapasitas']
        ]);

        if ($success) {
            $_SESSION['success'] = "Data kendaraan berhasil diperbarui.";
            echo "<script>window.location.href = 'index.php';</script>";
            exit;
        } else {
            $_SESSION['error'] = "Gagal memperbarui data kendaraan.";
        }
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-pen-to-square text-success fs-4"></i>
                <h4 class="m-0 fw-bold">Edit Data Kendaraan</h4>
            </div>

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_polisi" class="form-label">Nomor Polisi (Plat Nomor)</label>
                        <input type="text" class="form-control font-monospace text-uppercase" id="no_polisi" name="no_polisi" value="<?= htmlspecialchars($kendaraan['no_polisi']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label">Jenis Kendaraan</label>
                        <input type="text" class="form-control" id="jenis" name="jenis" value="<?= htmlspecialchars($kendaraan['jenis']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas Maksimal (Ton)</label>
                    <div class="input-group">
                        <input type="number" step="0.01" class="form-control" id="kapasitas" name="kapasitas" value="<?= htmlspecialchars($kendaraan['kapasitas']) ?>" required>
                        <span class="input-group-text bg-secondary border-secondary text-light">Ton</span>
                    </div>
                </div>

                <hr class="border-secondary my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-outline-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
