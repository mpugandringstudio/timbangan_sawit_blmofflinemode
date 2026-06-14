<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Kendaraan.php';

$kendaraanModel = new Kendaraan();
$list_kendaraan = $kendaraanModel->getAll();
?>

<div class="glass-card animated-fade-in mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-truck text-success fs-4"></i>
            <h4 class="m-0 fw-bold">Daftar Kendaraan</h4>
        </div>
        <a href="create.php" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>Tambah Kendaraan
        </a>
    </div>

    <!-- Search/Filter Input -->
    <div class="mb-3">
        <input type="text" id="filterInput" class="form-control" placeholder="Cari nomor polisi atau jenis kendaraan..." onkeyup="filterTable()">
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="kendaraanTable">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 30%;">Nomor Polisi</th>
                    <th style="width: 30%;">Jenis Kendaraan</th>
                    <th style="width: 20%;">Kapasitas (Ton)</th>
                    <th style="width: 15%;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_kendaraan)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary">Belum ada data kendaraan.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_kendaraan as $kendaraan): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge bg-secondary py-2 px-3 fs-6 font-monospace"><?= htmlspecialchars($kendaraan['no_polisi']) ?></span></td>
                            <td class="fw-bold"><?= htmlspecialchars($kendaraan['jenis']) ?></td>
                            <td><?= number_format($kendaraan['kapasitas'], 2) ?> Ton</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="edit.php?id=<?= $kendaraan['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $kendaraan['id'] ?>, '<?= htmlspecialchars($kendaraan['no_polisi']) ?>')" class="btn btn-sm btn-outline-danger" title="Hapus">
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
    const table = document.getElementById("kendaraanTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let match = false;
        const tds = tr[i].getElementsByTagName("td");
        
        // Search through no_polisi (index 1), jenis (index 2)
        for (let j = 1; j <= 2; j++) {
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

function confirmDelete(id, no_polisi) {
    if (confirm(`Apakah Anda yakin ingin menghapus kendaraan dengan nomor polisi "${no_polisi}"?`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
