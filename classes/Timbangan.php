<?php
require_once __DIR__ . '/Database.php';

class Timbangan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $sql = "SELECT t.*, s.nama AS nama_supir, k.no_polisi, k.jenis AS jenis_kendaraan, sup.nama AS nama_supplier 
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                ORDER BY t.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $sql = "SELECT t.*, s.nama AS nama_supir, s.no_ktp AS ktp_supir, s.no_hp AS hp_supir,
                       k.no_polisi, k.jenis AS jenis_kendaraan, k.kapasitas AS kapasitas_kendaraan,
                       sup.nama AS nama_supplier, sup.tipe AS tipe_supplier, sup.alamat AS alamat_supplier
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE t.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function getByNoTiket(string $no_tiket): ?array {
        $sql = "SELECT t.*, s.nama AS nama_supir, s.no_ktp AS ktp_supir, s.no_hp AS hp_supir,
                       k.no_polisi, k.jenis AS jenis_kendaraan, k.kapasitas AS kapasitas_kendaraan,
                       sup.nama AS nama_supplier, sup.tipe AS tipe_supplier, sup.alamat AS alamat_supplier
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE t.no_tiket = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$no_tiket]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function getPending(): array {
        $sql = "SELECT t.*, s.nama AS nama_supir, k.no_polisi, k.jenis AS jenis_kendaraan, sup.nama AS nama_supplier 
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE t.status = 'pending'
                ORDER BY t.tanggal_masuk DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function generateTicketNumber(): string {
        $prefix = "T-" . date("Ymd");
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM timbangan WHERE no_tiket LIKE ?");
        $stmt->execute([$prefix . "%"]);
        $count = $stmt->fetch()['total'] + 1;
        return $prefix . str_pad($count, 4, "0", STR_PAD_LEFT);
    }

    public function timbangMasuk(array $data): bool {
        $no_tiket = $this->generateTicketNumber();
        $sql = "INSERT INTO timbangan (no_tiket, tanggal_masuk, supir_id, kendaraan_id, supplier_id, berat_bruto, catatan, status) 
                VALUES (:no_tiket, NOW(), :supir_id, :kendaraan_id, :supplier_id, :berat_bruto, :catatan, 'pending')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'no_tiket' => $no_tiket,
            'supir_id' => $data['supir_id'],
            'kendaraan_id' => $data['kendaraan_id'],
            'supplier_id' => $data['supplier_id'],
            'berat_bruto' => $data['berat_bruto'],
            'catatan' => $data['catatan'] ?? null
        ]);
    }

    public function timbangKeluar(int $id, float $berat_tara): bool {
        // Fetch bruto
        $stmt = $this->db->prepare("SELECT berat_bruto FROM timbangan WHERE id = ?");
        $stmt->execute([$id]);
        $timbangan = $stmt->fetch();
        if (!$timbangan) {
            return false;
        }

        $bruto = (float) $timbangan['berat_bruto'];
        $netto = $bruto - $berat_tara;

        $sql = "UPDATE timbangan 
                SET tanggal_keluar = NOW(), berat_tara = :berat_tara, berat_netto = :berat_netto, status = 'completed'
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'berat_tara' => $berat_tara,
            'berat_netto' => $netto,
            'id' => $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM timbangan WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getDashboardStats(): array {
        // Today's Date
        $today = date("Y-m-d");

        // 1. Total vehicles today
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM timbangan WHERE DATE(tanggal_masuk) = ?");
        $stmt->execute([$today]);
        $kendaraan_hari_ini = $stmt->fetch()['total'];

        // 2. Pending vehicles today
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM timbangan WHERE status = 'pending'");
        $stmt->execute();
        $pending_count = $stmt->fetch()['total'];

        // 3. Completed today
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM timbangan WHERE DATE(tanggal_keluar) = ? AND status = 'completed'");
        $stmt->execute([$today]);
        $selesai_hari_ini = $stmt->fetch()['total'];

        // 4. Total tonnage (netto) today
        $stmt = $this->db->prepare("SELECT SUM(berat_netto) AS total FROM timbangan WHERE DATE(tanggal_keluar) = ? AND status = 'completed'");
        $stmt->execute([$today]);
        $tonase_hari_ini = $stmt->fetch()['total'] ?? 0;

        // 5. Weekly trend data (past 7 days)
        $chart_labels = [];
        $chart_data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date("Y-m-d", strtotime("-$i days"));
            $label = date("d M", strtotime($date));
            $chart_labels[] = $label;

            $stmt = $this->db->prepare("SELECT SUM(berat_netto) AS total FROM timbangan WHERE DATE(tanggal_keluar) = ? AND status = 'completed'");
            $stmt->execute([$date]);
            $chart_data[] = (float)($stmt->fetch()['total'] ?? 0);
        }

        return [
            'kendaraan_hari_ini' => $kendaraan_hari_ini,
            'pending_count' => $pending_count,
            'selesai_hari_ini' => $selesai_hari_ini,
            'tonase_hari_ini' => $tonase_hari_ini,
            'chart_labels' => $chart_labels,
            'chart_data' => $chart_data
        ];
    }

    public function getLaporanHarian(string $tanggal): array {
        $sql = "SELECT t.*, s.nama AS nama_supir, k.no_polisi, k.jenis AS jenis_kendaraan, sup.nama AS nama_supplier, sup.tipe AS tipe_supplier 
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE DATE(t.tanggal_masuk) = ?
                ORDER BY t.tanggal_masuk ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tanggal]);
        return $stmt->fetchAll();
    }

    public function getLaporanPeriodik(string $start, string $end): array {
        $sql = "SELECT t.*, s.nama AS nama_supir, k.no_polisi, k.jenis AS jenis_kendaraan, sup.nama AS nama_supplier, sup.tipe AS tipe_supplier 
                FROM timbangan t
                JOIN supir s ON t.supir_id = s.id
                JOIN kendaraan k ON t.kendaraan_id = k.id
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE DATE(t.tanggal_masuk) BETWEEN ? AND ?
                ORDER BY t.tanggal_masuk ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$start, $end]);
        return $stmt->fetchAll();
    }

    public function getLaporanPerSupplier(string $start, string $end): array {
        $sql = "SELECT sup.nama AS nama_supplier, sup.tipe AS tipe_supplier, 
                       COUNT(t.id) AS total_transaksi, 
                       SUM(t.berat_bruto) AS total_bruto, 
                       SUM(t.berat_tara) AS total_tara, 
                       SUM(t.berat_netto) AS total_netto
                FROM timbangan t
                JOIN supplier sup ON t.supplier_id = sup.id
                WHERE DATE(t.tanggal_masuk) BETWEEN ? AND ? AND t.status = 'completed'
                GROUP BY t.supplier_id
                ORDER BY total_netto DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$start, $end]);
        return $stmt->fetchAll();
    }

    public function getLaporanPerKendaraan(string $start, string $end): array {
        $sql = "SELECT k.no_polisi, k.jenis AS jenis_kendaraan, 
                       COUNT(t.id) AS total_transaksi, 
                       SUM(t.berat_bruto) AS total_bruto, 
                       SUM(t.berat_tara) AS total_tara, 
                       SUM(t.berat_netto) AS total_netto
                FROM timbangan t
                JOIN kendaraan k ON t.kendaraan_id = k.id
                WHERE DATE(t.tanggal_masuk) BETWEEN ? AND ? AND t.status = 'completed'
                GROUP BY t.kendaraan_id
                ORDER BY total_netto DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$start, $end]);
        return $stmt->fetchAll();
    }
}
?>
