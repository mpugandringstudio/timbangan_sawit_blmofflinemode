<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Supir.php';

$query = $_GET['q'] ?? '';
$supirModel = new Supir();
$results = $supirModel->search($query);

echo json_encode($results);
?>
