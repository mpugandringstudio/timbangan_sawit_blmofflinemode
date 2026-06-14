<?php
session_start();
require_once __DIR__ . '/../../classes/Kendaraan.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $kendaraanModel = new Kendaraan();
    try {
        $success = $kendaraanModel->delete($id);
        if ($success) {
            $_SESSION['success'] = "Kendaraan berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus kendaraan.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
} else {
    $_SESSION['error'] = "ID Kendaraan tidak valid.";
}

header("Location: index.php");
exit;
?>
