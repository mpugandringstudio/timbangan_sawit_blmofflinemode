<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Kendaraan.php';

$query = $_GET['q'] ?? '';
$kendaraanModel = new Kendaraan();
$results = $kendaraanModel->search($query);

echo json_encode($results);
?>
