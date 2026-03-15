<?php
// backend/controllers/AuthController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Session.php';

class AuthController {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    //  LOGIN
    public function login() {
        $body     = json_decode(file_get_contents("php://input"), true);
        $email    = trim($body['email']    ?? '');
        $password = trim($body['password'] ?? '');

        if (empty($email) || empty($password))
            return Response::error("Email dan password tidak boleh kosong.", 400);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password']))
            return Response::error("Email atau password salah.", 401);

        Session::set('user_id',  $user['id']);
        Session::set('username', $user['username']);
        Session::set('email',    $user['email']);
        Session::set('role',     $user['role']);

        return Response::success([
            'role'     => $user['role'],
            'username' => $user['username'],
        ], "Login berhasil.");
    }
    //  REGISTER (khusus customer)
    public function register() {
        $body     = json_decode(file_get_contents("php://input"), true);
        $username = trim($body['username'] ?? '');
        $email    = trim($body['email']    ?? '');
        $password = trim($body['password'] ?? '');

        // Validasi input
        if (empty($username) || empty($email) || empty($password))
            return Response::error("Semua field wajib diisi.", 400);

        if (strlen($username) < 3)
            return Response::error("Username minimal 3 karakter.", 400);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            return Response::error("Format email tidak valid.", 400);

        if (strlen($password) < 6)
            return Response::error("Password minimal 6 karakter.", 400);

        // Cek apakah email sudah terdaftar
        $cekEmail = $this->conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $cekEmail->execute([':email' => $email]);
        if ($cekEmail->fetch())
            return Response::error("Email sudah terdaftar. Gunakan email lain.", 409);

        // Cek apakah username sudah dipakai
        $cekUsername = $this->conn->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $cekUsername->execute([':username' => $username]);
        if ($cekUsername->fetch())
            return Response::error("Username sudah dipakai. Coba username lain.", 409);

        // Simpan user baru (role default: customer)
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'customer')"
        );
        $result = $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hash,
        ]);

        if ($result)
            return Response::success(null, "Akun berhasil dibuat. Silakan login.", 201);

        return Response::error("Gagal membuat akun. Coba lagi.", 500);
    }

    //  LOGOUT
    public function logout() {
        Session::destroy();
        return Response::success(null, "Logout berhasil.");
    }
}
?>