<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Supplier.php';

$query = $_GET['q'] ?? '';
$supplierModel = new Supplier();
$results = $supplierModel->search($query);

echo json_encode($results);
?>
