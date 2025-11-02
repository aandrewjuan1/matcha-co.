<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Matcha & Co. POS</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/5889/5889003.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gradient-to-r from-white to-lime-200 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-lime-600 mb-2">Matcha & Co.</h1>
            <h2 class="text-xl text-gray-700">Point of Sales System</h2>
        </div>

        <form id="loginForm" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
            </div>
            <div id="errorMessage" class="text-red-500 text-sm hidden"></div>
            <button type="submit" class="w-full bg-lime-600 text-white py-2 rounded-lg hover:bg-lime-700 font-semibold">
                Login
            </button>
        </form>

        <div class="mt-6 space-y-2">
            <div class="bg-lime-50 border border-lime-200 rounded-lg p-4">
                <p class="text-sm font-semibold text-lime-700 mb-2">Default Credentials:</p>
                <div class="space-y-2 text-sm text-gray-700">
                    <div>
                        <span class="font-semibold">Super Administrator:</span>
                        <p class="ml-4">Username: <span class="font-mono text-lime-600">superadmin</span></p>
                        <p class="ml-4">Password: <span class="font-mono text-lime-600">admin123</span></p>
                    </div>
                    <div class="border-t border-lime-200 pt-2 mt-2">
                        <span class="font-semibold">Admin (Cashier):</span>
                        <p class="ml-4">Username: <span class="font-mono text-lime-600">admin</span></p>
                        <p class="ml-4">Password: <span class="font-mono text-lime-600">admin123</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                const username = $('#username').val();
                const password = $('#password').val();

                $.ajax({
                    url: 'api/auth.php',
                    method: 'POST',
                    data: {
                        action: 'login',
                        username: username,
                        password: password
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'dashboard.php';
                        } else {
                            $('#errorMessage').text(response.message).removeClass('hidden');
                        }
                    },
                    error: function() {
                        $('#errorMessage').text('An error occurred. Please try again.').removeClass('hidden');
                    }
                });
            });
        });
    </script>
</body>
</html>
