<?php
require_once __DIR__ . '/../classes/Report.php';
require_once __DIR__ . '/../config/session.php';

requireRole(['admin', 'superadmin']);

$report = new Report();
$date_start = $_GET['date_start'] ?? null;
$date_end = $_GET['date_end'] ?? null;

$data = $report->getReportData($date_start, $date_end);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Report - Matcha & Co.</title>
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #65a30d;
            margin-bottom: 10px;
        }
        .period {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        th {
            background-color: #d9f99d;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #fef3c7 !important;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
        }
        .print-btn {
            margin-bottom: 20px;
            text-align: center;
        }
        button {
            background-color: #65a30d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #55800a;
        }
    </style>
</head>
<body>
    <div class="print-btn no-print">
        <button onclick="window.print()">Print Report</button>
        <button onclick="window.close()" style="background-color: #666; margin-left: 10px;">Close</button>
    </div>

    <h1>Matcha & Co. - Transaction Report</h1>

    <?php if ($data['date_start'] && $data['date_end']): ?>
        <div class="period">
            Period: <?php echo date('F d, Y', strtotime($data['date_start'])); ?> to <?php echo date('F d, Y', strtotime($data['date_end'])); ?>
        </div>
    <?php else: ?>
        <div class="period">All Transactions</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Order Number</th>
                <th>Date</th>
                <th>Cashier</th>
                <th>Total Amount</th>
                <th>Payment</th>
                <th>Change</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['orders'])): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No transactions found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data['orders'] as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($order['date_added'])); ?></td>
                        <td><?php echo htmlspecialchars($order['cashier_name']); ?></td>
                        <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>₱<?php echo number_format($order['payment_amount'], 2); ?></td>
                        <td>₱<?php echo number_format($order['change_amount'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">TOTAL SALES:</td>
                <td colspan="3">₱<?php echo number_format($data['total_sales'], 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Generated on <?php echo date('F d, Y h:i A'); ?>
    </div>
</body>
</html>
