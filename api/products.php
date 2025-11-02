<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../config/session.php';

requireRole(['admin', 'superadmin']);

$method = $_SERVER['REQUEST_METHOD'];
$product = new Product();
$currentUser = getCurrentUser();

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $result = $product->getById($_GET['id']);
        echo json_encode(['success' => true, 'data' => $result]);
    } else {
        $products = $product->getAll();
        echo json_encode(['success' => true, 'data' => $products]);
    }
} elseif ($method === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;
        $image_url = $_POST['image_url'] ?? '';

        $result = $product->create($name, $price, $image_url, $currentUser['id']);
        echo json_encode($result);
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;
        $image_url = $_POST['image_url'] ?? '';

        $result = $product->update($id, $name, $price, $image_url);
        echo json_encode($result);
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $result = $product->delete($id);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
