<?php
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Response.php';

class RoleMiddleware {
    public static function checkRole(array $allowedRoles) {
        Session::start();
        $role = Session::getRole();
        if (!in_array($role, $allowedRoles)) {
            Response::error("Forbidden. Anda tidak memiliki akses.", 403);
        }
    }
}
?>
