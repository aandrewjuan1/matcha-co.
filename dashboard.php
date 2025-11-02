<?php
require_once 'config/session.php';
requireLogin();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Matcha & Co. POS</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/5889/5889003.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gradient-to-r from-white to-lime-200 min-h-screen">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold text-lime-600">Matcha & Co. POS</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($user['full_name']); ?></span>
                    <span class="px-3 py-1 bg-lime-100 text-lime-700 rounded-full text-sm"><?php echo ucfirst($user['role']); ?></span>
                    <button onclick="logout()" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="pos.php" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-center">
                    <div class="text-4xl mb-4">🛒</div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Point of Sale</h2>
                    <p class="text-gray-600">Start taking orders</p>
                </div>
            </a>

            <a href="products.php" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-center">
                    <div class="text-4xl mb-4">📦</div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Products</h2>
                    <p class="text-gray-600">Manage menu items</p>
                </div>
            </a>

            <?php if ($user['role'] === 'superadmin'): ?>
            <a href="users.php" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-center">
                    <div class="text-4xl mb-4">👥</div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">User Management</h2>
                    <p class="text-gray-600">Manage admin accounts</p>
                </div>
            </a>
            <?php endif; ?>

            <a href="reports.php" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-center">
                    <div class="text-4xl mb-4">📊</div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Reports</h2>
                    <p class="text-gray-600">View transaction history</p>
                </div>
            </a>
        </div>
    </div>

    <script>
        function logout() {
            $.ajax({
                url: 'api/auth.php',
                method: 'POST',
                data: { action: 'logout' },
                success: function() {
                    window.location.href = 'login.php';
                }
            });
        }
    </script>
</body>
</html>
