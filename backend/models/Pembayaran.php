<?php
class Pembayaran {
    private $conn;
    private $table = 'pembayaran';

    public function __construct($conn) { $this->conn = $conn; }

    public function create($orderId, $metode, $namaPengirim, $jumlahBayar, $buktiFile = null) {
        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} (order_id, metode, nama_pengirim, jumlah_bayar, bukti_transfer)
            VALUES (:oid, :metode, :nama, :jumlah, :bukti)
        ");
        return $stmt->execute([
            ':oid'    => $orderId,
            ':metode' => $metode,
            ':nama'   => $namaPengirim,
            ':jumlah' => $jumlahBayar,
            ':bukti'  => $buktiFile,
        ]);
    }

    public function findByStatus($status) {
        $stmt = $this->conn->prepare("
            SELECT p.*, o.kode_order, o.total_harga, u.username AS customer
            FROM {$this->table} p
            JOIN orders o ON p.order_id = o.id
            JOIN users  u ON o.customer_id = u.id
            WHERE p.status = :status
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([':status' => $status]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateStatus($id, $status, $kasirId) {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table}
            SET status = :status, verified_by = :kasir, verified_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([':status' => $status, ':kasir' => $kasirId, ':id' => $id]);
    }
}
?>
