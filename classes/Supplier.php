<?php
require_once __DIR__ . '/Database.php';

class Supplier {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM supplier ORDER BY nama ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM supplier WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO supplier (nama, alamat, no_hp, tipe) VALUES (:nama, :alamat, :no_hp, :tipe)");
        return $stmt->execute([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'] ?? null,
            'no_hp' => $data['no_hp'],
            'tipe' => $data['tipe'] ?? 'swadaya'
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE supplier SET nama = :nama, alamat = :alamat, no_hp = :no_hp, tipe = :tipe WHERE id = :id");
        return $stmt->execute([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'] ?? null,
            'no_hp' => $data['no_hp'],
            'tipe' => $data['tipe'] ?? 'swadaya',
            'id' => $id
        ]);
    }

    public function delete(int $id): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM supplier WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Supplier tidak dapat dihapus karena sudah memiliki riwayat timbangan.");
            }
            throw $e;
        }
    }

    public function search(string $query): array {
        $stmt = $this->db->prepare("SELECT * FROM supplier WHERE nama LIKE :q OR tipe LIKE :q LIMIT 10");
        $stmt->execute(['q' => "%$query%"]);
        return $stmt->fetchAll();
    }
}
?>
