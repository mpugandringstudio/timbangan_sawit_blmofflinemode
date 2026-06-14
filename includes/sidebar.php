<?php
$current_uri = $_SERVER['REQUEST_URI'];
function isActive($path) {
    global $current_uri;
    return strpos($current_uri, $path) !== false ? 'active' : '';
}
// Special check for dashboard/index
$is_dashboard = (strpos($current_uri, 'dashboard.php') !== false) || (substr($current_uri, -1) === '/') || (strpos($current_uri, 'index.php') !== false && strpos($current_uri, 'pages') === false);
?>
<div class="sidebar no-print">
    <a href="<?= BASE_URL ?>/index.php" class="sidebar-brand">
        <i class="fa-solid fa-seedling"></i>
        <span>SAWIT SCALE</span>
    </a>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?= BASE_URL ?>/pages/dashboard.php" class="sidebar-link <?= $is_dashboard ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="mt-3">
            <span class="text-uppercase text-secondary px-3" style="font-size: 0.75rem; font-weight: 700;">Transaksi</span>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/timbangan/masuk.php" class="sidebar-link <?= isActive('timbangan/masuk.php') ?>">
                <i class="fa-solid fa-truck-ramp-box"></i>
                <span>Timbang Masuk</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/timbangan/keluar.php" class="sidebar-link <?= isActive('timbangan/keluar.php') ?>">
                <i class="fa-solid fa-truck-moving"></i>
                <span>Timbang Keluar</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/timbangan/index.php" class="sidebar-link <?= (isActive('timbangan/') && !isActive('timbangan/masuk.php') && !isActive('timbangan/keluar.php')) ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check"></i>
                <span>Riwayat Timbangan</span>
            </a>
        </li>
        
        <li class="mt-3">
            <span class="text-uppercase text-secondary px-3" style="font-size: 0.75rem; font-weight: 700;">Data Master</span>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/supir/index.php" class="sidebar-link <?= isActive('supir/') ?>">
                <i class="fa-solid fa-id-card"></i>
                <span>Supir</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/kendaraan/index.php" class="sidebar-link <?= isActive('kendaraan/') ?>">
                <i class="fa-solid fa-truck"></i>
                <span>Kendaraan</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/supplier/index.php" class="sidebar-link <?= isActive('supplier/') ?>">
                <i class="fa-solid fa-users"></i>
                <span>Supplier / Petani</span>
            </a>
        </li>
        
        <li class="mt-3">
            <span class="text-uppercase text-secondary px-3" style="font-size: 0.75rem; font-weight: 700;">Laporan</span>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/laporan/harian.php" class="sidebar-link <?= isActive('laporan/harian.php') ?>">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Laporan Harian</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/laporan/periodik.php" class="sidebar-link <?= isActive('laporan/periodik.php') ?>">
                <i class="fa-solid fa-file-prescription"></i>
                <span>Laporan Periodik</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/laporan/per_supplier.php" class="sidebar-link <?= isActive('laporan/per_supplier.php') ?>">
                <i class="fa-solid fa-file-user"></i>
                <span>Rekap Supplier</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pages/laporan/per_kendaraan.php" class="sidebar-link <?= isActive('laporan/per_kendaraan.php') ?>">
                <i class="fa-solid fa-file-shield"></i>
                <span>Rekap Kendaraan</span>
            </a>
        </li>
        
        <li class="mt-3">
            <span class="text-uppercase text-secondary px-3" style="font-size: 0.75rem; font-weight: 700;">Sistem</span>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/pengaturan.php" class="sidebar-link <?= isActive('pengaturan.php') ?>">
                <i class="fa-solid fa-gears"></i>
                <span>Pengaturan</span>
            </a>
        </li>
    </ul>
</div>
