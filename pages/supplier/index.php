<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Supplier.php';

$supplierModel = new Supplier();
$list_supplier = $supplierModel->getAll();
?>

<div class="glass-card animated-fade-in mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-users text-success fs-4"></i>
            <h4 class="m-0 fw-bold">Daftar Supplier / Petani</h4>
        </div>
        <a href="create.php" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>Tambah Supplier
        </a>
    </div>

    <!-- Search/Filter Input -->
    <div class="mb-3">
        <input type="text" id="filterInput" class="form-control" placeholder="Cari nama supplier, alamat atau telepon..." onkeyup="filterTable()">
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="supplierTable">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Supplier</th>
                    <th style="width: 25%;">Alamat</th>
                    <th style="width: 15%;">No. HP</th>
                    <th style="width: 15%;">Tipe</th>
                    <th style="width: 15%;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_supplier)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">Belum ada data supplier.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_supplier as $supplier): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($supplier['nama']) ?></td>
                            <td><?= htmlspecialchars($supplier['alamat'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($supplier['no_hp']) ?></td>
                            <td>
                                <?php if ($supplier['tipe'] === 'plasma'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">PLASMA</span>
                                <?php else: ?>
                                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-2 rounded-pill">SWADAYA</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="edit.php?id=<?= $supplier['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $supplier['id'] ?>, '<?= htmlspecialchars($supplier['nama']) ?>')" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById("filterInput");
    const filter = input.value.toLowerCase();
    const table = document.getElementById("supplierTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let match = false;
        const tds = tr[i].getElementsByTagName("td");
        
        // Search through nama (index 1), alamat (index 2), hp (index 3)
        for (let j = 1; j <= 3; j++) {
            if (tds[j]) {
                const textValue = tds[j].textContent || tds[j].innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    match = true;
                    break;
                }
            }
        }
        tr[i].style.display = match ? "" : "none";
    }
}

function confirmDelete(id, name) {
    if (confirm(`Apakah Anda yakin ingin menghapus supplier "${name}"?`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
