<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Session.php';

class PembayaranController {
    private $model;
    private $orderModel;

    public function __construct() {
        global $conn;
        $this->model      = new Pembayaran($conn);
        $this->orderModel = new Order($conn);
    }

    // Kasir: ambil semua pembayaran menunggu verifikasi
    public function getPending() {
        $data = $this->model->findByStatus('menunggu');
        return Response::success($data);
    }

    // Kasir: verifikasi / tolak pembayaran
    public function updateStatus() {
        $id     = $_GET['id'] ?? null;
        $body   = json_decode(file_get_contents("php://input"), true);
        $status = $body['status'] ?? null;

        if (!$id || !$status) return Response::error("ID dan status wajib diisi.", 400);
        if (!in_array($status, ['verified', 'ditolak'])) return Response::error("Status tidak valid.", 400);

        $kasirId  = Session::getUserId();
        $result   = $this->model->updateStatus($id, $status, $kasirId);

        if ($result) {
            // Update status order juga
            $pembayaran = $this->model->findById($id);
            if ($pembayaran) {
                $statusOrder = $status === 'verified' ? 'diproses' : 'dibatalkan';
                $this->orderModel->updateStatus($pembayaran['order_id'], $statusOrder);
            }
            return Response::success(null, "Status pembayaran diupdate.");
        }
        return Response::error("Gagal mengupdate status.", 500);
    }
}
?>
