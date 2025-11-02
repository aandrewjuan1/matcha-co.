<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password) {
        $query = "SELECT id, username, password, full_name, role, status FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            if (password_verify($password, $user['password'])) {
                if ($user['status'] === 'active') {
                    return [
                        'success' => true,
                        'user' => [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'full_name' => $user['full_name'],
                            'role' => $user['role']
                        ]
                    ];
                } else {
                    return ['success' => false, 'message' => 'Account is suspended'];
                }
            }
        }
        return ['success' => false, 'message' => 'Invalid credentials'];
    }

    public function create($username, $password, $full_name, $role, $added_by) {
        // Check if creator is superadmin
        $creator = $this->getById($added_by);
        if (!$creator || $creator['role'] !== 'superadmin') {
            return ['success' => false, 'message' => 'Only superadmin can create admin accounts'];
        }

        if ($role !== 'admin') {
            return ['success' => false, 'message' => 'Can only create admin accounts'];
        }

        // Check if username exists
        $checkQuery = "SELECT id FROM " . $this->table . " WHERE username = :username";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":username", $username);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Username already exists'];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO " . $this->table . " (username, password, full_name, role) VALUES (:username, :password, :full_name, :role)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":role", $role);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Admin account created successfully'];
        }
        return ['success' => false, 'message' => 'Failed to create account'];
    }

    public function suspend($user_id, $suspended_by) {
        $creator = $this->getById($suspended_by);
        if (!$creator || $creator['role'] !== 'superadmin') {
            return ['success' => false, 'message' => 'Only superadmin can suspend accounts'];
        }

        $query = "UPDATE " . $this->table . " SET status = 'suspended' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Account suspended successfully'];
        }
        return ['success' => false, 'message' => 'Failed to suspend account'];
    }

    public function activate($user_id, $activated_by) {
        $creator = $this->getById($activated_by);
        if (!$creator || $creator['role'] !== 'superadmin') {
            return ['success' => false, 'message' => 'Only superadmin can activate accounts'];
        }

        $query = "UPDATE " . $this->table . " SET status = 'active' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Account activated successfully'];
        }
        return ['success' => false, 'message' => 'Failed to activate account'];
    }

    public function getAll() {
        $query = "SELECT id, username, full_name, role, status, created_at FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT id, username, full_name, role, status FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
