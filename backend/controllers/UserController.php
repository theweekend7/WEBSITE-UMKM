<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Response.php';

class UserController {
    private $model;
    public function __construct() { global $conn; $this->model = new User($conn); }

    public function getAll() { return Response::success($this->model->findAll()); }

    public function create() {
        $body     = json_decode(file_get_contents("php://input"), true);
        $username = trim($body['username'] ?? '');
        $email    = trim($body['email']    ?? '');
        $password = trim($body['password'] ?? '');
        $role     = trim($body['role']     ?? 'customer');
        if (empty($username) || empty($email) || empty($password))
            return Response::error("Username, email, dan password wajib diisi.", 400);
        $hash   = password_hash($password, PASSWORD_BCRYPT);
        $result = $this->model->create($username, $email, $hash, $role);
        if ($result) return Response::success(null, "User berhasil ditambahkan.", 201);
        return Response::error("Gagal menambahkan user.");
    }

    public function update() {
        $id   = $_GET['id'] ?? null;
        $body = json_decode(file_get_contents("php://input"), true);
        if (!$id) return Response::error("ID tidak ditemukan.", 400);
        $result = $this->model->update($id, $body);
        if ($result) return Response::success(null, "User diupdate.");
        return Response::error("Gagal mengupdate user.");
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) return Response::error("ID tidak ditemukan.", 400);
        $result = $this->model->delete($id);
        if ($result) return Response::success(null, "User dihapus.");
        return Response::error("Gagal menghapus user.");
    }
}
?>
