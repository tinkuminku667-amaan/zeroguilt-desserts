<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = $_POST['status'];
    $allowed = ['pending', 'processing', 'delivered'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);
    }
    header('Location: orders.php?updated=1');
    exit;
}

$orders = $pdo->query("
    SELECT o.*, u.name as user_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders - Admin</title>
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
        <a href="index.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="orders.php" class="active">Orders</a>
    </div>

    <div class="admin-content">
        <h2>Orders</h2>

        <?php if (isset($_GET['updated'])): ?>
            <div class="msg msg-success">Order status updated.</div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <p style="color:#555;">No orders yet.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= $o['id'] ?></td>
                    <td><?= clean($o['name']) ?></td>
                    <td style="font-size:12px; color:#666;"><?= clean($o['email']) ?></td>
                    <td><?= clean($o['city']) ?></td>
                    <td>€<?= number_format($o['total_price'], 2) ?></td>
                    <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td style="font-size:12px; color:#555;"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td>
                        <form method="POST" style="display:flex; gap:6px; align-items:center;">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" style="background:#111; border:1px solid #444; color:#ddd; padding:4px 6px; font-size:12px;">
                                <option value="pending"    <?= $o['status'] === 'pending'    ? 'selected' : '' ?>>Pending</option>
                                <option value="processing" <?= $o['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="delivered"  <?= $o['status'] === 'delivered'  ? 'selected' : '' ?>>Delivered</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-grey" style="padding:4px 10px; font-size:12px;">Save</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
