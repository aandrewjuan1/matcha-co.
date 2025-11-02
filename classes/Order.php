<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;
    private $table = "orders";
    private $itemsTable = "order_items";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($cashier_id, $items, $payment_amount) {
        try {
            $this->conn->beginTransaction();

            // Calculate total
            $total_amount = 0;
            foreach ($items as $item) {
                $total_amount += $item['price'] * $item['quantity'];
            }

            if ($payment_amount < $total_amount) {
                return ['success' => false, 'message' => 'Insufficient payment'];
            }

            $change_amount = $payment_amount - $total_amount;

            // Generate order number
            $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Insert order
            $query = "INSERT INTO " . $this->table . " (order_number, cashier_id, total_amount, payment_amount, change_amount)
                      VALUES (:order_number, :cashier_id, :total_amount, :payment_amount, :change_amount)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":order_number", $order_number);
            $stmt->bindParam(":cashier_id", $cashier_id);
            $stmt->bindParam(":total_amount", $total_amount);
            $stmt->bindParam(":payment_amount", $payment_amount);
            $stmt->bindParam(":change_amount", $change_amount);
            $stmt->execute();

            $order_id = $this->conn->lastInsertId();

            // Insert order items
            foreach ($items as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $itemQuery = "INSERT INTO " . $this->itemsTable . " (order_id, product_id, quantity, price, subtotal)
                             VALUES (:order_id, :product_id, :quantity, :price, :subtotal)";
                $itemStmt = $this->conn->prepare($itemQuery);
                $itemStmt->bindParam(":order_id", $order_id);
                $itemStmt->bindParam(":product_id", $item['product_id']);
                $itemStmt->bindParam(":quantity", $item['quantity']);
                $itemStmt->bindParam(":price", $item['price']);
                $itemStmt->bindParam(":subtotal", $subtotal);
                $itemStmt->execute();
            }

            $this->conn->commit();
            return [
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $order_id,
                'order_number' => $order_number,
                'change' => $change_amount
            ];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Failed to create order: ' . $e->getMessage()];
        }
    }

    public function getAll($date_start = null, $date_end = null) {
        $query = "SELECT o.*, u.full_name as cashier_name FROM " . $this->table . " o
                  LEFT JOIN users u ON o.cashier_id = u.id";

        $params = [];
        if ($date_start && $date_end) {
            $query .= " WHERE DATE(o.date_added) BETWEEN :date_start AND :date_end";
            $params[':date_start'] = $date_start;
            $params[':date_end'] = $date_end;
        }

        $query .= " ORDER BY o.date_added DESC";

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT o.*, u.full_name as cashier_name FROM " . $this->table . " o
                  LEFT JOIN users u ON o.cashier_id = u.id
                  WHERE o.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getItems($order_id) {
        $query = "SELECT oi.*, p.name as product_name FROM " . $this->itemsTable . " oi
                  LEFT JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $order_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalSales($date_start = null, $date_end = null) {
        $query = "SELECT SUM(total_amount) as total FROM " . $this->table;

        $params = [];
        if ($date_start && $date_end) {
            $query .= " WHERE DATE(date_added) BETWEEN :date_start AND :date_end";
            $params[':date_start'] = $date_start;
            $params[':date_end'] = $date_end;
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
?>
