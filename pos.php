<?php
require_once 'config/session.php';
requireLogin();
requireRole(['admin', 'superadmin']);
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Matcha & Co.</title>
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
                    <h1 class="text-2xl font-bold text-lime-600">Matcha & Co.</h1>
                </div>
                <span class="text-gray-700">Cashier: <?php echo htmlspecialchars($user['full_name']); ?></span>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Menu Section -->
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-lg">
            <h2 class="text-3xl font-bold text-center mb-6">Menu</h2>
            <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Products will be loaded here -->
            </div>
        </div>

        <!-- Checkout Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg h-fit sticky top-4">
            <h2 class="text-2xl font-bold text-lime-700 mb-4">Checkout</h2>
            <div id="orderSummary" class="space-y-2 text-gray-700 mb-4 max-h-96 overflow-y-auto">
                <p class="text-gray-500 text-center">No items in cart</p>
            </div>
            <hr class="my-4">
            <div class="mb-4">
                <p class="font-semibold text-lg">Total: ₱<span id="total">0.00</span></p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Payment</label>
                <input type="number" id="payment" class="w-full p-2 border rounded" placeholder="Enter payment" step="0.01">
            </div>
            <div class="mb-4">
                <p class="text-gray-700">Change: ₱<span id="change">0.00</span></p>
            </div>
            <button onclick="checkout()" class="bg-lime-600 text-white px-4 py-2 rounded hover:bg-lime-700 w-full font-semibold">
                Complete Order
            </button>
        </div>
    </div>

    <script>
        let orders = [];
        let products = [];

        $(document).ready(function() {
            loadProducts();

            $('#payment').on('input', function() {
                updateChange();
            });
        });

        function loadProducts() {
            $.ajax({
                url: 'api/products.php',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        products = response.data;
                        renderProducts();
                    }
                }
            });
        }

        function renderProducts() {
            const grid = $('#productsGrid');
            grid.empty();

            products.forEach(product => {
                const productHtml = `
                    <div class="bg-white p-4 rounded-lg shadow-lg text-center flex flex-col items-center border-2 border-gray-100">
                        <div class="w-40 h-40 mb-4">
                            <img src="${product.image_url}" alt="${product.name}" class="w-full h-full object-contain rounded">
                        </div>
                        <h3 class="text-lg font-semibold text-black mb-1">${product.name}</h3>
                        <p class="text-md text-lime-600 font-semibold mb-2">₱${parseFloat(product.price).toFixed(2)}</p>
                        <input type="number" id="qty-${product.id}" class="w-full p-2 border rounded mb-2" placeholder="Quantity" min="1">
                        <button onclick="addToOrder(${product.id}, 'qty-${product.id}')"
                                class="bg-lime-600 text-white px-4 py-2 rounded hover:bg-lime-700 w-full">
                            Add to Order
                        </button>
                    </div>
                `;
                grid.append(productHtml);
            });
        }

        function addToOrder(productId, qtyId) {
            const qty = parseInt($('#' + qtyId).val());
            if (!qty || qty <= 0) {
                alert('Please enter a valid quantity.');
                return;
            }

            const product = products.find(p => p.id == productId);
            const existing = orders.find(item => item.product_id == productId);

            if (existing) {
                existing.quantity += qty;
            } else {
                orders.push({
                    product_id: productId,
                    name: product.name,
                    price: parseFloat(product.price),
                    quantity: qty
                });
            }

            updateSummary();
            $('#' + qtyId).val('');
        }

        function updateSummary() {
            const container = $('#orderSummary');
            container.empty();

            if (orders.length === 0) {
                container.html('<p class="text-gray-500 text-center">No items in cart</p>');
                $('#total').text('0.00');
                $('#change').text('0.00');
                return;
            }

            let total = 0;
            orders.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                const itemHtml = `
                    <div class="flex justify-between items-center py-2 border-b">
                        <span>${item.name} x${item.quantity}</span>
                        <span>₱${itemTotal.toFixed(2)}</span>
                    </div>
                `;
                container.append(itemHtml);
            });

            $('#total').text(total.toFixed(2));
            updateChange();
        }

        function updateChange() {
            const total = parseFloat($('#total').text()) || 0;
            const payment = parseFloat($('#payment').val()) || 0;
            const change = payment - total;
            $('#change').text(change >= 0 ? change.toFixed(2) : '0.00');
        }

        function checkout() {
            const payment = parseFloat($('#payment').val()) || 0;
            const total = parseFloat($('#total').text()) || 0;

            if (orders.length === 0) {
                alert('Please add items to the order.');
                return;
            }

            if (payment < total) {
                alert('Insufficient payment. Please pay the full amount.');
                return;
            }

            const orderItems = orders.map(item => ({
                product_id: item.product_id,
                price: item.price,
                quantity: item.quantity
            }));

            $.ajax({
                url: 'api/orders.php',
                method: 'POST',
                data: {
                    action: 'create',
                    items: JSON.stringify(orderItems),
                    payment_amount: payment
                },
                success: function(response) {
                    if (response.success) {
                        alert(`Order #${response.order_number} completed! Change: ₱${parseFloat(response.change).toFixed(2)}`);
                        orders = [];
                        updateSummary();
                        $('#payment').val('');
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    </script>
</body>
</html>
