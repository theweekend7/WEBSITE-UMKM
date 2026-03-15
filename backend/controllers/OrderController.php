<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Keranjang.php';
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Upload.php';

class OrderController {
    private $orderModel;
    private $keranjangModel;
    private $pembayaranModel;

    public function __construct() {
        global $conn;
        $this->orderModel      = new Order($conn);
        $this->keranjangModel  = new Keranjang($conn);
        $this->pembayaranModel = new Pembayaran($conn);
    }

    // Customer: checkout dari keranjang
    public function checkout() {
        $customerId = Session::getUserId();

        // Ambil isi keranjang
        $keranjang = $this->keranjangModel->findByCustomer($customerId);
        if (empty($keranjang)) return Response::error("Keranjang kosong.", 400);

        // Hitung total
        $totalHarga = 0;
        foreach ($keranjang as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        // Buat kode order unik
        $kodeOrder = 'BJ-' . strtoupper(uniqid());

        // Simpan order
        $orderId = $this->orderModel->create($customerId, $kodeOrder, $totalHarga, $_POST['catatan'] ?? '');
        if (!$orderId) return Response::error("Gagal membuat order.", 500);

        // Simpan order items
        foreach ($keranjang as $item) {
            $this->orderModel->addItem($orderId, $item['produk_id'], $item['jumlah'], $item['harga']);
        }

        // Upload bukti transfer
        $namaFile = null;
        if (!empty($_FILES['bukti_transfer'])) {
            $namaFile = Upload::image($_FILES['bukti_transfer'], 'bukti-transfer');
            if (!$namaFile) return Response::error("Gagal upload bukti transfer.", 400);
        }

        // Simpan pembayaran
        $this->pembayaranModel->create(
            $orderId,
            $_POST['metode']        ?? 'transfer_bank',
            $_POST['nama_pengirim'] ?? '',
            $totalHarga,
            $namaFile
        );

        // Kosongkan keranjang
        $this->keranjangModel->clearByCustomer($customerId);

        return Response::success(['kode_order' => $kodeOrder], "Order berhasil dibuat. Menunggu verifikasi kasir.", 201);
    }

    // Customer: riwayat order
    public function getRiwayat() {
        $customerId = Session::getUserId();
        $data = $this->orderModel->findByCustomer($customerId);
        return Response::success($data);
    }

    // Admin: semua order
    public function getAll() {
        $data = $this->orderModel->findAll();
        return Response::success($data);
    }

    // Detail item per order
    public function getItems() {
        $orderId = $_GET['order_id'] ?? null;
        if (!$orderId) return Response::error("order_id tidak ditemukan.", 400);
        $data = $this->orderModel->getItems($orderId);
        return Response::success($data);
    }
}
?>
