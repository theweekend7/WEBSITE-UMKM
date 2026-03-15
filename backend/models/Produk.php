<?php
class Produk {
    private $conn;
    private $table = 'produk';

    public function __construct($conn) { $this->conn = $conn; }

    public function findAll() {
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY created_at DESC")->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($nama, $harga, $stok = 0, $deskripsi = '') {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nama, harga, stok, deskripsi) VALUES (:nama, :harga, :stok, :deskripsi)"
        );
        return $stmt->execute([':nama' => $nama, ':harga' => $harga, ':stok' => $stok, ':deskripsi' => $deskripsi]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        foreach (['nama', 'harga', 'stok', 'deskripsi', 'gambar'] as $col) {
            if (isset($data[$col])) { $fields[] = "$col = :$col"; $params[":$col"] = $data[$col]; }
        }
        if (empty($fields)) return false;
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET " . implode(", ", $fields) . " WHERE id = :id");
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>
