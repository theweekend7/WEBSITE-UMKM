<?php
require_once __DIR__ . '/../controllers/AuthController.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$c      = new AuthController();

if      ($action === 'login'    && $method === 'POST') $c->login();
elseif  ($action === 'register' && $method === 'POST') $c->register();  // ← tambahan
elseif  ($action === 'logout')                         $c->logout();
else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method tidak valid.']);
}
?>