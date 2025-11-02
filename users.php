<?php
require_once 'config/session.php';
requireLogin();
requireRole(['superadmin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Matcha & Co. POS</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/5889/5889003.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gradient-to-r from-white to-lime-200 min-h-screen">
    <nav class="bg-white shadow-lg mb-4">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="text-lime-600 hover:text-lime-700">← Back to Dashboard</a>
                    <h1 class="text-2xl font-bold text-lime-600">User Management</h1>
                </div>
                <button onclick="showAddModal()" class="bg-lime-600 text-white px-4 py-2 rounded hover:bg-lime-700">
                    + Create Admin
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-lime-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Username</th>
                        <th class="px-4 py-3 text-left">Full Name</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Created</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    <!-- Users will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="userModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4">Create Admin Account</h2>
            <form id="userForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" id="fullName" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 bg-lime-600 text-white py-2 rounded-lg hover:bg-lime-700">
                        Create
                    </button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadUsers();

            $('#userForm').on('submit', function(e) {
                e.preventDefault();
                createUser();
            });
        });

        function loadUsers() {
            $.ajax({
                url: 'api/users.php',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderUsers(response.data);
                    }
                }
            });
        }

        function renderUsers(users) {
            const table = $('#usersTable');
            table.empty();

            users.forEach(user => {
                const statusBadge = user.status === 'active'
                    ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm">Active</span>'
                    : '<span class="px-2 py-1 bg-red-100 text-red-700 rounded text-sm">Suspended</span>';

                const roleBadge = user.role === 'superadmin'
                    ? '<span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-sm">Super Admin</span>'
                    : '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-sm">Admin</span>';

                const actionButton = user.status === 'active'
                    ? `<button onclick="suspendUser(${user.id})" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Suspend</button>`
                    : `<button onclick="activateUser(${user.id})" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">Activate</button>`;

                const row = `
                    <tr class="border-b">
                        <td class="px-4 py-3">${user.username}</td>
                        <td class="px-4 py-3">${user.full_name}</td>
                        <td class="px-4 py-3">${roleBadge}</td>
                        <td class="px-4 py-3">${statusBadge}</td>
                        <td class="px-4 py-3">${new Date(user.created_at).toLocaleDateString()}</td>
                        <td class="px-4 py-3">${actionButton}</td>
                    </tr>
                `;
                table.append(row);
            });
        }

        function showAddModal() {
            $('#username').val('');
            $('#password').val('');
            $('#fullName').val('');
            $('#userModal').removeClass('hidden');
        }

        function closeModal() {
            $('#userModal').addClass('hidden');
        }

        function createUser() {
            $.ajax({
                url: 'api/users.php',
                method: 'POST',
                data: {
                    action: 'create',
                    username: $('#username').val(),
                    password: $('#password').val(),
                    full_name: $('#fullName').val()
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        closeModal();
                        loadUsers();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }

        function suspendUser(id) {
            if (!confirm('Are you sure you want to suspend this user?')) {
                return;
            }

            $.ajax({
                url: 'api/users.php',
                method: 'POST',
                data: {
                    action: 'suspend',
                    user_id: id
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        loadUsers();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }

        function activateUser(id) {
            $.ajax({
                url: 'api/users.php',
                method: 'POST',
                data: {
                    action: 'activate',
                    user_id: id
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        loadUsers();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    </script>
</body>
</html>
