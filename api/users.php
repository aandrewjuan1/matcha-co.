<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../config/session.php';

requireRole(['superadmin']);

$method = $_SERVER['REQUEST_METHOD'];
$user = new User();
$currentUser = getCurrentUser();

if ($method === 'GET') {
    $users = $user->getAll();
    echo json_encode(['success' => true, 'data' => $users]);
} elseif ($method === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $full_name = $_POST['full_name'] ?? '';
        $role = 'admin';

        $result = $user->create($username, $password, $full_name, $role, $currentUser['id']);
        echo json_encode($result);
    } elseif ($action === 'suspend') {
        $user_id = $_POST['user_id'] ?? 0;
        $result = $user->suspend($user_id, $currentUser['id']);
        echo json_encode($result);
    } elseif ($action === 'activate') {
        $user_id = $_POST['user_id'] ?? 0;
        $result = $user->activate($user_id, $currentUser['id']);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
