<?php
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/OrderController.php';

AuthMiddleware::check();

$c      = new OrderController();
$m      = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($m === 'POST' && $action === 'checkout') $c->checkout();
elseif ($m === 'GET' && $action === 'riwayat') $c->getRiwayat();
elseif ($m === 'GET' && $action === 'items')   $c->getItems();
elseif ($m === 'GET') $c->getAll();
else { http_response_code(405); echo json_encode(['status'=>'error','message'=>'Method tidak valid']); }
