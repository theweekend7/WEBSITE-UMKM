<?php
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Response.php';

class AuthMiddleware {
    public static function check() {
        Session::start();
        if (!Session::isLoggedIn()) {
            Response::error("Unauthorized. Silakan login terlebih dahulu.", 401);
        }
    }
}
?>
