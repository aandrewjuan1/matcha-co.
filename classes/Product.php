<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    private $conn;
    private $table = "products";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($name, $price, $image_url, $added_by) {
        $query = "INSERT INTO " . $this->table . " (name, price, image_url, added_by) VALUES (:name, :price, :image_url, :added_by)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":image_url", $image_url);
        $stmt->bindParam(":added_by", $added_by);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Product added successfully', 'id' => $this->conn->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Failed to add product'];
    }

    public function getAll() {
        $query = "SELECT p.*, u.full_name as added_by_name FROM " . $this->table . " p
                  LEFT JOIN users u ON p.added_by = u.id
                  ORDER BY p.date_added DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT p.*, u.full_name as added_by_name FROM " . $this->table . " p
                  LEFT JOIN users u ON p.added_by = u.id
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function update($id, $name, $price, $image_url) {
        $query = "UPDATE " . $this->table . " SET name = :name, price = :price, image_url = :image_url WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":image_url", $image_url);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Product updated successfully'];
        }
        return ['success' => false, 'message' => 'Failed to update product'];
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Product deleted successfully'];
        }
        return ['success' => false, 'message' => 'Failed to delete product'];
    }
}
?>
