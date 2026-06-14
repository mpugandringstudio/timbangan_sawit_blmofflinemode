<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Timbangan.php';
require_once __DIR__ . '/../../classes/Pengaturan.php';

$timbanganModel = new Timbangan();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$timbangan = $timbanganModel->getById($id);

if (!$timbangan || $timbangan['status'] !== 'completed') {
    die("Tiket timbangan tidak ditemukan atau belum selesai diproses.");
}

$pengaturanModel = new Pengaturan();
$settings = $pengaturanModel->get();
$harga_tbs = (float)$settings['harga_tbs'];
$total_bayar = (float)$timbangan['berat_netto'] * $harga_tbs;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - <?= $timbangan['no_tiket'] ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10pt;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
        }
        
        .receipt-container {
            max-width: 80mm;
            margin: 0 auto;
            border: 1px dashed #ccc;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        
        .company-name {
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
        }
        
        .company-info {
            font-size: 8pt;
        }
        
        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            text-decoration: underline;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        
        .label {
            width: 35%;
        }
        
        .separator {
            width: 5%;
        }
        
        .value {
            width: 60%;
            font-weight: bold;
        }
        
        .weight-section {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 8px 0;
            margin: 12px 0;
        }
        
        .weight-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        
        .weight-row.total {
            font-weight: bold;
            font-size: 11pt;
            margin-top: 6px;
            border-top: 1px dotted #000;
            padding-top: 6px;
        }
        
        .signature-section {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            text-align: center;
            font-size: 9pt;
        }
        
        .signature-box {
            width: 45%;
        }
        
        .signature-space {
            height: 45px;
        }
        
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 8pt;
            border-top: 1px dashed #000;
            padding-top: 8px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .receipt-container {
                border: none;
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header">
        <div class="company-name"><?= htmlspecialchars($settings['nama_perusahaan']) ?></div>
        <div class="company-info"><?= htmlspecialchars($settings['alamat']) ?></div>
        <div class="company-info">Telp: <?= htmlspecialchars($settings['telepon']) ?></div>
    </div>
    
    <div class="title">TIKET TIMBANGAN TBS</div>
    
    <table class="info-table">
        <tr>
            <td class="label">No. Tiket</td>
            <td class="separator">:</td>
            <td class="value"><?= $timbangan['no_tiket'] ?></td>
        </tr>
        <tr>
            <td class="label">No. Polisi</td>
            <td class="separator">:</td>
            <td class="value"><?= htmlspecialchars($timbangan['no_polisi']) ?> (<?= htmlspecialchars($timbangan['jenis_kendaraan']) ?>)</td>
        </tr>
        <tr>
            <td class="label">Supir</td>
            <td class="separator">:</td>
            <td class="value"><?= htmlspecialchars($timbangan['nama_supir']) ?></td>
        </tr>
        <tr>
            <td class="label">Supplier</td>
            <td class="separator">:</td>
            <td class="value"><?= htmlspecialchars($timbangan['nama_supplier']) ?></td>
        </tr>
        <tr>
            <td class="label">Masuk</td>
            <td class="separator">:</td>
            <td class="value" style="font-size: 8.5pt; font-weight: normal;"><?= date("d/m/Y H:i", strtotime($timbangan['tanggal_masuk'])) ?></td>
        </tr>
        <tr>
            <td class="label">Keluar</td>
            <td class="separator">:</td>
            <td class="value" style="font-size: 8.5pt; font-weight: normal;"><?= date("d/m/Y H:i", strtotime($timbangan['tanggal_keluar'])) ?></td>
        </tr>
    </table>
    
    <div class="weight-section">
        <div class="weight-row">
            <span>BRUTO (KOTOR)</span>
            <span>: <?= number_format($timbangan['berat_bruto']) ?> Kg</span>
        </div>
        <div class="weight-row">
            <span>TARA (KOSONG)</span>
            <span>: <?= number_format($timbangan['berat_tara']) ?> Kg</span>
        </div>
        <div class="weight-row total">
            <span>NETTO (BERSIH)</span>
            <span>: <?= number_format($timbangan['berat_netto']) ?> Kg</span>
        </div>
    </div>
    
    <table class="info-table">
        <tr>
            <td class="label">Harga TBS</td>
            <td class="separator">:</td>
            <td class="value" style="font-weight: normal;">Rp <?= number_format($harga_tbs, 0) ?> / Kg</td>
        </tr>
        <tr>
            <td class="label">Total Bayar</td>
            <td class="separator">:</td>
            <td class="value">Rp <?= number_format($total_bayar, 0) ?></td>
        </tr>
    </table>
    
    <?php if ($timbangan['catatan']): ?>
        <div style="font-size: 8pt; margin-top: 8px;">
            <strong>Catatan:</strong> <?= htmlspecialchars($timbangan['catatan']) ?>
        </div>
    <?php endif; ?>
    
    <div class="signature-section">
        <div class="signature-box">
            <div>Supir,</div>
            <div class="signature-space"></div>
            <div style="border-top: 1px dotted #000; font-weight: bold;"><?= htmlspecialchars($timbangan['nama_supir']) ?></div>
        </div>
        <div class="signature-box">
            <div>Operator,</div>
            <div class="signature-space"></div>
            <div style="border-top: 1px dotted #000; font-weight: bold;">( Timbangan )</div>
        </div>
    </div>
    
    <div class="footer">
        Terima Kasih Atas Kerja Samanya.<br>
        Harap simpan tiket ini sebagai bukti transaksi sah.
    </div>
</div>

<script>
    // Automatically trigger browser print dialog on page load
    window.onload = function() {
        window.print();
    }
</script>

</body>
</html>
