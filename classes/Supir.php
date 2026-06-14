<?php
require_once __DIR__ . '/Database.php';

class Supir {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM supir ORDER BY nama ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM supir WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO supir (nama, no_ktp, no_hp, alamat) VALUES (:nama, :no_ktp, :no_hp, :alamat)");
        return $stmt->execute([
            'nama' => $data['nama'],
            'no_ktp' => $data['no_ktp'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat'] ?? null
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE supir SET nama = :nama, no_ktp = :no_ktp, no_hp = :no_hp, alamat = :alamat WHERE id = :id");
        return $stmt->execute([
            'nama' => $data['nama'],
            'no_ktp' => $data['no_ktp'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat'] ?? null,
            'id' => $id
        ]);
    }

    public function delete(int $id): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM supir WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            // Check if foreign key constraint fails (i.e. driver is referenced in timbangan)
            if ($e->getCode() == '23000') {
                throw new Exception("Supir tidak dapat dihapus karena sudah memiliki riwayat timbangan.");
            }
            throw $e;
        }
    }

    public function search(string $query): array {
        $stmt = $this->db->prepare("SELECT * FROM supir WHERE nama LIKE :q OR no_ktp LIKE :q OR no_hp LIKE :q LIMIT 10");
        $stmt->execute(['q' => "%$query%"]);
        return $stmt->fetchAll();
    }
}
?>
