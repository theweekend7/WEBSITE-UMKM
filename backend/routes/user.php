<?php
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../middlewares/RoleMiddleware.php';
require_once __DIR__ . '/../controllers/UserController.php';

AuthMiddleware::check();
RoleMiddleware::checkRole(['admin']);

$c = new UserController();
$m = $_SERVER['REQUEST_METHOD'];
if      ($m === 'GET')    $c->getAll();
elseif  ($m === 'POST')   $c->create();
elseif  ($m === 'PUT')    $c->update();
elseif  ($m === 'DELETE') $c->delete();
else { http_response_code(405); echo json_encode(['status'=>'error','message'=>'Method tidak valid']); }
