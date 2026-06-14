<?php
session_start();
require_once __DIR__ . '/../../classes/Supir.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $supirModel = new Supir();
    try {
        $success = $supirModel->delete($id);
        if ($success) {
            $_SESSION['success'] = "Supir berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus supir.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
} else {
    $_SESSION['error'] = "ID Supir tidak valid.";
}

header("Location: index.php");
exit;
?>
