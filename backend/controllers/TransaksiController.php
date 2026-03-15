<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Session.php';

class TransaksiController {
    private $model;
    public function __construct() { global $conn; $this->model = new Transaksi($conn); }

    public function getAll()  { return Response::success($this->model->findAll()); }

    public function create() {
        $body      = json_decode(file_get_contents("php://input"), true);
        $produkId  = $body['produk_id'] ?? null;
        $jumlah    = $body['jumlah']    ?? 0;
        $kasirId   = Session::getUserId();

        if (!$produkId || $jumlah <= 0) return Response::error("Produk dan jumlah wajib diisi.", 400);

        $result = $this->model->create($produkId, $jumlah, $kasirId);
        if ($result) return Response::success(null, "Transaksi disimpan.", 201);
        return Response::error("Gagal menyimpan transaksi.");
    }
}
?>
