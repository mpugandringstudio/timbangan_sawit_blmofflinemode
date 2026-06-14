<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Supplier.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplierModel = new Supplier();
    $success = $supplierModel->create([
        'nama' => $_POST['nama'],
        'alamat' => $_POST['alamat'],
        'no_hp' => $_POST['no_hp'],
        'tipe' => $_POST['tipe']
    ]);

    if ($success) {
        $_SESSION['success'] = "Supplier baru berhasil ditambahkan.";
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        $_SESSION['error'] = "Gagal menambahkan supplier baru.";
    }
}
?>

<div class="row animated-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="glass-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-users text-success fs-4"></i>
                <h4 class="m-0 fw-bold">Tambah Supplier Baru</h4>
            </div>

            <form action="create.php" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Supplier / Petani</label>
                    <input type="text" class="form-control" id="nama" name="nama" required placeholder="Nama Koperasi atau Perorangan...">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">Nomor Telepon / HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" required placeholder="08xxxxxxxxxx...">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tipe" class="form-label">Tipe Supplier</label>
                        <select class="form-select" id="tipe" name="tipe" required>
                            <option value="swadaya">Swadaya (Mandiri)</option>
                            <option value="plasma">Plasma (Kemitraan)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Alamat kebun / supplier..."></textarea>
                </div>

                <hr class="border-secondary my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-outline-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
