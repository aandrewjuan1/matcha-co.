<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../config/session.php';

requireRole(['admin', 'superadmin']);

$method = $_SERVER['REQUEST_METHOD'];
$order = new Order();
$currentUser = getCurrentUser();

if ($method === 'GET') {
    $date_start = $_GET['date_start'] ?? null;
    $date_end = $_GET['date_end'] ?? null;

    $orders = $order->getAll($date_start, $date_end);
    $total_sales = $order->getTotalSales($date_start, $date_end);

    echo json_encode([
        'success' => true,
        'data' => $orders,
        'total_sales' => $total_sales
    ]);
} elseif ($method === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $items = json_decode($_POST['items'], true) ?? [];
        $payment_amount = $_POST['payment_amount'] ?? 0;

        $result = $order->create($currentUser['id'], $items, $payment_amount);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
