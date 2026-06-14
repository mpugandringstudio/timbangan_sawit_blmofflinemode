<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Supir.php';

$supirModel = new Supir();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$supir = $supirModel->getById($id);

if (!$supir) {
    $_SESSION['error'] = "Data supir tidak ditemukan.";
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $supirModel->update($id, [
        'nama' => $_POST['nama'],
        'no_ktp' => $_POST['no_ktp'],
        'no_hp' => $_POST['no_hp'],
        'alamat' => $_POST['alamat']
    ]);

    if ($success) {
        $_SESSION['success'] = "Data supir berhasil diperbarui.";
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal memperbarui data supir.";
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-pen-to-square text-success fs-4"></i>
                <h4 class="m-0 fw-bold">Edit Data Supir</h4>
            </div>

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($supir['nama']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_ktp" class="form-label">Nomor KTP (NIK)</label>
                        <input type="text" class="form-control font-monospace" id="no_ktp" name="no_ktp" value="<?= htmlspecialchars($supir['no_ktp']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">Nomor Telepon / HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($supir['no_hp']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($supir['alamat']) ?></textarea>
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
