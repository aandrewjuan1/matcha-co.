<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Order.php';

class Report {
    private $conn;
    private $order;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->order = new Order();
    }

    public function getReportData($date_start = null, $date_end = null) {
        $orders = $this->order->getAll($date_start, $date_end);
        $total_sales = $this->order->getTotalSales($date_start, $date_end);

        return [
            'orders' => $orders,
            'total_sales' => $total_sales,
            'date_start' => $date_start,
            'date_end' => $date_end
        ];
    }
}
?>
