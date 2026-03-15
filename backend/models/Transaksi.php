<?php
class Transaksi {
    private $conn;
    private $table = 'transaksi';

    public function __construct($conn) { $this->conn = $conn; }

    public function findAll() {
        return $this->conn->query("SELECT * FROM v_transaksi")->fetchAll();
    }

    public function create($produkId, $jumlah, $kasirId) {
        // Ambil harga produk untuk hitung total
        $stmt = $this->conn->prepare("SELECT harga FROM produk WHERE id = :id");
        $stmt->execute([':id' => $produkId]);
        $produk = $stmt->fetch();
        $total  = ($produk['harga'] ?? 0) * $jumlah;

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (produk_id, jumlah, kasir_id, total) VALUES (:pid, :jumlah, :kasir, :total)"
        );
        return $stmt->execute([':pid' => $produkId, ':jumlah' => $jumlah, ':kasir' => $kasirId, ':total' => $total]);
    }
}
?>
