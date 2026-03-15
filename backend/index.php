<?php
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

$request = str_replace('/buisjajan_v2/backend', '', $_SERVER['REQUEST_URI']);
$request = strtok(trim($request, '/'), '?');

switch ($request) {
    case 'routes/auth':         require __DIR__ . '/routes/auth.php';         break;
    case 'routes/user':         require __DIR__ . '/routes/user.php';         break;
    case 'routes/produk':       require __DIR__ . '/routes/produk.php';       break;
    case 'routes/keranjang':    require __DIR__ . '/routes/keranjang.php';    break;
    case 'routes/order':        require __DIR__ . '/routes/order.php';        break;
    case 'routes/pembayaran':   require __DIR__ . '/routes/pembayaran.php';   break;
    case 'routes/transaksi':    require __DIR__ . '/routes/transaksi.php';    break;
    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Route tidak ditemukan.']);
}
?>
