<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Produk.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Upload.php';

class ProdukController {
    private $model;

    public function __construct() {
        global $conn;
        $this->model = new Produk($conn);
    }
    public function getAll() {
        $data = $this->model->findAll();
        return Response::success($data);
    }

    // ============================================================
    //  CREATE (POST) — pakai FormData karena ada upload gambar
    // ============================================================
    public function create() {
        $nama      = trim($_POST['nama']      ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $harga     = $_POST['harga'] ?? 0;
        $stok      = $_POST['stok']  ?? 0;

        // Validasi
        if (empty($nama))   return Response::error("Nama produk wajib diisi.", 400);
        if ($harga <= 0)    return Response::error("Harga harus lebih dari 0.", 400);
        if ($stok < 0)      return Response::error("Stok tidak boleh negatif.", 400);

        // Upload gambar jika ada
        $namaGambar = null;
        if (!empty($_FILES['gambar']['name'])) {
            $namaGambar = Upload::image($_FILES['gambar'], 'images');
            if (!$namaGambar) return Response::error("Gagal upload gambar. Pastikan format JPG/PNG dan ukuran < 2MB.", 400);
        }

        $result = $this->model->create($nama, $harga, $stok, $deskripsi, $namaGambar);
        if ($result) return Response::success(null, "Produk berhasil ditambahkan.", 201);
        return Response::error("Gagal menambahkan produk.", 500);
    }

    // ============================================================
    //  UPDATE (POST + _method=PUT) — pakai FormData
    // ============================================================
    public function update() {
        $id        = $_GET['id']           ?? null;
        $nama      = trim($_POST['nama']      ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $harga     = $_POST['harga'] ?? 0;
        $stok      = $_POST['stok']  ?? 0;

        if (!$id)         return Response::error("ID produk tidak ditemukan.", 400);
        if (empty($nama)) return Response::error("Nama produk wajib diisi.", 400);
        if ($harga <= 0)  return Response::error("Harga harus lebih dari 0.", 400);

        $data = [
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
            'harga'     => $harga,
            'stok'      => $stok,
        ];

        // Upload gambar baru jika ada
        if (!empty($_FILES['gambar']['name'])) {
            $namaGambar = Upload::image($_FILES['gambar'], 'images');
            if (!$namaGambar) return Response::error("Gagal upload gambar.", 400);
            $data['gambar'] = $namaGambar;
        }

        $result = $this->model->update($id, $data);
        if ($result) return Response::success(null, "Produk berhasil diupdate.");
        return Response::error("Gagal mengupdate produk.", 500);
    }

    // ============================================================
    //  DELETE
    // ============================================================
    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) return Response::error("ID produk tidak ditemukan.", 400);

        $result = $this->model->delete($id);
        if ($result) return Response::success(null, "Produk berhasil dihapus.");
        return Response::error("Gagal menghapus produk.", 500);
    }
}
?>