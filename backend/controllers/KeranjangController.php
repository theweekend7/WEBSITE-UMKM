<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Keranjang.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Session.php';

class KeranjangController {
    private $model;

    public function __construct() {
        global $conn;
        $this->model = new Keranjang($conn);
    }

    public function getAll() {
        $customerId = Session::getUserId();
        $data = $this->model->findByCustomer($customerId);
        return Response::success($data);
    }

    public function add() {
        $body      = json_decode(file_get_contents("php://input"), true);
        $produkId  = $body['produk_id'] ?? null;
        $jumlah    = $body['jumlah']    ?? 1;
        $customerId = Session::getUserId();

        if (!$produkId) return Response::error("Produk tidak ditemukan.", 400);

        $result = $this->model->addOrUpdate($customerId, $produkId, $jumlah);
        if ($result) return Response::success(null, "Produk ditambahkan ke keranjang.", 201);
        return Response::error("Gagal menambahkan ke keranjang.");
    }

    public function update() {
        $id     = $_GET['id'] ?? null;
        $body   = json_decode(file_get_contents("php://input"), true);
        $jumlah = $body['jumlah'] ?? 1;
        if (!$id) return Response::error("ID tidak ditemukan.", 400);

        $result = $this->model->updateJumlah($id, $jumlah);
        if ($result) return Response::success(null, "Jumlah diupdate.");
        return Response::error("Gagal mengupdate keranjang.");
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) return Response::error("ID tidak ditemukan.", 400);

        $result = $this->model->delete($id);
        if ($result) return Response::success(null, "Item dihapus dari keranjang.");
        return Response::error("Gagal menghapus item.");
    }

    public function clearByCustomer($customerId) {
        return $this->model->clearByCustomer($customerId);
    }
}
?>
