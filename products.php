<?php
require_once 'config/session.php';
requireLogin();
requireRole(['admin', 'superadmin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Matcha & Co. POS</title>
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
                    <h1 class="text-2xl font-bold text-lime-600">Product Management</h1>
                </div>
                <button onclick="showAddModal()" class="bg-lime-600 text-white px-4 py-2 rounded hover:bg-lime-700">
                    + Add Product
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4">
        <div id="productsList" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Products will be loaded here -->
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4">Add Product</h2>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Product Name</label>
                    <input type="text" id="productName" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Price (₱)</label>
                    <input type="number" id="productPrice" step="0.01" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Image URL</label>
                    <input type="url" id="productImage" required
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-500">
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 bg-lime-600 text-white py-2 rounded-lg hover:bg-lime-700">
                        Save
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
            loadProducts();

            $('#productForm').on('submit', function(e) {
                e.preventDefault();
                saveProduct();
            });
        });

        function loadProducts() {
            $.ajax({
                url: 'api/products.php',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderProducts(response.data);
                    }
                }
            });
        }

        function renderProducts(products) {
            const list = $('#productsList');
            list.empty();

            products.forEach(product => {
                const productHtml = `
                    <div class="bg-white p-4 rounded-lg shadow-lg">
                        <div class="w-full h-48 mb-4">
                            <img src="${product.image_url}" alt="${product.name}" class="w-full h-full object-contain rounded">
                        </div>
                        <h3 class="text-lg font-semibold mb-2">${product.name}</h3>
                        <p class="text-lime-600 font-bold text-xl mb-2">₱${parseFloat(product.price).toFixed(2)}</p>
                        <p class="text-sm text-gray-500 mb-2">Added by: ${product.added_by_name}</p>
                        <p class="text-sm text-gray-500 mb-4">${new Date(product.date_added).toLocaleDateString()}</p>
                        <div class="flex space-x-2">
                            <button onclick="editProduct(${product.id})" class="flex-1 bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">
                                Edit
                            </button>
                            <button onclick="deleteProduct(${product.id})" class="flex-1 bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">
                                Delete
                            </button>
                        </div>
                    </div>
                `;
                list.append(productHtml);
            });
        }

        function showAddModal() {
            $('#modalTitle').text('Add Product');
            $('#productId').val('');
            $('#productName').val('');
            $('#productPrice').val('');
            $('#productImage').val('');
            $('#productModal').removeClass('hidden');
        }

        function editProduct(id) {
            $.ajax({
                url: 'api/products.php?id=' + id,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const product = response.data;
                        $('#modalTitle').text('Edit Product');
                        $('#productId').val(product.id);
                        $('#productName').val(product.name);
                        $('#productPrice').val(product.price);
                        $('#productImage').val(product.image_url);
                        $('#productModal').removeClass('hidden');
                    }
                }
            });
        }

        function closeModal() {
            $('#productModal').addClass('hidden');
        }

        function saveProduct() {
            const id = $('#productId').val();
            const action = id ? 'update' : 'create';
            const data = {
                action: action,
                name: $('#productName').val(),
                price: $('#productPrice').val(),
                image_url: $('#productImage').val()
            };

            if (action === 'update') {
                data.id = id;
            }

            $.ajax({
                url: 'api/products.php',
                method: 'POST',
                data: data,
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        closeModal();
                        loadProducts();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }

        function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product?')) {
                return;
            }

            $.ajax({
                url: 'api/products.php',
                method: 'POST',
                data: {
                    action: 'delete',
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        loadProducts();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    </script>
</body>
</html>
