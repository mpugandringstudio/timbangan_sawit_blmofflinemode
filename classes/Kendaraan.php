<?php
require_once __DIR__ . '/Database.php';

class Kendaraan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM kendaraan ORDER BY no_polisi ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM kendaraan WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function getByNoPolisi(string $no_polisi): ?array {
        $stmt = $this->db->prepare("SELECT * FROM kendaraan WHERE no_polisi = ?");
        $stmt->execute([$no_polisi]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO kendaraan (no_polisi, jenis, kapasitas) VALUES (:no_polisi, :jenis, :kapasitas)");
        return $stmt->execute([
            'no_polisi' => strtoupper(trim($data['no_polisi'])),
            'jenis' => $data['jenis'],
            'kapasitas' => $data['kapasitas'] ?? 0.00
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE kendaraan SET no_polisi = :no_polisi, jenis = :jenis, kapasitas = :kapasitas WHERE id = :id");
        return $stmt->execute([
            'no_polisi' => strtoupper(trim($data['no_polisi'])),
            'jenis' => $data['jenis'],
            'kapasitas' => $data['kapasitas'] ?? 0.00,
            'id' => $id
        ]);
    }

    public function delete(int $id): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM kendaraan WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Kendaraan tidak dapat dihapus karena sudah memiliki riwayat timbangan.");
            }
            throw $e;
        }
    }

    public function search(string $query): array {
        $stmt = $this->db->prepare("SELECT * FROM kendaraan WHERE no_polisi LIKE :q OR jenis LIKE :q LIMIT 10");
        $stmt->execute(['q' => "%$query%"]);
        return $stmt->fetchAll();
    }
}
?>
