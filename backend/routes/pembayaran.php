<?php
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../middlewares/RoleMiddleware.php';
require_once __DIR__ . '/../controllers/PembayaranController.php';

AuthMiddleware::check();
RoleMiddleware::checkRole(['kasir', 'admin']);

$c = new PembayaranController();
$m = $_SERVER['REQUEST_METHOD'];
if      ($m === 'GET') $c->getPending();
elseif  ($m === 'PUT') $c->updateStatus();
else { http_response_code(405); echo json_encode(['status'=>'error','message'=>'Method tidak valid']); }
