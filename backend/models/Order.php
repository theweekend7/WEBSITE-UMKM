<?php
class Order {
    private $conn;

    public function __construct($conn) { $this->conn = $conn; }

    public function create($customerId, $kodeOrder, $totalHarga, $catatan = '') {
        $stmt = $this->conn->prepare("
            INSERT INTO orders (customer_id, kode_order, total_harga, catatan)
            VALUES (:cid, :kode, :total, :catatan)
        ");
        $stmt->execute([':cid' => $customerId, ':kode' => $kodeOrder, ':total' => $totalHarga, ':catatan' => $catatan]);
        return $this->conn->lastInsertId();
    }

    public function addItem($orderId, $produkId, $jumlah, $harga) {
        $stmt = $this->conn->prepare("
            INSERT INTO order_items (order_id, produk_id, jumlah, harga, subtotal)
            VALUES (:oid, :pid, :jumlah, :harga, :subtotal)
        ");
        return $stmt->execute([
            ':oid'      => $orderId,
            ':pid'      => $produkId,
            ':jumlah'   => $jumlah,
            ':harga'    => $harga,
            ':subtotal' => $harga * $jumlah,
        ]);
    }

    public function findByCustomer($customerId) {
        $stmt = $this->conn->prepare("SELECT * FROM v_orders WHERE email = (SELECT email FROM users WHERE id = :cid)");
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function findAll() {
        return $this->conn->query("SELECT * FROM v_orders")->fetchAll();
    }

    public function getItems($orderId) {
        $stmt = $this->conn->prepare("SELECT * FROM v_order_items WHERE order_id = :oid");
        $stmt->execute([':oid' => $orderId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($orderId, $status) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $orderId]);
    }
}
?>
