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
    <title>Reports - Matcha & Co. POS</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/5889/5889003.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gradient-to-r from-white to-lime-200 min-h-screen">
    <nav class="bg-white shadow-lg mb-4">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="dashboard.php" class="text-lime-600 hover:text-lime-700">← Back to Dashboard</a>
                <h1 class="text-2xl font-bold text-lime-600">Transaction Reports</h1>
                <div></div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4">
        <!-- Filter Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
            <h2 class="text-xl font-bold mb-4">Filter Transactions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Start Date</label>
                    <input type="date" id="dateStart" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">End Date</label>
                    <input type="date" id="dateEnd" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="flex items-end space-x-2">
                    <button onclick="filterReports()" class="bg-lime-600 text-white px-4 py-2 rounded hover:bg-lime-700">
                        Filter
                    </button>
                    <button onclick="clearFilter()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                        Clear
                    </button>
                    <button onclick="printPDF()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Print Report
                    </button>
                </div>
            </div>
        </div>

        <!-- Reports Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-lime-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Order Number</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Cashier</th>
                        <th class="px-4 py-3 text-right">Total Amount</th>
                        <th class="px-4 py-3 text-right">Payment</th>
                        <th class="px-4 py-3 text-right">Change</th>
                    </tr>
                </thead>
                <tbody id="reportsTable">
                    <!-- Reports will be loaded here -->
                </tbody>
                <tfoot class="bg-lime-50 font-bold">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right">TOTAL SALES:</td>
                        <td colspan="3" class="px-4 py-3 text-right" id="totalSales">₱0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadReports();
        });

        function loadReports() {
            const dateStart = $('#dateStart').val();
            const dateEnd = $('#dateEnd').val();

            let url = 'api/orders.php?';
            if (dateStart && dateEnd) {
                url += 'date_start=' + dateStart + '&date_end=' + dateEnd;
            }

            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderReports(response.data);
                        $('#totalSales').text('₱' + parseFloat(response.total_sales || 0).toFixed(2));
                    }
                }
            });
        }

        function renderReports(orders) {
            const table = $('#reportsTable');
            table.empty();

            if (orders.length === 0) {
                table.append('<tr><td colspan="6" class="px-4 py-3 text-center text-gray-500">No transactions found</td></tr>');
                return;
            }

            orders.forEach(order => {
                const date = new Date(order.date_added);
                const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">${order.order_number}</td>
                        <td class="px-4 py-3">${date.toLocaleString()}</td>
                        <td class="px-4 py-3">${order.cashier_name}</td>
                        <td class="px-4 py-3 text-right">₱${parseFloat(order.total_amount).toFixed(2)}</td>
                        <td class="px-4 py-3 text-right">₱${parseFloat(order.payment_amount).toFixed(2)}</td>
                        <td class="px-4 py-3 text-right">₱${parseFloat(order.change_amount).toFixed(2)}</td>
                    </tr>
                `;
                table.append(row);
            });
        }

        function filterReports() {
            loadReports();
        }

        function clearFilter() {
            $('#dateStart').val('');
            $('#dateEnd').val('');
            loadReports();
        }

        function printPDF() {
            const dateStart = $('#dateStart').val();
            const dateEnd = $('#dateEnd').val();

            let url = 'api/reports.php?';
            if (dateStart && dateEnd) {
                url += 'date_start=' + dateStart + '&date_end=' + dateEnd;
            }

            window.open(url, '_blank');
        }
    </script>
</body>
</html>
