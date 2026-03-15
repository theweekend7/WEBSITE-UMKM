<?php
class User {
    private $conn;
    private $table = 'users';

    public function __construct($conn) { $this->conn = $conn; }

    public function findAll() {
        return $this->conn->query("SELECT id, username, email, role, created_at FROM {$this->table}")->fetchAll();
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function create($username, $email, $hashedPassword, $role = 'customer') {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (username, email, password, role) VALUES (:username, :email, :password, :role)"
        );
        return $stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashedPassword, ':role' => $role]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        foreach (['username', 'email', 'role'] as $col) {
            if (!empty($data[$col])) { $fields[] = "$col = :$col"; $params[":$col"] = $data[$col]; }
        }
        if (!empty($data['password'])) {
            $fields[] = "password = :password";
            $params[':password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (empty($fields)) return false;
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET " . implode(", ", $fields) . " WHERE id = :id");
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>
