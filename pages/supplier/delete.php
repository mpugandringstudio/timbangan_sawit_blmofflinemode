<?php
session_start();
require_once __DIR__ . '/../../classes/Supplier.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $supplierModel = new Supplier();
    try {
        $success = $supplierModel->delete($id);
        if ($success) {
            $_SESSION['success'] = "Supplier berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus supplier.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
} else {
    $_SESSION['error'] = "ID Supplier tidak valid.";
}

header("Location: index.php");
exit;
?>
