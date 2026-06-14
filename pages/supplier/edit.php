<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Supplier.php';

$supplierModel = new Supplier();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$supplier = $supplierModel->getById($id);

if (!$supplier) {
    $_SESSION['error'] = "Data supplier tidak ditemukan.";
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $supplierModel->update($id, [
        'nama' => $_POST['nama'],
        'alamat' => $_POST['alamat'],
        'no_hp' => $_POST['no_hp'],
        'tipe' => $_POST['tipe']
    ]);

    if ($success) {
        $_SESSION['success'] = "Data supplier berhasil diperbarui.";
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal memperbarui data supplier.";
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-pen-to-square text-success fs-4"></i>
                <h4 class="m-0 fw-bold">Edit Data Supplier</h4>
            </div>

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Supplier / Petani</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($supplier['nama']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">Nomor Telepon / HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($supplier['no_hp']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tipe" class="form-label">Tipe Supplier</label>
                        <select class="form-select" id="tipe" name="tipe" required>
                            <option value="swadaya" <?= $supplier['tipe'] === 'swadaya' ? 'selected' : '' ?>>Swadaya (Mandiri)</option>
                            <option value="plasma" <?= $supplier['tipe'] === 'plasma' ? 'selected' : '' ?>>Plasma (Kemitraan)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($supplier['alamat']) ?></textarea>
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
