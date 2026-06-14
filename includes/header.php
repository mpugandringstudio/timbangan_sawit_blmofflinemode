<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Pengaturan.php';

$pengaturanModel = new Pengaturan();
$app_settings = $pengaturanModel->get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($app_settings['nama_perusahaan']) ?> - Sistem Timbangan Sawit</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Included here -->
        <?php include_once __DIR__ . '/sidebar.php'; ?>
        
        <!-- Wrapper for main content -->
        <div class="main-wrapper flex-grow-1">
            <!-- Topbar / Navbar header -->
            <header class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary no-print">
                <div>
                    <h5 class="text-secondary mb-0">Selamat Datang di</h5>
                    <h3 class="fw-bold text-success m-0"><?= htmlspecialchars($app_settings['nama_perusahaan']) ?></h3>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-success py-2 px-3 rounded-pill">
                        <i class="fa-solid fa-calendar-days me-2"></i><?= date("d M Y") ?>
                    </span>
                </div>
            </header>
            
            <!-- Session Alert notifications -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show animated-fade-in mb-4 no-print" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i><?= $_SESSION['success'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show animated-fade-in mb-4 no-print" role="alert">
                    <i class="fa-solid fa-circle-xmark me-2"></i><?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
