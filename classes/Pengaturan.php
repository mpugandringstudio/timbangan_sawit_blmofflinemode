<?php
require_once __DIR__ . '/Database.php';

class Pengaturan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function get(): array {
        $stmt = $this->db->query("SELECT * FROM pengaturan WHERE id = 1");
        $result = $stmt->fetch();
        if (!$result) {
            // Seed default if empty
            $this->db->query("INSERT INTO pengaturan (id, nama_perusahaan, alamat, telepon, harga_tbs) VALUES (1, 'PT. Sawit Jaya Mandiri', 'Jl. Trans Sumatera KM. 45, Riau', '0812-3456-7890', 2450.00)");
            return [
                'id' => 1,
                'nama_perusahaan' => 'PT. Sawit Jaya Mandiri',
                'alamat' => 'Jl. Trans Sumatera KM. 45, Riau',
                'telepon' => '0812-3456-7890',
                'harga_tbs' => 2450.00
            ];
        }
        return $result;
    }

    public function update(array $data): bool {
        $stmt = $this->db->prepare("UPDATE pengaturan SET nama_perusahaan = :nama_perusahaan, alamat = :alamat, telepon = :telepon, harga_tbs = :harga_tbs WHERE id = 1");
        return $stmt->execute([
            'nama_perusahaan' => $data['nama_perusahaan'],
            'alamat' => $data['alamat'] ?? null,
            'telepon' => $data['telepon'] ?? null,
            'harga_tbs' => $data['harga_tbs'] ?? 0.00
        ]);
    }
}
?>
