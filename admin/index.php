<?php
require_once '../config/database.php';

$db = getDB();

// Get orders
$orders = $db->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

// Get product stats
$product_count = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$order_count = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $db->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sweets Shop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fefaf5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { margin-bottom: 30px; color: #4a3728; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { font-size: 32px; color: #c49a6c; }
        .stat-card p { color: #7a5a44; }
        .orders-table { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f0e8e0; }
        th { background: #f5ede5; color: #4a3728; }
        .status-pending { color: #f39c12; }
        .status-confirmed { color: #27ae60; }
        .status-delivered { color: #2ecc71; }
        .status-cancelled { color: #e74c3c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🍰 Sweets Shop Admin</h1>
        
        <div class="stats">
            <div class="stat-card">
                <h3><?= $product_count ?></h3>
                <p>Products</p>
            </div>
            <div class="stat-card">
                <h3><?= $order_count ?></h3>
                <p>Orders</p>
            </div>
            <div class="stat-card">
                <h3>EGP <?= number_format($total_revenue ?? 0, 2) ?></h3>
                <p>Revenue</p>
            </div>
        </div>
        
        <div class="orders-table">
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['order_number']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td>EGP <?= number_format($order['total'], 2) ?></td>
                        <td class="status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></td>
                        <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>