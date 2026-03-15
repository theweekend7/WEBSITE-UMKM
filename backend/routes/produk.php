<?php
// backend/routes/produk.php

require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../middlewares/RoleMiddleware.php';
require_once __DIR__ . '/../controllers/ProdukController.php';

AuthMiddleware::check();

$c      = new ProdukController();
$method = $_SERVER['REQUEST_METHOD'];

// FormData dari JS mengirim POST + _method=PUT untuk edit
// karena multipart/form-data tidak support PUT native di browser
$methodOverride = $_POST['_method'] ?? '';

if ($method === 'GET') {
    // Semua role bisa lihat produk
    $c->getAll();
} elseif ($method === 'POST' && $methodOverride === 'PUT') {
    // Edit produk — hanya admin
    RoleMiddleware::checkRole(['admin']);
    $c->update();
} elseif ($method === 'POST') {
    // Tambah produk — hanya admin
    RoleMiddleware::checkRole(['admin']);
    $c->create();
} elseif ($method === 'DELETE') {
    // Hapus produk — hanya admin
    RoleMiddleware::checkRole(['admin']);
    $c->delete();
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method tidak valid.']);
}
?>