<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$revenue       = $pdo->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?? 0;

$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - ZeroGuilt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">Zero<span>Guilt</span> - Admin</div>
    <ul>
        <li><a href="../index.php">View Site</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="admin-wrap">

    <div class="sidebar">
        <a href="index.php" class="active">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="orders.php">Orders</a>
    </div>

    <div class="admin-content">
        <h2>Dashboard</h2>
        <p style="color:#666; font-size:13px; margin-top:-10px; margin-bottom:20px;">Hello <?= clean($_SESSION['user_name']) ?>, here's a quick overview.</p>

        <div class="stats">
            <div class="stat">
                <span class="num"><?= $totalProducts ?></span>
                <div class="lbl">Products</div>
            </div>
            <div class="stat">
                <span class="num"><?= $totalOrders ?></span>
                <div class="lbl">Orders</div>
            </div>
            <div class="stat">
                <span class="num"><?= $totalUsers ?></span>
                <div class="lbl">Customers</div>
            </div>
            <div class="stat">
                <span class="num">€<?= number_format($revenue, 0) ?></span>
                <div class="lbl">Revenue</div>
            </div>
        </div>

        <h3>Recent Orders</h3>

        <?php if (empty($recentOrders)): ?>
            <p style="color:#555;">No orders yet.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><?= $o['id'] ?></td>
                    <td><?= clean($o['name']) ?></td>
                    <td><?= clean($o['city']) ?></td>
                    <td>€<?= number_format($o['total_price'], 2) ?></td>
                    <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td style="color:#555; font-size:12px;"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <br>
        <a href="orders.php" class="btn btn-grey">View All Orders</a>

    </div>
</div>

</body>
</html>
