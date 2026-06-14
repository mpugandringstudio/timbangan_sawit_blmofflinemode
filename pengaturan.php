<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Pengaturan.php';

$pengaturan = new Pengaturan();
$data_pengaturan = $pengaturan->get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $pengaturan->update([
        'nama_perusahaan' => $_POST['nama_perusahaan'],
        'alamat' => $_POST['alamat'],
        'telepon' => $_POST['telepon'],
        'harga_tbs' => $_POST['harga_tbs']
    ]);

    if ($success) {
        $_SESSION['success'] = "Pengaturan berhasil diperbarui.";
        echo "<script>window.location.href = 'pengaturan.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal memperbarui pengaturan.";
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <i class="fa-solid fa-gears text-success fs-3"></i>
                <h4 class="m-0 fw-bold">Pengaturan Sistem & Perusahaan</h4>
            </div>
            
            <form action="pengaturan.php" method="POST">
                <div class="mb-3">
                    <label for="nama_perusahaan" class="form-label">Nama Pabrik / Perusahaan</label>
                    <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="<?= htmlspecialchars($data_pengaturan['nama_perusahaan']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($data_pengaturan['alamat']) ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label">Nomor Telepon / HP</label>
                        <input type="text" class="form-control" id="telepon" name="telepon" value="<?= htmlspecialchars($data_pengaturan['telepon']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="harga_tbs" class="form-label">Harga TBS Kelapa Sawit (Per Kg)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-success border-success text-dark fw-bold">Rp</span>
                            <input type="number" step="0.01" class="form-control" id="harga_tbs" name="harga_tbs" value="<?= htmlspecialchars($data_pengaturan['harga_tbs']) ?>" required>
                        </div>
                    </div>
                </div>
                
                <hr class="border-secondary my-4">
                
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
