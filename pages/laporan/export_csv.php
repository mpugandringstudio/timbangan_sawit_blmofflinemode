<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Timbangan.php';
require_once __DIR__ . '/../../classes/Pengaturan.php';

$timbanganModel = new Timbangan();
$pengaturanModel = new Pengaturan();
$settings = $pengaturanModel->get();
$harga_tbs = (float)$settings['harga_tbs'];

$type = $_GET['type'] ?? '';

// Output headers to download file
header('Content-Type: text/csv; charset=utf-8');
$filename = "laporan_" . $type . "_" . date("Ymd_His") . ".csv";
header('Content-Disposition: attachment; filename=' . $filename);

// Open output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM to make Excel display special characters correctly
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

if ($type === 'harian') {
    $tanggal = $_GET['tanggal'] ?? date("Y-m-d");
    $data = $timbanganModel->getLaporanHarian($tanggal);
    
    // Header
    fputcsv($output, ["LAPORAN HARIAN TIMBANGAN TBS - " . $settings['nama_perusahaan']]);
    fputcsv($output, ["Tanggal: " . date("d-m-Y", strtotime($tanggal))]);
    fputcsv($output, ["Harga TBS: Rp " . number_format($harga_tbs, 2) . "/Kg"]);
    fputcsv($output, []); // Empty line
    
    fputcsv($output, [
        'No. Tiket', 'Waktu Masuk', 'Waktu Keluar', 'No. Polisi', 
        'Supir', 'Supplier', 'Tipe Supplier', 'Bruto (Kg)', 
        'Tara (Kg)', 'Netto (Kg)', 'Total Nilai (Rp)', 'Status', 'Catatan'
    ]);
    
    $total_bruto = 0;
    $total_tara = 0;
    $total_netto = 0;
    
    foreach ($data as $row) {
        $nilai = $row['berat_netto'] !== null ? $row['berat_netto'] * $harga_tbs : 0;
        $total_bruto += (float)$row['berat_bruto'];
        $total_tara += (float)($row['berat_tara'] ?? 0);
        $total_netto += (float)($row['berat_netto'] ?? 0);
        
        fputcsv($output, [
            $row['no_tiket'],
            $row['tanggal_masuk'],
            $row['tanggal_keluar'] ?: '-',
            $row['no_polisi'],
            $row['nama_supir'],
            $row['nama_supplier'],
            strtoupper($row['tipe_supplier']),
            (int)$row['berat_bruto'],
            $row['berat_tara'] !== null ? (int)$row['berat_tara'] : '-',
            $row['berat_netto'] !== null ? (int)$row['berat_netto'] : '-',
            $row['berat_netto'] !== null ? $nilai : '-',
            strtoupper($row['status']),
            $row['catatan'] ?: '-'
        ]);
    }
    
    fputcsv($output, []); // Empty line
    fputcsv($output, [
        'TOTAL REKAPITULASI', '', '', '', '', '', '', 
        $total_bruto, $total_tara, $total_netto, $total_netto * $harga_tbs
    ]);

} elseif ($type === 'periodik') {
    $start = $_GET['start'] ?? date("Y-m-01");
    $end = $_GET['end'] ?? date("Y-m-d");
    $data = $timbanganModel->getLaporanPeriodik($start, $end);
    
    // Header
    fputcsv($output, ["LAPORAN PERIODIK TIMBANGAN TBS - " . $settings['nama_perusahaan']]);
    fputcsv($output, ["Periode: " . date("d/m/Y", strtotime($start)) . " s/d " . date("d/m/Y", strtotime($end))]);
    fputcsv($output, ["Harga TBS: Rp " . number_format($harga_tbs, 2) . "/Kg"]);
    fputcsv($output, []); // Empty line
    
    fputcsv($output, [
        'No. Tiket', 'Waktu Masuk', 'Waktu Keluar', 'No. Polisi', 
        'Supir', 'Supplier', 'Tipe Supplier', 'Bruto (Kg)', 
        'Tara (Kg)', 'Netto (Kg)', 'Total Nilai (Rp)', 'Status', 'Catatan'
    ]);
    
    $total_bruto = 0;
    $total_tara = 0;
    $total_netto = 0;
    
    foreach ($data as $row) {
        $nilai = $row['berat_netto'] !== null ? $row['berat_netto'] * $harga_tbs : 0;
        $total_bruto += (float)$row['berat_bruto'];
        $total_tara += (float)($row['berat_tara'] ?? 0);
        $total_netto += (float)($row['berat_netto'] ?? 0);
        
        fputcsv($output, [
            $row['no_tiket'],
            $row['tanggal_masuk'],
            $row['tanggal_keluar'] ?: '-',
            $row['no_polisi'],
            $row['nama_supir'],
            $row['nama_supplier'],
            strtoupper($row['tipe_supplier']),
            (int)$row['berat_bruto'],
            $row['berat_tara'] !== null ? (int)$row['berat_tara'] : '-',
            $row['berat_netto'] !== null ? (int)$row['berat_netto'] : '-',
            $row['berat_netto'] !== null ? $nilai : '-',
            strtoupper($row['status']),
            $row['catatan'] ?: '-'
        ]);
    }
    
    fputcsv($output, []); // Empty line
    fputcsv($output, [
        'TOTAL REKAPITULASI', '', '', '', '', '', '', 
        $total_bruto, $total_tara, $total_netto, $total_netto * $harga_tbs
    ]);

} elseif ($type === 'supplier') {
    $start = $_GET['start'] ?? date("Y-m-01");
    $end = $_GET['end'] ?? date("Y-m-d");
    $data = $timbanganModel->getLaporanPerSupplier($start, $end);
    
    // Header
    fputcsv($output, ["LAPORAN REKAPITULASI TONASE PER SUPPLIER - " . $settings['nama_perusahaan']]);
    fputcsv($output, ["Periode: " . date("d/m/Y", strtotime($start)) . " s/d " . date("d/m/Y", strtotime($end))]);
    fputcsv($output, ["Harga TBS: Rp " . number_format($harga_tbs, 2) . "/Kg"]);
    fputcsv($output, []); // Empty line
    
    fputcsv($output, [
        'No', 'Nama Supplier / Petani', 'Tipe Kemitraan', 
        'Jumlah Rit (Tiket)', 'Total Bruto (Kg)', 'Total Tara (Kg)', 
        'Total Netto (Kg)', 'Total Estimasi Bayar (Rp)'
    ]);
    
    $no = 1;
    $grand_total_transaksi = 0;
    $grand_total_bruto = 0;
    $grand_total_tara = 0;
    $grand_total_netto = 0;
    
    foreach ($data as $row) {
        $nilai = (float)$row['total_netto'] * $harga_tbs;
        
        $grand_total_transaksi += (int)$row['total_transaksi'];
        $grand_total_bruto += (float)$row['total_bruto'];
        $grand_total_tara += (float)$row['total_tara'];
        $grand_total_netto += (float)$row['total_netto'];
        
        fputcsv($output, [
            $no++,
            $row['nama_supplier'],
            strtoupper($row['tipe_supplier']),
            (int)$row['total_transaksi'],
            (int)$row['total_bruto'],
            (int)$row['total_tara'],
            (int)$row['total_netto'],
            $nilai
        ]);
    }
    
    fputcsv($output, []); // Empty line
    fputcsv($output, [
        'TOTAL REKAPITULASI', '', '', 
        $grand_total_transaksi, $grand_total_bruto, $grand_total_tara, $grand_total_netto, 
        $grand_total_netto * $harga_tbs
    ]);

} elseif ($type === 'kendaraan') {
    $start = $_GET['start'] ?? date("Y-m-01");
    $end = $_GET['end'] ?? date("Y-m-d");
    $data = $timbanganModel->getLaporanPerKendaraan($start, $end);
    
    // Header
    fputcsv($output, ["LAPORAN REKAPITULASI TONASE PER KENDARAAN - " . $settings['nama_perusahaan']]);
    fputcsv($output, ["Periode: " . date("d/m/Y", strtotime($start)) . " s/d " . date("d/m/Y", strtotime($end))]);
    fputcsv($output, ["Harga TBS: Rp " . number_format($harga_tbs, 2) . "/Kg"]);
    fputcsv($output, []); // Empty line
    
    fputcsv($output, [
        'No', 'Nomor Polisi', 'Jenis Kendaraan', 
        'Jumlah Rit (Tiket)', 'Total Bruto (Kg)', 'Total Tara (Kg)', 
        'Total Netto (Kg)', 'Total Estimasi Nilai (Rp)'
    ]);
    
    $no = 1;
    $grand_total_transaksi = 0;
    $grand_total_bruto = 0;
    $grand_total_tara = 0;
    $grand_total_netto = 0;
    
    foreach ($data as $row) {
        $nilai = (float)$row['total_netto'] * $harga_tbs;
        
        $grand_total_transaksi += (int)$row['total_transaksi'];
        $grand_total_bruto += (float)$row['total_bruto'];
        $grand_total_tara += (float)$row['total_tara'];
        $grand_total_netto += (float)$row['total_netto'];
        
        fputcsv($output, [
            $no++,
            $row['no_polisi'],
            $row['jenis_kendaraan'],
            (int)$row['total_transaksi'],
            (int)$row['total_bruto'],
            (int)$row['total_tara'],
            (int)$row['total_netto'],
            $nilai
        ]);
    }
    
    fputcsv($output, []); // Empty line
    fputcsv($output, [
        'TOTAL REKAPITULASI', '', '', 
        $grand_total_transaksi, $grand_total_bruto, $grand_total_tara, $grand_total_netto, 
        $grand_total_netto * $harga_tbs
    ]);
}

fclose($output);
exit;
?>
