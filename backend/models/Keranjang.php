<?php
class Keranjang {
    private $conn;
    private $table = 'keranjang';

    public function __construct($conn) { $this->conn = $conn; }

    public function findByCustomer($customerId) {
        $stmt = $this->conn->prepare("
            SELECT k.id, k.produk_id, p.nama, p.harga, p.gambar, k.jumlah
            FROM {$this->table} k
            JOIN produk p ON k.produk_id = p.id
            WHERE k.customer_id = :cid
        ");
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function addOrUpdate($customerId, $produkId, $jumlah) {
        // Jika sudah ada, tambah jumlahnya
        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} (customer_id, produk_id, jumlah)
            VALUES (:cid, :pid, :jumlah)
            ON DUPLICATE KEY UPDATE jumlah = jumlah + :jumlah
        ");
        return $stmt->execute([':cid' => $customerId, ':pid' => $produkId, ':jumlah' => $jumlah]);
    }

    public function updateJumlah($id, $jumlah) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET jumlah = :jumlah WHERE id = :id");
        return $stmt->execute([':jumlah' => $jumlah, ':id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function clearByCustomer($customerId) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE customer_id = :cid");
        return $stmt->execute([':cid' => $customerId]);
    }
}
?>
