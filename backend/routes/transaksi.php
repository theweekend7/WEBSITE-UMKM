<?php
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../middlewares/RoleMiddleware.php';
require_once __DIR__ . '/../controllers/TransaksiController.php';

AuthMiddleware::check();
RoleMiddleware::checkRole(['kasir', 'admin']);

$c = new TransaksiController();
$m = $_SERVER['REQUEST_METHOD'];
if      ($m === 'GET')  $c->getAll();
elseif  ($m === 'POST') $c->create();
else { http_response_code(405); echo json_encode(['status'=>'error','message'=>'Method tidak valid']); }
