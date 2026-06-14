<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Timbangan.php';

$timbanganModel = new Timbangan();
$list_timbangan = $timbanganModel->getAll();
?>

<div class="glass-card animated-fade-in mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-list-check text-success fs-4"></i>
            <h4 class="m-0 fw-bold">Riwayat Transaksi Timbangan</h4>
        </div>
        <div class="d-flex gap-2">
            <a href="masuk.php" class="btn btn-primary">
                <i class="fa-solid fa-truck-ramp-box me-2"></i>Timbang Masuk
            </a>
        </div>
    </div>

    <!-- Filter Controls -->
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <input type="text" id="filterInput" class="form-control" placeholder="Cari nomor tiket, no. polisi, supir, supplier..." onkeyup="filterTable()">
        </div>
        <div class="col-md-4">
            <select id="statusFilter" class="form-select" onchange="filterTable()">
                <option value="">Semua Status</option>
                <option value="pending">PENDING (Baru Masuk)</option>
                <option value="completed">COMPLETED (Selesai)</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="timbanganTable">
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Waktu Masuk</th>
                    <th>No. Polisi</th>
                    <th>Nama Supir</th>
                    <th>Supplier / Petani</th>
                    <th>Bruto (Kg)</th>
                    <th>Tara (Kg)</th>
                    <th>Netto (Kg)</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_timbangan)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-4 text-secondary">Belum ada riwayat transaksi timbangan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($list_timbangan as $timbangan): ?>
                        <tr data-status="<?= $timbangan['status'] ?>">
                            <td><span class="font-monospace fw-bold text-info"><?= $timbangan['no_tiket'] ?></span></td>
                            <td>
                                <div style="font-size: 0.85rem;"><?= date("d/m/Y", strtotime($timbangan['tanggal_masuk'])) ?></div>
                                <div class="text-secondary" style="font-size: 0.75rem;"><?= date("H:i", strtotime($timbangan['tanggal_masuk'])) ?></div>
                            </td>
                            <td><span class="badge bg-secondary font-monospace"><?= htmlspecialchars($timbangan['no_polisi']) ?></span></td>
                            <td><?= htmlspecialchars($timbangan['nama_supir']) ?></td>
                            <td><?= htmlspecialchars($timbangan['nama_supplier']) ?></td>
                            <td><?= number_format($timbangan['berat_bruto']) ?></td>
                            <td><?= $timbangan['berat_tara'] !== null ? number_format($timbangan['berat_tara']) : '-' ?></td>
                            <td class="fw-bold text-success"><?= $timbangan['berat_netto'] !== null ? number_format($timbangan['berat_netto']) : '-' ?></td>
                            <td>
                                <?php if ($timbangan['status'] === 'pending'): ?>
                                    <span class="badge-pending">PENDING</span>
                                <?php else: ?>
                                    <span class="badge-completed">COMPLETED</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="detail.php?id=<?= $timbangan['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    
                                    <?php if ($timbangan['status'] === 'pending'): ?>
                                        <a href="keluar.php?id=<?= $timbangan['id'] ?>" class="btn btn-sm btn-warning fw-bold" title="Timbang Keluar (Tara)">
                                            <i class="fa-solid fa-weight-scale"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="cetak.php?id=<?= $timbangan['id'] ?>" target="_blank" class="btn btn-sm btn-outline-success" title="Cetak Tiket">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <button onclick="confirmDelete(<?= $timbangan['id'] ?>, '<?= $timbangan['no_tiket'] ?>')" class="btn btn-sm btn-outline-danger" title="Hapus">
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
    const searchInput = document.getElementById("filterInput");
    const searchFilter = searchInput.value.toLowerCase();
    const statusFilter = document.getElementById("statusFilter").value;
    const table = document.getElementById("timbanganTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let textMatch = false;
        let statusMatch = false;
        
        const row = tr[i];
        const rowStatus = row.getAttribute("data-status");
        
        // Check status filter
        if (statusFilter === "" || rowStatus === statusFilter) {
            statusMatch = true;
        }

        // Check text search
        const tds = row.getElementsByTagName("td");
        // fields to search: no_tiket (0), no_polisi (2), supir (3), supplier (4)
        const searchIndices = [0, 2, 3, 4];
        for (let j of searchIndices) {
            if (tds[j]) {
                const textValue = tds[j].textContent || tds[j].innerText;
                if (textValue.toLowerCase().indexOf(searchFilter) > -1) {
                    textMatch = true;
                    break;
                }
            }
        }
        
        row.style.display = (textMatch && statusMatch) ? "" : "none";
    }
}

function confirmDelete(id, ticket) {
    if (confirm(`Apakah Anda yakin ingin menghapus tiket timbangan "${ticket}"? Data akan terhapus permanen.`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
