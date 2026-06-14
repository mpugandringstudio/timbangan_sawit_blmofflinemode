<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Supir.php';

$supirModel = new Supir();
$list_supir = $supirModel->getAll();
?>

<div class="glass-card animated-fade-in mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-id-card text-success fs-4"></i>
            <h4 class="m-0 fw-bold">Daftar Supir</h4>
        </div>
        <a href="create.php" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>Tambah Supir
        </a>
    </div>

    <!-- Search/Filter Input -->
    <div class="mb-3">
        <input type="text" id="filterInput" class="form-control" placeholder="Cari nama supir, no. KTP atau telepon..." onkeyup="filterTable()">
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="supirTable">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Supir</th>
                    <th style="width: 20%;">No. KTP</th>
                    <th style="width: 15%;">No. HP</th>
                    <th style="width: 20%;">Alamat</th>
                    <th style="width: 15%;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_supir)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">Belum ada data supir.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_supir as $supir): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($supir['nama']) ?></td>
                            <td class="font-monospace"><?= htmlspecialchars($supir['no_ktp']) ?></td>
                            <td><?= htmlspecialchars($supir['no_hp']) ?></td>
                            <td><?= htmlspecialchars($supir['alamat'] ?: '-') ?></td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="edit.php?id=<?= $supir['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $supir['id'] ?>, '<?= htmlspecialchars($supir['nama']) ?>')" class="btn btn-sm btn-outline-danger" title="Hapus">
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
    const table = document.getElementById("supirTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let match = false;
        const tds = tr[i].getElementsByTagName("td");
        
        // Search through nama (index 1), ktp (index 2), hp (index 3)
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
    if (confirm(`Apakah Anda yakin ingin menghapus supir "${name}"?`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
