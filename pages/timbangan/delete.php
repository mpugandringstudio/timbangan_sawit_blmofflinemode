<?php
session_start();
require_once __DIR__ . '/../../classes/Timbangan.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $timbanganModel = new Timbangan();
    $success = $timbanganModel->delete($id);
    if ($success) {
        $_SESSION['success'] = "Tiket timbangan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus tiket timbangan.";
    }
} else {
    $_SESSION['error'] = "ID Tiket tidak valid.";
}

header("Location: index.php");
exit;
?>
